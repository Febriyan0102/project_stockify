<?php
namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Repositories\UserRepository;
use App\Services\UserService;

class UserController extends Controller
{
    public function __construct(
        protected UserService $service,
        protected UserRepository $repo
    ) {}

    public function index() {
        $users = $this->service->list(request()->all());
        return view('users.index', compact('users'));
    }

    public function create() { return view('users.create'); }

    public function store(UserRequest $request) {
        $this->service->create($request->validated());
        return redirect()->route('users.index')->with('success', 'User created.');
    }

    public function edit(int $id) {
        $user = $this->repo->find($id);
        return view('users.edit', compact('user'));
    }

    public function update(UserRequest $request, int $id) {
        $this->service->update($id, $request->validated());
        return redirect()->route('users.index')->with('success', 'User updated.');
    }

    public function destroy(int $id) {
        try {
            $this->service->delete($id);
            return redirect()->route('users.index')->with('success', 'User deleted.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}