@extends('layouts.app')

@section('content')
<div class="p-4 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1.5">
    <div class="w-full mb-1">
        <div class="mb-4">
            <h1 class="text-xl font-semibold text-gray-900 sm:text-2xl">User Management</h1>
        </div>

        <div class="sm:flex">
            <div class="flex items-center ml-auto space-x-2 sm:space-x-3">
                <a href="{{ route('users.create') }}" 
                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    + Tambah User
                </a>
            </div>
        </div>
    </div>
</div>

<div class="flex flex-col">
    <div class="overflow-x-auto">
        <div class="inline-block min-w-full align-middle">
            <div class="overflow-hidden shadow">

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4 text-xs font-medium text-left text-gray-500 uppercase">No</th>
                            <th class="p-4 text-xs font-medium text-left text-gray-500 uppercase">Nama</th>
                            <th class="p-4 text-xs font-medium text-left text-gray-500 uppercase">Email</th>
                            <th class="p-4 text-xs font-medium text-left text-gray-500 uppercase">Role</th>
                            <th class="p-4 text-xs font-medium text-left text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 text-sm text-gray-900">{{ $loop->iteration }}</td>
                            <td class="p-4 text-sm text-gray-900">{{ $user->name }}</td>
                            <td class="p-4 text-sm text-gray-900">{{ $user->email }}</td>
                            <td class="p-4 text-sm text-gray-900">
                                <span class="px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded">
                                    {{ $user->role ?? '-' }}
                                </span>
                            </td>
                            <td class="p-4 space-x-2">
                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="px-3 py-1 text-xs font-medium text-white bg-yellow-500 rounded hover:bg-yellow-600">
                                    Edit
                                </a>

                                <form action="{{ route('users.destroy', $user->id) }}" 
                                      method="POST" 
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin hapus user?')"
                                            class="px-3 py-1 text-xs font-medium text-white bg-red-600 rounded hover:bg-red-700">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-gray-500">
                                Tidak ada data user
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
@endsection