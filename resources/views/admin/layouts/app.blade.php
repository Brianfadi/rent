<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Rent Management') }} - Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="flex min-h-screen bg-gray-50">
        @include('admin.layouts.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            {{-- Top header bar --}}
            <header class="bg-white border-b border-gray-200 sticky top-0 z-10 flex-shrink-0">
                <div class="flex items-center justify-between px-6 py-3 gap-4">
                    {{-- Page title --}}
                    <h1 class="text-lg font-bold text-gray-800 truncate">@yield('title', 'Dashboard')</h1>

                    {{-- Right: breadcrumb hint + user chip --}}
                    <div class="flex items-center gap-3 flex-shrink-0">
                        {{-- Date badge --}}
                        <span class="hidden sm:inline-flex items-center gap-1.5 text-xs text-gray-400 bg-gray-100 px-3 py-1.5 rounded-xl">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ now()->format('M j, Y') }}
                        </span>
                        {{-- User avatar chip --}}
                        <div class="flex items-center gap-2 bg-indigo-50 border border-indigo-100 rounded-xl px-3 py-1.5">
                            <div class="w-6 h-6 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center flex-shrink-0">
                                <span class="text-white font-bold text-xs">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            </div>
                            <span class="text-sm font-semibold text-indigo-700 hidden sm:block">{{ Auth::user()->name }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-6 overflow-auto">
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
