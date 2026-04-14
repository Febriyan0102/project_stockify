<?php
namespace App\Services;

use App\Repositories\ProductRepository;
use App\Repositories\StockTransactionRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockTransactionService
{
    public function __construct(
        protected StockTransactionRepository $repo,
        protected ProductRepository $productRepo,
        protected ActivityLogService $logger
    ) {}

    public function list(array $filters) { return $this->repo->search($filters); }

    public function create(array $data): \App\Models\StockTransaction {
        return DB::transaction(function () use ($data) {
            $product = $this->productRepo->find($data['product_id']);
            $stockBefore = $product->stock;

            if ($data['type'] === 'out' && $stockBefore < $data['quantity']) {
                throw new \Exception("Insufficient stock. Available: {$stockBefore}");
            }

            $updatedProduct = $this->productRepo->updateStock(
                $data['product_id'], $data['quantity'], $data['type']
            );

            $transaction = $this->repo->create([
                'reference_number' => $this->repo->generateReference(),
                'product_id'       => $data['product_id'],
                'user_id'          => Auth::id(),
                'type'             => $data['type'],
                'quantity'         => $data['quantity'],
                'stock_before'     => $stockBefore,
                'stock_after'      => $updatedProduct->stock,
                'price_per_unit'   => $data['price_per_unit'] ?? 0,
                'notes'            => $data['notes'] ?? null,
                'source'           => $data['source'] ?? null,
                'transaction_date' => $data['transaction_date'] ?? today(),
            ]);

            $this->logger->log(
                'stock_' . $data['type'],
                "Stock {$data['type']} for {$product->name}: {$data['quantity']} units",
                $transaction
            );

            return $transaction;
        });
    }

    public function getSummary() {
        return [
            'total_in'  => $this->repo->getSummaryByType('in'),
            'total_out' => $this->repo->getSummaryByType('out'),
            'today_in'  => $this->repo->getSummaryByType('in', today(), today()),
            'today_out' => $this->repo->getSummaryByType('out', today(), today()),
        ];
    }
}