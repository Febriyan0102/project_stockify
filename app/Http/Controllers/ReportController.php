<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use App\Repositories\ProductRepository;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $service,
        protected ProductRepository $productRepo
    ) {}

    public function index()
    {
        $data = $this->service->getReport(request()->all());

        $products = $this->productRepo->getActive(); // 🔥 WAJIB

        return view('reports.index', [
            'transactions' => $data['transactions'],
            'totalIn' => $data['totalIn'],
            'totalOut' => $data['totalOut'],
            'products' => $products, 
        ]);
    }
}