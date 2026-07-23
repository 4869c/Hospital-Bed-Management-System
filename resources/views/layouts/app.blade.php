<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HBMS — Hospital Bed Management System')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <div class="flex h-screen overflow-hidden">
        <x-sidebar />

        <div class="flex-1 flex flex-col min-w-0">
            <x-navbar :title="$title ?? 'Dashboard'" :subtitle="$subtitle ?? null" />

            <main class="flex-1 overflow-y-auto px-8 py-6">
            @if(session('success'))
                <x-alert type="success" title="Success">{{ session('success') }}</x-alert>
            @endif
            @if(session('error'))
                <x-alert type="error" title="Error">{{ session('error') }}</x-alert>
            @endif
            @if(session('warning'))
                <x-alert type="warning" title="Warning">{{ session('warning') }}</x-alert>
            @endif
            
            @yield('content')
            </main>

            <x-footer />
        </div>
    </div>
</body>
</html>
