<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Stockify') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.css" />
</head>

<body class="bg-gray-100 dark:bg-gray-900">

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 z-50 w-full h-16 bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700">
    <div class="flex items-center justify-between h-full px-4">

        <!-- LEFT -->
        <div class="flex items-center gap-3">
            <button data-drawer-target="sidebar" data-drawer-toggle="sidebar"
                class="sm:hidden p-2 text-gray-500 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                ☰
            </button>

            <span class="font-bold text-lg text-gray-800 dark:text-white">
                Stockify
            </span>
        </div>

        <!-- RIGHT -->
        <div class="text-sm text-gray-700 dark:text-gray-300">
            {{ auth()->user()->name ?? '' }}
        </div>

    </div>
</nav>

<div class="flex">

    <!-- SIDEBAR -->
    <aside id="sidebar"
        class="fixed top-16 left-0 w-64 h-screen bg-white border-r border-gray-200 dark:bg-gray-800 dark:border-gray-700">

        @include('layouts.sidebar')

    </aside>

    <!-- CONTENT -->
    <main class="flex-1 ml-64 pt-16 p-6 min-h-screen">

        @hasSection('header')
            <div class="mb-6">
                @yield('header')
            </div>
        @endif

        @yield('content')

    </main>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.js"></script>

</body>
</html>