<?php
namespace App\Http\Controllers;

use App\Http\Requests\StockOpnameRequest;
use App\Repositories\ProductRepository;
use App\Repositories\StockOpnameRepository;
use App\Services\StockOpnameService;

class StockOpnameController extends Controller
{
    public function __construct(
        protected StockOpnameService $service,
        protected StockOpnameRepository $repo,
        protected ProductRepository $productRepo
    ) {}

    public function index() {
        $opnames = $this->service->list(request()->all());
        return view('stock-opnames.index', compact('opnames'));
    }

    public function create() {
        $products = $this->productRepo->all();
        return view('stock-opnames.create', compact('products'));
    }

    public function store(StockOpnameRequest $request) {
        $this->service->create($request->validated());
        return redirect()->route('stock-opnames.index')->with('success', 'Opname submitted.');
    }

    public function approve(int $id) {
        try {
            $this->service->approve($id);
            return redirect()->back()->with('success', 'Opname approved and stock adjusted.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function reject(int $id) {
        $this->service->reject($id);
        return redirect()->back()->with('success', 'Opname rejected.');
    }
}