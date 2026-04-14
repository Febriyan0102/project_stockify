@extends('layouts.app')

@section('title', 'Tambah Stock Opname')

@section('content')
<div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">

    <h1 class="mb-6 text-2xl font-bold text-gray-900 dark:text-white">
        Tambah Stock Opname
    </h1>

    @if($errors->any())
    <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-700 dark:text-red-400">
        <ul class="list-disc pl-4">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('stock-opnames.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <!-- PRODUK -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Produk *</label>
                <select name="product_id" id="product_id" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">Pilih Produk</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        data-stock="{{ $product->stock }}"
                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->name }} (Stock: {{ $product->stock }})
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- STOCK SISTEM -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Stock Sistem</label>
                <input type="number" id="system_stock" readonly
                    class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
            </div>

            <!-- STOCK FISIK -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Stock Fisik *</label>
                <input type="number" name="physical_stock" value="{{ old('physical_stock') }}" min="0" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
            </div>

            <!-- TANGGAL -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal Opname *</label>
                <input type="date" name="opname_date"
                    value="{{ old('opname_date', date('Y-m-d')) }}" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
            </div>

            <!-- CATATAN -->
            <div class="sm:col-span-2">
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Catatan</label>
                <textarea name="note" rows="3"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ old('note') }}</textarea>
            </div>

        </div>

        <!-- BUTTON -->
        <div class="flex gap-3 mt-6">
            <button type="submit"
                class="px-5 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800">
                Simpan
            </button>

            <a href="{{ route('stock-opnames.index') }}"
                class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                Batal
            </a>
        </div>

    </form>
</div>

<!-- AUTO FILL STOCK -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const productSelect = document.getElementById('product_id');
    const stockInput = document.getElementById('system_stock');

    function setStock() {
        let selected = productSelect.options[productSelect.selectedIndex];
        let stock = selected.getAttribute('data-stock');
        stockInput.value = stock ?? '';
    }

    productSelect.addEventListener('change', setStock);
    setStock();
});
</script>

@endsection