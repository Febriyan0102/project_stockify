<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Repositories\SupplierRepository;
use App\Services\ProductService;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $service,
        protected ProductRepository $repo,
        protected CategoryRepository $categoryRepo,
        protected SupplierRepository $supplierRepo
    ) {}

    public function index()
    {
        $products   = $this->service->list(request()->all());
        $categories = $this->categoryRepo->getActive();
        $suppliers  = $this->supplierRepo->getActive();

        return view('products.index', compact('products', 'categories', 'suppliers'));
    }

    public function create()
    {
        $categories = $this->categoryRepo->getActive();
        $suppliers  = $this->supplierRepo->getActive();

        return view('products.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'selling_price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        // ❌ JANGAN GENERATE CODE DISINI LAGI
        $this->service->create($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function show(int $id)
    {
        $product = $this->repo->find($id);
        return view('products.show', compact('product'));
    }

    public function edit(int $id)
    {
        $product    = $this->repo->find($id);
        $categories = $this->categoryRepo->getActive();
        $suppliers  = $this->supplierRepo->getActive();

        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'selling_price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $this->service->update($id, $request->all());

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(int $id)
    {
        try {
            $this->service->delete($id);

            return redirect()->route('products.index')
                ->with('success', 'Product deleted.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}