<?php
namespace App\Services;

use App\Repositories\SupplierRepository;

class SupplierService
{
    public function __construct(
        protected SupplierRepository $repo,
        protected ActivityLogService $logger
    ) {}

    public function list(array $filters) { return $this->repo->search($filters); }
    public function getActive() { return $this->repo->getActive(); }

    public function create(array $data) {
        $data['code'] = $this->repo->generateCode();
        $sup = $this->repo->create($data);
        $this->logger->log('create', "Created supplier: {$sup->name}", $sup);
        return $sup;
    }

    public function update(int $id, array $data) {
        $old = $this->repo->find($id)->toArray();
        $sup = $this->repo->update($id, $data);
        $this->logger->log('update', "Updated supplier: {$sup->name}", $sup, $old, $data);
        return $sup;
    }

    public function delete(int $id) {
        $sup = $this->repo->find($id);
        $this->logger->log('delete', "Deleted supplier: {$sup->name}", $sup);
        return $this->repo->delete($id);
    }
}