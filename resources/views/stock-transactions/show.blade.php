@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')

<div class="w-full max-w-4xl mx-auto">

    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border border-gray-200 dark:border-gray-700">

        <!-- TITLE -->
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white mb-6">
            Detail Transaksi
        </h1>

        <!-- DETAIL -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                <span class="text-gray-500">Ref</span>
                <p class="font-medium text-gray-900 dark:text-white">
                    {{ $transaction->reference_number }}
                </p>
            </div>

            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                <span class="text-gray-500">Produk</span>
                <p class="font-medium text-gray-900 dark:text-white">
                    {{ $transaction->product->name }}
                </p>
            </div>

            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                <span class="text-gray-500">Type</span>
                <p class="font-medium">
                    @if($transaction->type == 'in')
                        <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-lg">
                            {{ strtoupper($transaction->type) }}
                        </span>
                    @else
                        <span class="px-2 py-1 text-xs bg-red-100 text-red-600 rounded-lg">
                            {{ strtoupper($transaction->type) }}
                        </span>
                    @endif
                </p>
            </div>

            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                <span class="text-gray-500">Qty</span>
                <p class="font-medium text-gray-900 dark:text-white">
                    {{ $transaction->quantity }}
                </p>
            </div>

            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                <span class="text-gray-500">Stock Before</span>
                <p class="font-medium text-gray-900 dark:text-white">
                    {{ $transaction->stock_before }}
                </p>
            </div>

            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                <span class="text-gray-500">Stock After</span>
                <p class="font-medium text-gray-900 dark:text-white">
                    {{ $transaction->stock_after }}
                </p>
            </div>

            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg md:col-span-2">
                <span class="text-gray-500">Tanggal</span>
                <p class="font-medium text-gray-900 dark:text-white">
                    {{ $transaction->transaction_date }}
                </p>
            </div>

            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg md:col-span-2">
                <span class="text-gray-500">Catatan</span>
                <p class="font-medium text-gray-900 dark:text-white">
                    {{ $transaction->notes ?? '-' }}
                </p>
            </div>

        </div>

        <!-- BUTTON -->
        <div class="mt-6 flex justify-end">

            <a href="{{ route('stock-transactions.index') }}"
                class="inline-flex items-center justify-center px-5 py-2 text-sm font-medium text-white bg-gray-600 rounded-lg hover:bg-gray-700 focus:ring-4 focus:outline-none focus:ring-gray-300">

                ← Kembali

            </a>

        </div>

    </div>

</div>

@endsection