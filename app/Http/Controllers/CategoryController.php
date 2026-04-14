<?php
namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    public function __construct(protected CategoryService $service) {}

    public function index() {
        $categories = $this->service->list(request()->all());
        return view('categories.index', compact('categories'));
    }

    public function create() { return view('categories.create'); }

    public function store(CategoryRequest $request) {
        $this->service->create($request->validated());
        return redirect()->route('categories.index')->with('success', 'Category created.');
    }

    public function edit(int $id) {
        $category = $this->service->find($id) ?? abort(404);
        // find is on base repo, expose via service
        return view('categories.edit', ['category' => app(\App\Repositories\CategoryRepository::class)->find($id)]);
    }

    public function update(CategoryRequest $request, int $id) {
        $this->service->update($id, $request->validated());
        return redirect()->route('categories.index')->with('success', 'Category updated.');
    }

    public function destroy(int $id) {
        try {
            $this->service->delete($id);
            return redirect()->route('categories.index')->with('success', 'Category deleted.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Cannot delete: ' . $e->getMessage());
        }
    }
}