<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — E-Agenda Hakim</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full font-sans antialiased" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden bg-gray-50">

        {{-- ─── SIDEBAR ─── --}}
        @include('layouts.partials.sidebar-admin')

        {{-- ─── MOBILE OVERLAY ─── --}}
        <div
            x-show="sidebarOpen"
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false"
            class="fixed inset-0 z-20 bg-gray-900 bg-opacity-50 lg:hidden"
        ></div>

        {{-- ─── MAIN CONTENT ─── --}}
        <div class="flex flex-1 flex-col overflow-hidden">

            {{-- Navbar --}}
            @include('layouts.partials.navbar-admin')

            {{-- Page Content --}}
            <main class="flex-1 overflow-y-auto p-6">
                {{-- Breadcrumb --}}
                @hasSection('breadcrumb')
                    <div class="mb-4">
                        @yield('breadcrumb')
                    </div>
                @endif

                {{-- Flash Messages --}}
                @include('layouts.partials.flash')

                {{-- Content --}}
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
