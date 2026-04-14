<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Support\Str;

class ProductRepository extends BaseRepository
{
    public function __construct(Product $model) {
        parent::__construct($model);
    }

    
    public function getActive()
    {
        return $this->model
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    
    public function search(array $filters, int $perPage = 10)
    {
        return $this->model->with(['category', 'supplier'])
            ->when($filters['search'] ?? null, function ($q, $s) {
                $q->where(function ($q2) use ($s) {
                    $q2->where('name', 'like', "%{$s}%")
                       ->orWhere('code', 'like', "%{$s}%");
                });
            })
            ->when($filters['category_id'] ?? null, fn($q, $id) =>
                $q->where('category_id', $id)
            )
            ->when($filters['supplier_id'] ?? null, fn($q, $id) =>
                $q->where('supplier_id', $id)
            )
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

  
    public function getLowStock()
    {
        return $this->model
            ->whereColumn('stock', '<=', 'min_stock')
            ->where('is_active', true)
            ->with('category')
            ->get();
    }

    
    public function generateCode(): string
    {
        do {
            $code = 'PRD' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        } while ($this->model->where('code', $code)->exists());

        return $code;
    }

    
    public function generateSlug(string $name): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while ($this->model->where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    
    public function generateSlugForUpdate(string $name, int $id): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while (
            $this->model
                ->where('slug', $slug)
                ->where('id', '!=', $id)
                ->exists()
        ) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    
    public function updateStock(int $id, int $quantity, string $type): Product
    {
        $product = $this->find($id);

        if ($type === 'in') {
            $product->increment('stock', $quantity);
        } else {
            $product->decrement('stock', $quantity);
        }

        return $product->fresh();
    }
}