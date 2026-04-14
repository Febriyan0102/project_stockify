@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm p-5">

        <h1 class="text-xl font-semibold mb-5 text-gray-800 dark:text-white">
            ✏️ Edit Category
        </h1>

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg text-sm">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>- {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4">

                <!-- Name -->
                <div>
                    <label class="block text-sm mb-1 text-gray-700 dark:text-gray-300">
                        Nama Category
                    </label>
                    <input type="text" name="name"
                        value="{{ old('name', $category->name) }}"
                        class="w-full text-sm border rounded-lg p-2 dark:bg-gray-700 dark:text-white"
                        required>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm mb-1 text-gray-700 dark:text-gray-300">
                        Deskripsi
                    </label>
                    <textarea name="description"
                        class="w-full text-sm border rounded-lg p-2 dark:bg-gray-700 dark:text-white"
                        rows="3">{{ old('description', $category->description) }}</textarea>
                </div>

            </div>

            <!-- Button -->
            <div class="flex justify-end gap-2 mt-5">
                <a href="{{ route('categories.index') }}"
                    class="px-3 py-1.5 text-sm bg-gray-400 text-white rounded-lg hover:bg-gray-500">
                    Batal
                </a>

                <button type="submit"
                    class="px-4 py-1.5 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection