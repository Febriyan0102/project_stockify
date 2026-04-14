<?php

namespace App\Repositories;

use App\Models\StockTransaction;

class StockTransactionRepository extends BaseRepository
{
    public function __construct(StockTransaction $model)
    {
        parent::__construct($model);
    }

    public function search(array $filters, int $perPage = 10)
    {
        return $this->model
            ->with(['product', 'user'])

            
            ->when($filters['type'] ?? null, function ($q, $type) {
                $q->where('type', $type);
            })

    
            ->when($filters['date'] ?? null, function ($q, $date) {
                $q->whereDate('transaction_date', $date);
            })

            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function generateReference(): string
    {
        $prefix = 'TRX';
        $date   = now()->format('Ymd');

        $count = $this->model
            ->whereDate('created_at', today())
            ->count() + 1;

        return $prefix . $date . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function getSummaryByType(string $type, $from = null, $to = null)
    {
        return $this->model
            ->where('type', $type)
            ->when($from, fn($q) => $q->whereDate('transaction_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('transaction_date', '<=', $to))
            ->sum('quantity');
    }
}