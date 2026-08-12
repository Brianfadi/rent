<x-admin-layout>
    <x-slot name="title">Security Settings</x-slot>

    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-red-700 via-rose-700 to-pink-800 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="absolute bottom-0 right-1/4 w-20 h-20 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.settings.index') }}"
                   class="inline-flex items-center gap-1.5 text-white/50 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Settings
                </a>
                <h1 class="text-2xl font-extrabold text-white">Security Settings</h1>
                <p class="text-rose-200 text-sm mt-1">Two-factor authentication, password policy and login limits</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3.5 rounded-2xl mb-6 shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="max-w-2xl">
        <form action="{{ route('admin.settings.update-security') }}" method="POST">
            @csrf
            <div class="space-y-5">

                {{-- Two-Factor Auth --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-red-50 to-rose-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-red-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-800">Two-Factor Authentication</p>
                            <p class="text-xs text-gray-400">Require a second verification step on login</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <label class="flex items-center justify-between cursor-pointer group">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Enable 2FA for all staff</p>
                                <p class="text-xs text-gray-400 mt-0.5">Users will be prompted for a code on each login</p>
                            </div>
                            <div class="relative flex-shrink-0 ml-4">
                                <input type="checkbox" name="two_factor_enabled" id="two_factor_enabled" value="1"
                                       {{ old('two_factor_enabled') ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-12 h-6 bg-gray-200 peer-checked:bg-red-500 rounded-full transition-colors"></div>
                                <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow peer-checked:translate-x-6 transition-transform"></div>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Password Policy --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-orange-50 to-amber-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-orange-500 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-800">Password Policy</p>
                            <p class="text-xs text-gray-400">Minimum length and expiry rules</p>
                        </div>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="password_min_length" class="block text-sm font-semibold text-gray-700 mb-2">
                                Minimum Length <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" name="password_min_length" id="password_min_length"
                                       value="{{ old('password_min_length', 8) }}" min="6" max="128"
                                       class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-orange-500 focus:ring-4 focus:ring-orange-100 transition-all">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 font-medium">chars</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-1.5">Between 6 and 128 characters</p>
                            @error('password_min_length')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="password_expiry_days" class="block text-sm font-semibold text-gray-700 mb-2">
                                Password Expiry <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" name="password_expiry_days" id="password_expiry_days"
                                       value="{{ old('password_expiry_days', 90) }}" min="0" max="365"
                                       class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-orange-500 focus:ring-4 focus:ring-orange-100 transition-all">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 font-medium">days</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-1.5">Set to <span class="font-mono font-bold">0</span> to never expire</p>
                            @error('password_expiry_days')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Login Limits --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-rose-50 to-pink-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-rose-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-800">Login Rate Limiting</p>
                            <p class="text-xs text-gray-400">Lock accounts after too many failed attempts</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="max-w-xs">
                            <label for="max_login_attempts" class="block text-sm font-semibold text-gray-700 mb-2">
                                Max Failed Login Attempts <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" name="max_login_attempts" id="max_login_attempts"
                                       value="{{ old('max_login_attempts', 5) }}" min="1" max="10"
                                       class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-rose-500 focus:ring-4 focus:ring-rose-100 transition-all">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 font-medium">attempts</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-1.5">Account will be temporarily locked after this many failures (1–10)</p>
                            @error('max_login_attempts')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Security summary chips --}}
                        <div class="flex flex-wrap gap-2 mt-6 pt-5 border-t border-gray-100">
                            <div class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-xl px-3 py-2">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-xs font-semibold text-gray-600">CSRF Protection</span>
                            </div>
                            <div class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-xl px-3 py-2">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-xs font-semibold text-gray-600">HTTPS Enforced</span>
                            </div>
                            <div class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-xl px-3 py-2">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-xs font-semibold text-gray-600">Password Hashing</span>
                            </div>
                            <div class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-xl px-3 py-2">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-xs font-semibold text-gray-600">Role-Based Access</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-5 flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
                <a href="{{ route('admin.settings.index') }}"
                   class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    Cancel
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-700 hover:to-rose-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Save Settings
                </button>
            </div>
        </form>
    </div>

</x-admin-layout>
