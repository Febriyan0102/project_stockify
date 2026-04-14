<?php
namespace App\Services;

use App\Models\Product;
use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

class ProductService
{
    public function __construct(
        protected ProductRepository $repo,
        protected ActivityLogService $logger
    ) {}

    public function list(array $filters)
    {
        return $this->repo->search($filters);
    }

    public function find(int $id)
    {
        return $this->repo->find($id);
    }

    public function getLowStock()
    {
        return $this->repo->getLowStock();
    }

    
    private function generateBaseSlug(string $name): string
    {
        return Str::slug($name);
    }

    
    public function create(array $data)
    {
        
        $data['code'] = $this->repo->generateCode();

        $baseSlug = $this->generateBaseSlug($data['name']);
        $count = 0;

        do {
            $slug = $count === 0 ? $baseSlug : $baseSlug . '-' . $count;
            $data['slug'] = $slug;

            try {
                // IMAGE
                if (isset($data['image'])) {
                    $data['image'] = $data['image']->store('products', 'public');
                }

                $product = $this->repo->create($data);

                $this->logger->log('create', "Created product: {$product->name}", $product);

                return $product;

            } catch (QueryException $e) {

                
                if (str_contains($e->getMessage(), 'products_slug_unique')) {
                    $count++;
                    continue;
                }

                throw $e;
            }

        } while (true);
    }

    
    
    public function update(int $id, array $data)
    {
        $product = $this->repo->find($id);
        $old = $product->toArray();

        $baseSlug = $this->generateBaseSlug($data['name'] ?? $product->name);
        $count = 0;

        do {
            $slug = $count === 0 ? $baseSlug : $baseSlug . '-' . $count;
            $data['slug'] = $slug;

            try {
                // IMAGE
                if (isset($data['image'])) {
                    if ($product->image) {
                        Storage::disk('public')->delete($product->image);
                    }
                    $data['image'] = $data['image']->store('products', 'public');
                }

                $product = $this->repo->update($id, $data);

                $this->logger->log('update', "Updated product: {$product->name}", $product, $old, $data);

                return $product;

            } catch (QueryException $e) {

                
                if (str_contains($e->getMessage(), 'products_slug_unique')) {
                    $count++;
                    continue;
                }

                throw $e;
            }

        } while (true);
    }

    
    public function delete(int $id)
    {
        $product = $this->repo->find($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $this->logger->log('delete', "Deleted product: {$product->name}", $product);

        return $this->repo->delete($id);
    }
}