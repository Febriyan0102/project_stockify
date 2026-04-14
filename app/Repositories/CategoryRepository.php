<?php
namespace App\Repositories;

use App\Models\Category;

class CategoryRepository extends BaseRepository
{
    public function __construct(Category $model) {
        parent::__construct($model);
    }

    public function getActive() {
        return $this->model->where('is_active', true)->orderBy('name')->get();
    }

    public function search(array $filters, int $perPage = 10) {
        return $this->model->when($filters['search'] ?? null, fn($q, $s) =>
            $q->where('name', 'like', "%{$s}%")
        )->latest()->paginate($perPage)->withQueryString();
    }
}