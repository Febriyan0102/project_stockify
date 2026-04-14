@extends('layouts.app')

@section('title', 'Stock Opname')

@section('content')
<div class="w-full px-4">

    <div class="bg-white dark:bg-gray-800 border rounded-xl shadow-sm p-5">

        <!-- HEADER -->
        <div class="flex justify-between items-end mb-5">
            <h1 class="text-xl font-semibold text-gray-800 dark:text-white">
                Stock Opname
            </h1>

            <a href="{{ route('stock-opnames.create') }}"
                class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                + Tambah Transaksi
            </a>
        </div>

        <!-- ALERT -->
        @if(session('success'))
            <div class="mb-4 p-3 text-green-800 bg-green-100 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- TABLE -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border border-gray-200 dark:border-gray-700">

                <thead class="bg-gray-100 dark:bg-gray-700 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Stock Sistem</th>
                        <th class="px-4 py-3">Stock Fisik</th>
                        <th class="px-4 py-3">Selisih</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($opnames as $item)
                <tr class="border-b hover:bg-gray-50 dark:hover:bg-gray-700">

                    <!-- TANGGAL -->
                    <td class="px-4 py-3 whitespace-nowrap">
                        {{ $item->opname_date ? \Carbon\Carbon::parse($item->opname_date)->format('d-m-Y') : '-' }}
                    </td>

                    <!-- PRODUK -->
                    <td class="px-4 py-3 whitespace-nowrap">
                        {{ $item->product->name ?? '-' }}
                    </td>

                    <!-- STOCK SISTEM -->
                    <td class="px-4 py-3 text-center">
                        {{ $item->system_stock ?? 0 }}
                    </td>

                    <!-- STOCK FISIK -->
                    <td class="px-4 py-3 text-center">
                        {{ $item->physical_stock ?? 0 }}
                    </td>

                    <!-- SELISIH -->
                    <td class="px-4 py-3 text-center font-semibold
                        {{ $item->difference > 0 ? 'text-green-600' : ($item->difference < 0 ? 'text-red-600' : '') }}">
                        {{ $item->difference ?? 0 }}
                    </td>

                    <!-- STATUS -->
                    <td class="px-4 py-3 text-center">
                        @if($item->status == 'pending')
                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded">Pending</span>
                        @elseif($item->status == 'approved')
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded">Approved</span>
                        @else
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded">Rejected</span>
                        @endif
                    </td>

                    <!-- AKSI -->
                    <td class="px-4 py-3">
                        <div class="flex justify-center gap-3">

                            @if($item->status == 'pending')
                                <form action="{{ route('stock-opnames.approve', $item->id) }}" method="POST">
                                    @csrf
                                    <button class="text-green-600 hover:underline text-sm">
                                        Approve
                                    </button>
                                </form>

                                <form action="{{ route('stock-opnames.reject', $item->id) }}" method="POST">
                                    @csrf
                                    <button class="text-red-600 hover:underline text-sm">
                                        Reject
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif

                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-6 text-gray-400">
                        Belum ada data
                    </td>
                </tr>
                @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>
@endsection