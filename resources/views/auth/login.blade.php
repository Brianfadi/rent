<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Rent Management') }} - Login</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .login-bg {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 50%, #1e293b 100%);
        }
        .login-glow {
            box-shadow: 0 0 40px rgba(99, 102, 241, 0.15);
        }
        .brand-dot {
            width: 10px;
            height: 10px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen flex">
        <!-- Left Side - Branding -->
        <div class="login-bg hidden lg:flex lg:w-1/2 relative overflow-hidden items-center justify-center">
            <div class="absolute inset-0 opacity-5">
                <div style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2px, rgba(255,255,255,0.03) 2px, rgba(255,255,255,0.03) 4px);"></div>
            </div>
            <div class="relative z-10 text-center px-12 max-w-lg">
                <div class="mb-8">
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <div class="brand-dot"></div>
                        <span class="text-3xl font-bold text-white">RentManager</span>
                    </div>
                    <p class="text-gray-400 text-lg">Complete Property Management Solution</p>
                </div>

                <div class="space-y-6 text-left">
                    <div class="flex items-start gap-4 p-4 rounded-lg bg-white/5 backdrop-blur-sm">
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-indigo-500/20 flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold">Property & Unit Management</h3>
                            <p class="text-gray-400 text-sm">Manage properties, units, and occupancy effortlessly</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-lg bg-white/5 backdrop-blur-sm">
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-emerald-500/20 flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold">Automated Rent & Billing</h3>
                            <p class="text-gray-400 text-sm">Auto-generate invoices and track payments</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-lg bg-white/5 backdrop-blur-sm">
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-amber-500/20 flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold">Reports & Analytics</h3>
                            <p class="text-gray-400 text-sm">Comprehensive financial and occupancy reports</p>
                        </div>
                    </div>
                </div>

                <p class="mt-8 text-sm text-gray-500">© {{ date('Y') }} RentManager. All rights reserved.</p>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12 bg-gray-50">
            <div class="w-full max-w-md">
                <div class="text-center lg:text-left mb-8">
                    <div class="flex items-center justify-center lg:justify-start gap-2 mb-2">
                        <div class="brand-dot"></div>
                        <span class="text-2xl font-bold text-gray-900 lg:hidden">RentManager</span>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Welcome Back</h2>
                    <p class="text-gray-500 mt-1">Sign in to your account to continue</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 login-glow">
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                                class="block w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors text-sm @error('email') border-red-500 @enderror"
                                placeholder="you@example.com">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-5">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                class="block w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors text-sm @error('password') border-red-500 @enderror"
                                placeholder="Enter your password">
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between mt-5">
                            <label for="remember_me" class="flex items-center">
                                <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-600">Remember me</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-500 font-medium">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="w-full mt-6 py-3 px-4 rounded-lg text-white font-semibold text-sm transition-all duration-200"
                            style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                            Sign In
                        </button>
                    </form>
                </div>

                <p class="text-center text-xs text-gray-400 mt-6 lg:hidden">© {{ date('Y') }} RentManager. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
