@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="w-full px-4">

    <div class="bg-white dark:bg-gray-800 border rounded-xl shadow-sm p-5">

        <!-- HEADER -->
        <div class="mb-5">
            <h1 class="text-xl font-semibold text-gray-800 dark:text-white">
                Laporan Stock
            </h1>
            <p class="text-sm text-gray-500">
                Data transaksi stock masuk & keluar
            </p>
        </div>

        <!-- FILTER -->
        <form method="GET" class="grid md:grid-cols-5 gap-3 mb-5">

            <!-- Tanggal Dari -->
            <div>
                <label class="text-xs">Dari</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="w-full text-sm border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
            </div>

            <!-- Tanggal Sampai -->
            <div>
                <label class="text-xs">Sampai</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                    class="w-full text-sm border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
            </div>

            <!-- Produk -->
            <div>
                <label class="text-xs">Produk</label>
                <select name="product_id"
                    class="w-full text-sm border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
                    <option value="">Semua</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tipe -->
            <div>
                <label class="text-xs">Tipe</label>
                <select name="type"
                    class="w-full text-sm border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
                    <option value="">Semua</option>
                    <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Stock Masuk</option>
                    <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Stock Keluar</option>
                </select>
            </div>

            <!-- BUTTON -->
            <div class="flex items-end gap-2">
                <button class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Filter
                </button>

                <a href="{{ route('reports.index') }}"
                    class="px-3 py-2 text-sm bg-gray-400 text-white rounded-lg">
                    Reset
                </a>
            </div>

        </form>

        <!-- SUMMARY -->
        <div class="grid md:grid-cols-3 gap-4 mb-6">

            <div class="p-4 bg-green-100 rounded-lg">
                <p class="text-sm text-green-700">Total Stock Masuk</p>
                <h2 class="text-xl font-bold text-green-800">
                    {{ $totalIn ?? 0 }}
                </h2>
            </div>

            <div class="p-4 bg-red-100 rounded-lg">
                <p class="text-sm text-red-700">Total Stock Keluar</p>
                <h2 class="text-xl font-bold text-red-800">
                    {{ $totalOut ?? 0 }}
                </h2>
            </div>

            <div class="p-4 bg-blue-100 rounded-lg">
                <p class="text-sm text-blue-700">Selisih</p>
                <h2 class="text-xl font-bold text-blue-800">
                    {{ ($totalIn ?? 0) - ($totalOut ?? 0) }}
                </h2>
            </div>

        </div>

        <!-- TABLE -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm border">

                <thead class="bg-gray-100 dark:bg-gray-700 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3">Qty</th>
                        <th class="px-4 py-3">Stock Before</th>
                        <th class="px-4 py-3">Stock After</th>
                        <th class="px-4 py-3">Catatan</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($transactions as $trx)
                <tr class="border-b hover:bg-gray-50 dark:hover:bg-gray-700">

                    <td class="px-4 py-3 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($trx->transaction_date)->format('d-m-Y') }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $trx->product->name ?? '-' }}
                    </td>

                    <td class="px-4 py-3">
                        @if($trx->type == 'in')
                            <span class="text-green-600 font-semibold">IN</span>
                        @else
                            <span class="text-red-600 font-semibold">OUT</span>
                        @endif
                    </td>

                    <td class="px-4 py-3 text-center">
                        {{ $trx->quantity }}
                    </td>

                    <td class="px-4 py-3 text-center">
                        {{ $trx->stock_before }}
                    </td>

                    <td class="px-4 py-3 text-center">
                        {{ $trx->stock_after }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $trx->notes ?? '-' }}
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-6 text-gray-400">
                        Tidak ada data
                    </td>
                </tr>
                @endforelse
                </tbody>

            </table>
        </div>

        <!-- PAGINATION -->
        <div class="mt-4">
            {{ $transactions->links() }}
        </div>

    </div>
</div>
@endsection