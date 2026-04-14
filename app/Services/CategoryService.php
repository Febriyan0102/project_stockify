<?php
namespace App\Services;

use App\Repositories\CategoryRepository;

class CategoryService
{
    public function __construct(
        protected CategoryRepository $repo,
        protected ActivityLogService $logger
    ) {}

    public function list(array $filters)
    {
        return $this->repo->search($filters);
    }

    public function getActive()
    {
        return $this->repo->getActive();
    }

    public function find(int $id)
    {
        return $this->repo->find($id);
    }

    public function create(array $data)
    {
        $cat = $this->repo->create($data);
        $this->logger->log('create', "Created category: {$cat->name}", $cat, [], $data);
        return $cat;
    }

    public function update(int $id, array $data)
    {
        $old = $this->repo->find($id)->toArray();
        $cat = $this->repo->update($id, $data);
        $this->logger->log('update', "Updated category: {$cat->name}", $cat, $old, $data);
        return $cat;
    }

    public function delete(int $id)
    {
        $cat = $this->repo->find($id);
        $this->logger->log('delete', "Deleted category: {$cat->name}", $cat);
        return $this->repo->delete($id);
    }
}