<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen bg-gray-100 dark:bg-gray-900">
            <!-- Mobile sidebar backdrop -->
            <div x-show="sidebarOpen"
                    x-transition.opacity
                    class="fixed inset-0 z-40 bg-gray-900/50 lg:hidden"
                    style="display: none;"
                    aria-hidden="true"
                    @click="sidebarOpen = false"></div>

            <!-- Sidebar -->
            @include('layouts.sidebar')

            <div class="flex min-h-screen flex-col lg:pl-64">
                <!-- Navbar -->
                @include('layouts.navigation')

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
