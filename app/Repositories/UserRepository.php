<?php
namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    public function __construct(User $model) {
        parent::__construct($model);
    }

    public function search(array $filters, int $perPage = 10) {
        return $this->model->when($filters['search'] ?? null, fn($q, $s) =>
            $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")
        )->when($filters['role'] ?? null, fn($q, $r) =>
            $q->where('role', $r)
        )->latest()->paginate($perPage)->withQueryString();
    }
}