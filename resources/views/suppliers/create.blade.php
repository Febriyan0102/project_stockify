@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm p-5">

        <!-- HEADER -->
        <h1 class="text-xl font-semibold mb-5 text-gray-800 dark:text-white">
            Tambah Supplier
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

        <!-- FORM -->
        <form action="{{ route('suppliers.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf

            <!-- Nama -->
            <div>
                <label class="block text-sm mb-1 text-gray-700 dark:text-gray-300">
                    Nama Supplier
                </label>
                <input type="text" name="name"
                    value="{{ old('name') }}"
                    class="w-full text-sm border rounded-lg p-2 dark:bg-gray-700 dark:text-white"
                    placeholder="PT Sumber Makmur"
                    required>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm mb-1 text-gray-700 dark:text-gray-300">
                    Email
                </label>
                <input type="email" name="email"
                    value="{{ old('email') }}"
                    class="w-full text-sm border rounded-lg p-2 dark:bg-gray-700 dark:text-white"
                    placeholder="supplier@email.com">
            </div>

            <!-- Phone -->
            <div>
                <label class="block text-sm mb-1 text-gray-700 dark:text-gray-300">
                    No HP
                </label>
                <input type="text" name="phone"
                    value="{{ old('phone') }}"
                    class="w-full text-sm border rounded-lg p-2 dark:bg-gray-700 dark:text-white"
                    placeholder="08123456789">
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm mb-1 text-gray-700 dark:text-gray-300">
                    Status
                </label>
                <select name="is_active"
                    class="w-full text-sm border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>

            <!-- Alamat -->
            <div class="md:col-span-2">
                <label class="block text-sm mb-1 text-gray-700 dark:text-gray-300">
                    Alamat
                </label>
                <textarea name="address"
                    class="w-full text-sm border rounded-lg p-2 dark:bg-gray-700 dark:text-white"
                    rows="3"
                    placeholder="Alamat lengkap supplier">{{ old('address') }}</textarea>
            </div>

            <!-- BUTTON -->
            <div class="md:col-span-2 flex justify-end gap-2 mt-3">

                <a href="{{ route('suppliers.index') }}"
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