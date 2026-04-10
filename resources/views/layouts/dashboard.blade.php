<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <meta name="user-id" content="{{ auth()->id() }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Caveat:wght@400..700&family=Geist:wght@100..900&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 dark:bg-neutral-900 dark:text-white">
    @include('layouts.partials.header')

    <div class="flex h-screen overflow-y-auto">
        @include('layouts.partials.sidebar')
        <!-- Overlay for mobile -->
        <div id="overlay" class="fixed inset-0 bg-black bg-opacity-30 z-10 hidden lg:hidden"></div>

        <main id="mainContent" class="flex-1 p-6 overflow-y-auto mt-10 space-y-6">
            {{ $slot }}
        </main>
    </div>


    <script src="{{ asset('dist/js/vendor.js') }}" defer></script>

    @stack('script')

    @include('templates/modals')
</body>
</html>
