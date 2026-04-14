@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">

    <h1 class="mb-6 text-2xl font-bold text-gray-900 dark:text-white">
        Tambah Produk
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

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <!-- NAMA -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Produk *</label>
                <input type="text" name="name" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
            </div>

            <!-- CATEGORY -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Category *</label>
                <select name="category_id" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">Pilih Category</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- SUPPLIER -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Supplier</label>
                <select name="supplier_id"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">Optional</option>
                    @foreach($suppliers as $sup)
                    <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- HARGA -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Harga *</label>
                <input type="number" name="selling_price" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
            </div>

            <!-- STOCK -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Stock *</label>
                <input type="number" name="stock" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
            </div>

            <!-- MIN STOCK -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Min Stock</label>
                <input type="number" name="min_stock" value="0"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
            </div>

            <!-- STATUS -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Status</label>
                <select name="is_active"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>

        </div>

        <!-- BUTTON -->
        <div class="flex gap-3 mt-6">
            <button type="submit"
                class="px-5 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800">
                Simpan
            </button>

            <a href="{{ route('products.index') }}"
                class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                Batal
            </a>
        </div>

    </form>
</div>
@endsection