<?php
namespace App\Http\Controllers;

use App\Http\Requests\SupplierRequest;
use App\Repositories\SupplierRepository;
use App\Services\SupplierService;

class SupplierController extends Controller
{
    public function __construct(
        protected SupplierService $service,
        protected SupplierRepository $repo
    ) {}

    public function index() {
        $suppliers = $this->service->list(request()->all());
        return view('suppliers.index', compact('suppliers'));
    }

    public function create() { return view('suppliers.create'); }

    public function store(SupplierRequest $request) {
        $this->service->create($request->validated());
        return redirect()->route('suppliers.index')->with('success', 'Supplier created.');
    }

    public function edit(int $id) {
        $supplier = $this->repo->find($id);
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(SupplierRequest $request, int $id) {
        $this->service->update($id, $request->validated());
        return redirect()->route('suppliers.index')->with('success', 'Supplier updated.');
    }

    public function destroy(int $id) {
        try {
            $this->service->delete($id);
            return redirect()->route('suppliers.index')->with('success', 'Supplier deleted.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Cannot delete: ' . $e->getMessage());
        }
    }
}