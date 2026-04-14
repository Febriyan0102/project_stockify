<?php
namespace App\Repositories;

use App\Models\StockOpname;

class StockOpnameRepository extends BaseRepository
{
    public function __construct(StockOpname $model) {
        parent::__construct($model);
    }

    public function search(array $filters, int $perPage = 10) {
        return $this->model->with(['product', 'user'])
            ->when($filters['status'] ?? null, fn($q, $s) => $q->where('status', $s))
            ->when($filters['date_from'] ?? null, fn($q, $d) => $q->whereDate('opname_date', '>=', $d))
            ->when($filters['date_to'] ?? null, fn($q, $d) => $q->whereDate('opname_date', '<=', $d))
            ->latest()->paginate($perPage)->withQueryString();
    }

    public function generateReference(): string {
        $date = now()->format('Ymd');
        $count = $this->model->whereDate('created_at', today())->count() + 1;
        return 'OPN' . $date . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}