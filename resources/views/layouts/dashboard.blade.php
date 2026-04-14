<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Flowbite -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.css" />
</head>

<body class="bg-gray-100 dark:bg-gray-900">

    <!-- NAVBAR -->
    <div class="fixed top-0 left-0 w-full z-50">
        @include('layouts.navbar')
    </div>

    <div class="flex">

        <!-- SIDEBAR -->
        <div class="fixed top-16 left-0 z-40 w-64 h-screen">
            @include('layouts.sidebar')
        </div>

        <!-- CONTENT -->
        <div class="ml-64 w-full pt-20 p-6">
            @yield('content')
        </div>

    </div>

    <!-- Flowbite JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.js"></script>

</body>
</html>