@extends('layouts.app')

@section('title', 'Categories')

@section('content')

<div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">

    <!-- HEADER -->
    <div class="flex items-center justify-between mb-4">

        <h1 class="text-lg font-semibold text-gray-900 dark:text-white">
            Categories
        </h1>

        <a href="{{ route('categories.create') }}"
           class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none">
            + Add Category
        </a>

    </div>

    <!-- SUCCESS ALERT -->
    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-700 dark:text-green-400">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABLE -->
    <div class="relative overflow-x-auto">

        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">

            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($categories as $cat)

                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">

                    <!-- NAME -->
                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                        {{ $cat->name }}
                    </td>

                    <!-- STATUS -->
                    <td class="px-6 py-4">
                        @if($cat->is_active)
                            <span class="px-2 py-1 text-xs font-medium text-green-800 bg-green-100 rounded dark:bg-green-900 dark:text-green-300">
                                Active
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium text-gray-800 bg-gray-200 rounded dark:bg-gray-700 dark:text-gray-300">
                                Nonaktif
                            </span>
                        @endif
                    </td>

                    <!-- ACTION -->
                    <td class="px-6 py-4 text-right space-x-3">

                        <a href="{{ route('categories.edit', $cat->id) }}"
                           class="font-medium text-blue-600 hover:underline dark:text-blue-500">
                            Edit
                        </a>

                        <form action="{{ route('categories.destroy', $cat->id) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Hapus kategori ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="font-medium text-red-600 hover:underline dark:text-red-500">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="3" class="px-6 py-8 text-center text-gray-400">
                        Tidak ada kategori
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection