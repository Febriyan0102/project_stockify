@extends('layouts.app')

@section('title', 'Stock Transactions')

@section('content')

<div class="w-full">

    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">

        <!-- TITLE -->
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white mb-6">
            Stock Transactions
        </h1>

        <!-- FILTER + BUTTON -->
        <div class="flex flex-wrap justify-between items-center gap-3 mb-6">

            <!-- FILTER -->
            <form method="GET" class="flex flex-wrap gap-2 items-center">

                <select name="type"
                    class="text-sm border-gray-300 rounded-lg p-2 dark:bg-gray-700 dark:text-white focus:ring-blue-500">
                    <option value="">Semua Type</option>
                    <option value="in" {{ request('type')=='in' ? 'selected' : '' }}>IN</option>
                    <option value="out" {{ request('type')=='out' ? 'selected' : '' }}>OUT</option>
                </select>

                <input type="date" name="date"
                    value="{{ request('date') }}"
                    class="text-sm border-gray-300 rounded-lg p-2 dark:bg-gray-700 dark:text-white">

                <button
                    class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Filter
                </button>

                <a href="{{ route('stock-transactions.index') }}"
                    class="px-4 py-2 text-sm text-white bg-gray-500 rounded-lg hover:bg-gray-600">
                    Reset
                </a>

            </form>

            <!-- BUTTON TAMBAH (FLOWBITE STYLE) -->
            <a href="{{ route('stock-transactions.create') }}"
                class="relative inline-flex items-center justify-center p-0.5 overflow-hidden text-sm font-medium text-white rounded-lg group bg-gradient-to-br from-green-400 to-blue-600 hover:text-white focus:ring-4 focus:outline-none focus:ring-green-200">

                <span class="px-4 py-2.5 bg-green-500 rounded-lg group-hover:bg-transparent transition-all duration-200">
                    + Tambah Transaksi
                </span>

            </a>

        </div>

        <!-- ALERT -->
        @if(session('success'))
            <div class="mb-4 p-4 text-sm text-green-800 bg-green-100 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- TABLE -->
        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">

            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">

                <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Ref</th>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Qty</th>
                        <th class="px-4 py-3">Before</th>
                        <th class="px-4 py-3">After</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transactions as $trx)

                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition">

                        <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                            {{ $trx->reference_number }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $trx->product->name ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            @if($trx->type == 'in')
                                <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-lg">
                                    IN
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-600 rounded-lg">
                                    OUT
                                </span>
                            @endif
                        </td>

                        <td class="px-4 py-3">{{ $trx->quantity }}</td>
                        <td class="px-4 py-3">{{ $trx->stock_before }}</td>
                        <td class="px-4 py-3">{{ $trx->stock_after }}</td>
                        <td class="px-4 py-3">{{ $trx->transaction_date }}</td>

                        <td class="px-4 py-3">
                            <a href="{{ route('stock-transactions.show', $trx->id) }}"
                                class="text-blue-600 hover:underline font-medium">
                                Detail
                            </a>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="8" class="text-center py-6 text-gray-400">
                            Belum ada transaksi
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection