@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="max-w-4xl mx-auto">

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
            Detail Produk
        </h1>
    </div>

    <!-- Card -->
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl p-6">

        <!-- Nama & Status -->
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-xl font-medium text-gray-900 dark:text-white">
                    {{ $product->name }}
                </h2>
                <p class="text-sm text-gray-500">
                    {{ $product->code }}
                </p>
            </div>

            <!-- Status -->
            @if($product->is_active)
                <span class="text-xs px-2.5 py-1 rounded-full bg-green-100 text-green-600">
                    Active
                </span>
            @else
                <span class="text-xs px-2.5 py-1 rounded-full bg-gray-200 text-gray-600">
                    Nonaktif
                </span>
            @endif
        </div>

        <hr class="my-4">

        <!-- Detail -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">

            <div>
                <p class="text-gray-500">Kategori</p>
                <p class="text-gray-800 dark:text-white font-medium">
                    {{ $product->category->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500">Supplier</p>
                <p class="text-gray-800 dark:text-white font-medium">
                    {{ $product->supplier->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500">Harga Jual</p>
                <p class="text-gray-800 dark:text-white font-medium">
                    Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="text-gray-500">Stock</p>
                <p class="{{ $product->isLowStock() ? 'text-red-500 font-medium' : 'text-gray-800 dark:text-white font-medium' }}">
                    {{ $product->stock }}
                </p>
            </div>

            <div>
                <p class="text-gray-500">Min Stock</p>
                <p class="text-gray-800 dark:text-white font-medium">
                    {{ $product->min_stock }}
                </p>
            </div>

            <div>
                <p class="text-gray-500">Dibuat</p>
                <p class="text-gray-800 dark:text-white font-medium">
                    {{ $product->created_at->format('d M Y') }}
                </p>
            </div>

        </div>

        <hr class="my-6">

        <!-- Actions -->
        <div class="flex justify-end gap-5 text-sm">

            <!-- Kembali -->
            <a href="{{ route('products.index') }}"
                class="text-gray-600 hover:underline dark:text-gray-400">
                Kembali
            </a>

            <!-- Edit -->
            <a href="{{ route('products.edit', $product->id) }}"
                class="text-blue-600 hover:underline dark:text-blue-400">
                Edit
            </a>

            <!-- Delete -->
            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                onsubmit="return confirm('Yakin hapus produk ini?')">
                @csrf
                @method('DELETE')

                <button type="submit"
                    class="text-red-500 hover:underline dark:text-red-400">
                    Delete
                </button>
            </form>

        </div>

    </div>
</div>
@endsection