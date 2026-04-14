<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Category;

class ReportService
{
    public function getReport(array $filters)
    {
        return [
            'transactions' => $this->transactionReport($filters),

            'totalIn' => StockTransaction::where('type', 'in')
                ->when($filters['product_id'] ?? null, fn($q, $id) => $q->where('product_id', $id))
                ->when($filters['date_from'] ?? null, fn($q, $d) => $q->whereDate('transaction_date', '>=', $d))
                ->when($filters['date_to'] ?? null, fn($q, $d) => $q->whereDate('transaction_date', '<=', $d))
                ->sum('quantity'),

            'totalOut' => StockTransaction::where('type', 'out')
                ->when($filters['product_id'] ?? null, fn($q, $id) => $q->where('product_id', $id))
                ->when($filters['date_from'] ?? null, fn($q, $d) => $q->whereDate('transaction_date', '>=', $d))
                ->when($filters['date_to'] ?? null, fn($q, $d) => $q->whereDate('transaction_date', '<=', $d))
                ->sum('quantity'),
        ];
    }

    public function stockSummary()
    {
        return Product::with('category')
            ->select('products.*')
            ->selectRaw('(SELECT SUM(quantity) FROM stock_transactions WHERE product_id = products.id AND type = "in") as total_in')
            ->selectRaw('(SELECT SUM(quantity) FROM stock_transactions WHERE product_id = products.id AND type = "out") as total_out')
            ->paginate(15);
    }

    public function transactionReport(array $filters)
    {
        return StockTransaction::with(['product.category', 'user'])
            ->when($filters['type'] ?? null, fn($q, $t) => $q->where('type', $t))
            ->when($filters['product_id'] ?? null, fn($q, $id) => $q->where('product_id', $id))
            ->when($filters['date_from'] ?? null, fn($q, $d) => $q->whereDate('transaction_date', '>=', $d))
            ->when($filters['date_to'] ?? null, fn($q, $d) => $q->whereDate('transaction_date', '<=', $d))
            ->latest('transaction_date')
            ->paginate(15)
            ->withQueryString();
    }

    public function dashboardStats()
    {
        $chartQuery = StockTransaction::selectRaw('DATE(transaction_date) as date')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('date');

        $chartIn = StockTransaction::selectRaw('SUM(quantity) as total, DATE(transaction_date) as date')
            ->where('type', 'in')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total');

        $chartOut = StockTransaction::selectRaw('SUM(quantity) as total, DATE(transaction_date) as date')
            ->where('type', 'out')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total');

        return [
            'total_products'   => Product::where('is_active', true)->count(),

            'low_stock'        => Product::whereColumn('stock', '<=', 'min_stock')->count(),

            'total_in_today'   => StockTransaction::where('type', 'in')
                ->whereDate('transaction_date', today())
                ->sum('quantity'),

            'total_out_today'  => StockTransaction::where('type', 'out')
                ->whereDate('transaction_date', today())
                ->sum('quantity'),

            'total_categories' => Category::where('is_active', true)->count(),

           
            'recent_transactions' => StockTransaction::with(['product:id,name', 'user'])
                ->has('product') // penting!
                ->latest()
                ->take(5)
                ->get(),

            'low_stock_products' => Product::whereColumn('stock', '<=', 'min_stock')
                ->with('category')
                ->take(5)
                ->get(),

            'chart' => [
                'labels' => $chartQuery,
                'in'     => $chartIn,
                'out'    => $chartOut,
            ],
        ];
    }
}