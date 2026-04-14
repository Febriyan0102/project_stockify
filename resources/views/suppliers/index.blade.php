@extends('layouts.app')

@section('title', 'Suppliers')

@section('content')
<div class="max-w-6xl mx-auto">

    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm p-5">

        <!-- HEADER -->
        <div class="flex justify-between items-end mb-5">
            <h1 class="text-xl font-semibold text-gray-800 dark:text-white">
                Suppliers
            </h1>

            <a href="{{ route('suppliers.create') }}"
                class="px-4 py-1.5 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 mt-3">
                + Tambah Supplier
            </a>
        </div>

        <!-- ALERT -->
        @if(session('success'))
            <div class="mb-4 p-3 text-sm text-green-800 bg-green-100 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- TABLE -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Alamat</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($suppliers as $supplier)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">

                        <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                            {{ $supplier->name }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $supplier->email ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $supplier->phone ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $supplier->address ?? '-' }}
                        </td>

                        <td class="px-4 py-3 flex gap-3">

                            <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                class="text-yellow-600 hover:underline text-sm">
                                Edit
                            </a>

                            <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus supplier ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500 hover:underline text-sm">
                                    Delete
                                </button>
                            </form>

                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-400">
                            Belum ada supplier
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection