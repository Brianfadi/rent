<x-admin-layout>
    <x-slot name="title">General Settings</x-slot>

    {{-- Header --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-700 via-gray-800 to-slate-900 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="absolute bottom-0 right-1/4 w-20 h-20 rounded-full bg-white/5"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <a href="{{ route('admin.settings.index') }}"
                   class="inline-flex items-center gap-1.5 text-white/50 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Settings
                </a>
                <h1 class="text-2xl font-extrabold text-white">General Settings</h1>
                <p class="text-gray-400 text-sm mt-1">System name, currency, timezone and locale</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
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
        <form action="{{ route('admin.settings.update-general') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-5">

                {{-- Application --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-slate-50 to-gray-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-slate-700 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                        </div>
                        <div><p class="text-sm font-bold text-gray-800">Application</p><p class="text-xs text-gray-400">Name and branding</p></div>
                    </div>
                    <div class="p-6 space-y-5">
                        <div>
                            <label for="system_name" class="block text-sm font-semibold text-gray-700 mb-2">System Name <span class="text-red-500">*</span></label>
                            <input type="text" name="system_name" id="system_name" value="{{ old('system_name', config('app.name')) }}"
                                   class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-slate-500 focus:ring-4 focus:ring-slate-100 transition-all">
                            @error('system_name')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="logo" class="block text-sm font-semibold text-gray-700 mb-2">Logo <span class="text-gray-400 font-normal">(PNG, JPG — max 2 MB)</span></label>
                            <label for="logo"
                                   class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-gray-300 rounded-2xl cursor-pointer bg-gray-50 hover:bg-slate-50 hover:border-slate-400 transition-all group">
                                <svg class="w-7 h-7 text-gray-400 group-hover:text-slate-500 mb-1.5 transition-colors" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                <p class="text-sm text-gray-500 group-hover:text-slate-600 font-medium">Click to upload logo</p>
                                <input type="file" name="logo" id="logo" accept="image/png,image/jpg,image/jpeg" class="hidden">
                            </label>
                            @error('logo')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Locale --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div><p class="text-sm font-bold text-gray-800">Locale & Currency</p><p class="text-xs text-gray-400">Regional settings</p></div>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="currency" class="block text-sm font-semibold text-gray-700 mb-2">Currency</label>
                            <select name="currency" id="currency" class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-white">
                                <option value="KES" {{ old('currency','KES') === 'KES' ? 'selected' : '' }}>KES — Kenyan Shilling (KSH)</option>
                                <option value="USD" {{ old('currency','KES') === 'USD' ? 'selected' : '' }}>USD — US Dollar</option>
                                <option value="EUR" {{ old('currency','KES') === 'EUR' ? 'selected' : '' }}>EUR — Euro</option>
                                <option value="GBP" {{ old('currency','KES') === 'GBP' ? 'selected' : '' }}>GBP — British Pound</option>
                            </select>
                            @error('currency')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="language" class="block text-sm font-semibold text-gray-700 mb-2">Language</label>
                            <select name="language" id="language" class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-white">
                                <option value="en" {{ old('language','en') === 'en' ? 'selected' : '' }}>🇬🇧 English</option>
                                <option value="sw" {{ old('language','en') === 'sw' ? 'selected' : '' }}>🇰🇪 Swahili</option>
                            </select>
                            @error('language')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="timezone" class="block text-sm font-semibold text-gray-700 mb-2">Timezone</label>
                            <select name="timezone" id="timezone" class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-white">
                                <option value="Africa/Nairobi" {{ old('timezone','Africa/Nairobi') === 'Africa/Nairobi' ? 'selected' : '' }}>Africa/Nairobi (UTC+3)</option>
                                <option value="UTC" {{ old('timezone','Africa/Nairobi') === 'UTC' ? 'selected' : '' }}>UTC</option>
                                <option value="America/New_York">America/New_York (UTC-5)</option>
                                <option value="Europe/London">Europe/London (UTC+0/+1)</option>
                            </select>
                            @error('timezone')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
                <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-slate-700 to-gray-800 hover:from-slate-800 hover:to-gray-900 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Save Settings
                </button>
            </div>
        </form>
    </div>

</x-admin-layout>
