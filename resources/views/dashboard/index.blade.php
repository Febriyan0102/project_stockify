@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-6xl mx-auto">

    <!-- STATS -->
    <div class="grid md:grid-cols-4 gap-4 mb-6">

        <div class="p-4 bg-white rounded-xl shadow">
            <p class="text-sm text-gray-500">Total Produk</p>
            <h2 class="text-xl font-bold">{{ $stats['total_products'] }}</h2>
        </div>

        <div class="p-4 bg-white rounded-xl shadow">
            <p class="text-sm text-gray-500">Low Stock</p>
            <h2 class="text-xl font-bold text-red-600">{{ $stats['low_stock'] }}</h2>
        </div>

        <div class="p-4 bg-white rounded-xl shadow">
            <p class="text-sm text-gray-500">Masuk Hari Ini</p>
            <h2 class="text-xl font-bold text-green-600">{{ $stats['total_in_today'] }}</h2>
        </div>

        <div class="p-4 bg-white rounded-xl shadow">
            <p class="text-sm text-gray-500">Keluar Hari Ini</p>
            <h2 class="text-xl font-bold text-blue-600">{{ $stats['total_out_today'] }}</h2>
        </div>

    </div>

    <!-- CHART -->
    <div class="bg-white p-5 rounded-xl shadow mb-6">
        <h2 class="text-lg font-semibold mb-4">Grafik Stock (7 Hari)</h2>
        <canvas id="chart"></canvas>
    </div>

    <!-- RECENT TRANSACTIONS -->
    <div class="bg-white p-5 rounded-xl shadow">
        <h2 class="text-lg font-semibold mb-4">Transaksi Terakhir</h2>

        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-3 py-2">Produk</th>
                    <th class="px-3 py-2">Tipe</th>
                    <th class="px-3 py-2">Qty</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stats['recent_transactions'] as $trx)
                <tr class="border-b">
                    <td class="px-3 py-2">
                        {{ $trx->product?->name ?? '-' }}
                    </td>
                    <td class="px-3 py-2">
                        <span class="{{ $trx->type == 'in' ? 'text-green-600' : 'text-red-600' }}">
                            {{ strtoupper($trx->type) }}
                        </span>
                    </td>
                    <td class="px-3 py-2">{{ $trx->quantity }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($stats['chart']['labels']) !!},
        datasets: [
            {
                label: 'Stock Masuk',
                data: {!! json_encode($stats['chart']['in']) !!},
                borderWidth: 2
            },
            {
                label: 'Stock Keluar',
                data: {!! json_encode($stats['chart']['out']) !!},
                borderWidth: 2
            }
        ]
    }
});
</script>

@endsection