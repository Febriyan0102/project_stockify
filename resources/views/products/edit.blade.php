@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">

    <!-- Header -->
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
             Edit Product
        </h1>
        <a href="{{ route('products.index') }}"
            class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
            ← Back
        </a>
    </div>

    <!-- Card -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6">

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>- {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Name -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Product Name</label>
                    <input type="text" name="name"
                        value="{{ old('name', $product->name) }}"
                        class="w-full p-2.5 border rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Code -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Product Code</label>
                    <input type="text" name="code"
                        value="{{ old('code', $product->code) }}"
                        class="w-full p-2.5 border rounded-lg dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Category -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
                    <select name="category_id"
                        class="w-full p-2.5 border rounded-lg dark:bg-gray-700 dark:text-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Supplier -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Supplier</label>
                    <select name="supplier_id"
                        class="w-full p-2.5 border rounded-lg dark:bg-gray-700 dark:text-white">
                        <option value="">-- Optional --</option>
                        @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}"
                                {{ $product->supplier_id == $sup->id ? 'selected' : '' }}>
                                {{ $sup->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Price -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Selling Price</label>
                    <input type="number" name="selling_price"
                        value="{{ old('selling_price', $product->selling_price) }}"
                        class="w-full p-2.5 border rounded-lg dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Stock -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Stock</label>
                    <input type="number" name="stock"
                        value="{{ old('stock', $product->stock) }}"
                        class="w-full p-2.5 border rounded-lg dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Min Stock -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Min Stock</label>
                    <input type="number" name="min_stock"
                        value="{{ old('min_stock', $product->min_stock) }}"
                        class="w-full p-2.5 border rounded-lg dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Status -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                    <select name="is_active"
                        class="w-full p-2.5 border rounded-lg dark:bg-gray-700 dark:text-white">
                        <option value="1" {{ $product->is_active ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !$product->is_active ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

            </div>

            <!-- Button -->
            <div class="mt-6 flex justify-end gap-3">
                <a href="{{ route('products.index') }}"
                    class="px-5 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                    Cancel
                </a>

                <button type="submit"
                    class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Update Product
                </button>
            </div>

        </form>
    </div>
</div>
@endsection