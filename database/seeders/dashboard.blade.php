@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">
    <h1 class="mb-6 text-2xl font-bold text-gray-900 dark:text-white">Dashboard</h1>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-2 xl:grid-cols-4">
        <div class="p-4 bg-blue-50 border border-blue-100 rounded-lg dark:bg-gray-700">
            <div class="flex items-center">
                <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center dark:bg-blue-900">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/><path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Total Products</span>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $stats['total_products'] }}</h3>
                </div>
            </div>
        </div>

        <div class="p-4 bg-red-50 border border-red-100 rounded-lg dark:bg-gray-700">
            <div class="flex items-center">
                <div class="flex-shrink-0 w-12 h-12 bg-red-100 rounded-full flex items-center justify-center dark:bg-red-900">
                    <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Low Stock</span>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $stats['low_stock'] }}</h3>
                </div>
            </div>
        </div>

        <div class="p-4 bg-green-50 border border-green-100 rounded-lg dark:bg-gray-700">
            <div class="flex items-center">
                <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-full flex items-center justify-center dark:bg-green-900">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Stock In Today</span>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $stats['total_in_today'] }}</h3>
                </div>
            </div>
        </div>

        <div class="p-4 bg-yellow-50 border border-yellow-100 rounded-lg dark:bg-gray-700">
            <div class="flex items-center">
                <div class="flex-shrink-0 w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center dark:bg-yellow-900">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Stock Out Today</span>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $stats['total_out_today'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
        <!-- Recent Transactions -->
        <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Recent Transactions</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-2">Product</th>
                            <th class="px-4 py-2">Type</th>
                            <th class="px-4 py-2">Qty</th>
                            <th class="px-4 py-2">By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats['recent_transactions'] as $tx)
                        <tr class="border-b dark:border-gray-700">
                            <td class="px-4 py-2 font-medium text-gray-900 dark:text-white">{{ $tx->product->name ?? '-' }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $tx->type === 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ strtoupper($tx->type) }}
                                </span>
                            </td>
                            <td class="px-4 py-2">{{ $tx->quantity }}</td>
                            <td class="px-4 py-2">{{ $tx->user->name ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-4 py-4 text-center">No transactions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Low Stock Alerts -->
        <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">⚠️ Low Stock Alerts</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-2">Product</th>
                            <th class="px-4 py-2">Stock</th>
                            <th class="px-4 py-2">Min</th>
                            <th class="px-4 py-2">Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats['low_stock_products'] as $p)
                        <tr class="border-b dark:border-gray-700">
                            <td class="px-4 py-2 font-medium text-gray-900 dark:text-white">{{ $p->name }}</td>
                            <td class="px-4 py-2 text-red-600 font-bold">{{ $p->stock }}</td>
                            <td class="px-4 py-2">{{ $p->min_stock }}</td>
                            <td class="px-4 py-2">{{ $p->category->name ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-4 py-4 text-center text-green-600">All stocks are sufficient! ✓</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection