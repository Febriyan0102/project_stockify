<?php
namespace App\Repositories;

use App\Models\Supplier;

class SupplierRepository extends BaseRepository
{
    public function __construct(Supplier $model) {
        parent::__construct($model);
    }

    public function getActive() {
        return $this->model->where('is_active', true)->orderBy('name')->get();
    }

    public function search(array $filters, int $perPage = 10) {
        return $this->model->when($filters['search'] ?? null, fn($q, $s) =>
            $q->where('name', 'like', "%{$s}%")
              ->orWhere('code', 'like', "%{$s}%")
        )->latest()->paginate($perPage)->withQueryString();
    }

   public function generateCode(): string
{
    do {
        $code = 'SUP' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    } while ($this->model->where('code', $code)->exists());

    return $code;
}
}