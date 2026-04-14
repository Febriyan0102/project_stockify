<?php
namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        protected UserRepository $repo,
        protected ActivityLogService $logger
    ) {}

    public function list(array $filters) { return $this->repo->search($filters); }
    public function find(int $id) { return $this->repo->find($id); }

    public function create(array $data) {
        $data['password'] = Hash::make($data['password']);
        $user = $this->repo->create($data);
        $this->logger->log('create', "Created user: {$user->name}", $user);
        return $user;
    }

    public function update(int $id, array $data) {
        if (empty($data['password'])) unset($data['password']);
        else $data['password'] = Hash::make($data['password']);
        $user = $this->repo->update($id, $data);
        $this->logger->log('update', "Updated user: {$user->name}", $user);
        return $user;
    }

    public function delete(int $id) {
        $user = $this->repo->find($id);
        $this->logger->log('delete', "Deleted user: {$user->name}", $user);
        return $this->repo->delete($id);
    }
}