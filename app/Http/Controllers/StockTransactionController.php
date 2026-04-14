<?php
namespace App\Http\Controllers;

use App\Http\Requests\StockTransactionRequest;
use App\Repositories\ProductRepository;
use App\Services\StockTransactionService;

class StockTransactionController extends Controller
{
    public function __construct(
        protected StockTransactionService $service,
        protected ProductRepository $productRepo
    ) {}

    public function index() {
        $transactions = $this->service->list(request()->all());
        $summary      = $this->service->getSummary();
        return view('stock-transactions.index', compact('transactions', 'summary'));
    }

    public function create() {
        $products = $this->productRepo->all();
        return view('stock-transactions.create', compact('products'));
    }

    public function store(StockTransactionRequest $request) {
        try {
            $this->service->create($request->validated());
            return redirect()->route('stock-transactions.index')->with('success', 'Transaction recorded.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id) {
        $transaction = app(\App\Repositories\StockTransactionRepository::class)->find($id);
        return view('stock-transactions.show', compact('transaction'));
    }
}