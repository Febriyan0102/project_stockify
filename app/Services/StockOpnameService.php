<?php
namespace App\Services;

use App\Repositories\StockOpnameRepository;
use App\Repositories\ProductRepository;
use App\Repositories\StockTransactionRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockOpnameService
{
    public function __construct(
        protected StockOpnameRepository $repo,
        protected ProductRepository $productRepo,
        protected StockTransactionRepository $txRepo,
        protected ActivityLogService $logger
    ) {}

    public function list(array $filters) { return $this->repo->search($filters); }

    public function create(array $data): \App\Models\StockOpname {
        $product = $this->productRepo->find($data['product_id']);
        $diff = $data['physical_stock'] - $product->stock;

        return $this->repo->create([
            'reference_number' => $this->repo->generateReference(),
            'product_id'   => $data['product_id'],
            'user_id'      => Auth::id(),
            'system_stock' => $product->stock,
            'physical_stock' => $data['physical_stock'],
            'difference'   => $diff,
            'notes'        => $data['notes'] ?? null,
            'status'       => 'pending',
            'opname_date'  => $data['opname_date'] ?? today(),
        ]);
    }

    public function approve(int $id): \App\Models\StockOpname {
        return DB::transaction(function () use ($id) {
            $opname = $this->repo->find($id);
            if ($opname->status !== 'pending') {
                throw new \Exception("Opname already processed.");
            }

            $opname->update(['status' => 'approved']);

            if ($opname->difference !== 0) {
                $type = $opname->difference > 0 ? 'in' : 'out';
                $qty  = abs($opname->difference);
                $this->productRepo->updateStock($opname->product_id, $qty, $type);

                $product = $this->productRepo->find($opname->product_id);
                $this->txRepo->create([
                    'reference_number' => $this->txRepo->generateReference(),
                    'product_id'   => $opname->product_id,
                    'user_id'      => Auth::id(),
                    'type'         => $type,
                    'quantity'     => $qty,
                    'stock_before' => $opname->system_stock,
                    'stock_after'  => $product->stock,
                    'notes'        => "Stock opname adjustment: {$opname->reference_number}",
                    'source'       => 'adjustment',
                    'transaction_date' => $opname->opname_date,
                ]);
            }

            $this->logger->log('approve', "Approved stock opname: {$opname->reference_number}", $opname);
            return $opname;
        });
    }

    public function reject(int $id): \App\Models\StockOpname {
        $opname = $this->repo->find($id);
        $opname->update(['status' => 'rejected']);
        $this->logger->log('reject', "Rejected stock opname: {$opname->reference_number}", $opname);
        return $opname;
    }
}