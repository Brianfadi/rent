<x-tenant-layout>
    <x-slot name="title">Register Visitor</x-slot>

    <div class="max-w-6xl mx-auto">

        {{-- Page heading --}}
        <div class="mb-6">
            <a href="{{ route('tenant.visitors.index') }}"
                class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-slate-600 transition-colors mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Visitors
            </a>
            <h2 class="text-2xl font-bold text-slate-800">Register a Visitor</h2>
            <p class="text-sm text-slate-500 mt-0.5">Fill in the details below to generate a secure visitor pass code</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            {{-- ── LEFT: Info card ── --}}
            <div class="lg:col-span-1 space-y-4">

                {{-- How it works --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                            style="background: linear-gradient(135deg, #d1fae5, #a7f3d0);">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <h3 class="font-semibold text-slate-800">How It Works</h3>
                    </div>
                    <ol class="space-y-4">
                        @foreach([
                            ['color' => 'bg-indigo-500',  'title' => 'Fill in visitor details', 'desc' => 'Enter your visitor\'s name, contact, and ID information.'],
                            ['color' => 'bg-emerald-500', 'title' => 'Submit the form',          'desc' => 'A unique pass code is automatically generated.'],
                            ['color' => 'bg-pink-500',    'title' => 'Share the pass code',      'desc' => 'Give your visitor the pass code for gate entry.'],
                        ] as $i => $step)
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0 mt-0.5 {{ $step['color'] }}">
                                {{ $i + 1 }}
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-700">{{ $step['title'] }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $step['desc'] }}</p>
                            </div>
                        </li>
                        @endforeach
                    </ol>
                </div>

                {{-- Security note --}}
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-amber-800">Security Reminder</p>
                            <p class="text-xs text-amber-700 mt-1 leading-relaxed">
                                Only register people you personally expect. Passes require admin approval before the visitor can enter.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
            {{-- ── END LEFT ── --}}

            {{-- ── RIGHT: Form ── --}}
            <div class="lg:col-span-2">
                <form action="{{ route('tenant.visitors.store') }}" method="POST">
                    @csrf

                    <div class="space-y-5">

                        {{-- Visitor Identity --}}
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                            <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                                <span class="w-9 h-9 rounded-xl flex items-center justify-center"
                                    style="background: linear-gradient(135deg, #dbeafe, #ede9fe);">
                                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="font-semibold text-slate-800">Visitor Identity</h3>
                                    <p class="text-xs text-slate-400">Full name, contact and ID</p>
                                </div>
                            </div>
                            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">

                                {{-- Visitor Name --}}
                                <div class="sm:col-span-2">
                                    <label for="visitor_name"
                                        class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                                        Full Name <span class="text-rose-400">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        </span>
                                        <input type="text" name="visitor_name" id="visitor_name"
                                            value="{{ old('visitor_name') }}" placeholder="e.g. John Doe"
                                            class="w-full rounded-xl border pl-10 pr-4 py-2.5 text-sm text-slate-800 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition
                                                @error('visitor_name') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">
                                    </div>
                                    @error('visitor_name')
                                        <p class="mt-1.5 text-xs text-rose-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Phone --}}
                                <div>
                                    <label for="phone"
                                        class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                                        Phone Number <span class="text-rose-400">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                        </span>
                                        <input type="text" name="phone" id="phone"
                                            value="{{ old('phone') }}" placeholder="+254 712 345 678"
                                            class="w-full rounded-xl border pl-10 pr-4 py-2.5 text-sm text-slate-800 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition
                                                @error('phone') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">
                                    </div>
                                    @error('phone')
                                        <p class="mt-1.5 text-xs text-rose-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- ID Number --}}
                                <div>
                                    <label for="id_number"
                                        class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                                        ID / Passport No. <span class="text-rose-400">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2"/>
                                            </svg>
                                        </span>
                                        <input type="text" name="id_number" id="id_number"
                                            value="{{ old('id_number') }}" placeholder="National ID or Passport"
                                            class="w-full rounded-xl border pl-10 pr-4 py-2.5 text-sm text-slate-800 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition
                                                @error('id_number') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">
                                    </div>
                                    @error('id_number')
                                        <p class="mt-1.5 text-xs text-rose-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        {{-- Visit Schedule --}}
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                            <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                                <span class="w-9 h-9 rounded-xl flex items-center justify-center"
                                    style="background: linear-gradient(135deg, #d1fae5, #a7f3d0);">
                                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="font-semibold text-slate-800">Visit Schedule</h3>
                                    <p class="text-xs text-slate-400">Expected date and time of visit</p>
                                </div>
                            </div>
                            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">

                                {{-- Visit Date --}}
                                <div>
                                    <label for="visit_date"
                                        class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                                        Visit Date <span class="text-rose-400">*</span>
                                    </label>
                                    <input type="date" name="visit_date" id="visit_date"
                                        value="{{ old('visit_date') }}"
                                        min="{{ date('Y-m-d') }}"
                                        class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-800 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent transition
                                            @error('visit_date') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">
                                    @error('visit_date')
                                        <p class="mt-1.5 text-xs text-rose-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Visit Time --}}
                                <div>
                                    <label for="visit_time"
                                        class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                                        Visit Time <span class="text-rose-400">*</span>
                                    </label>
                                    <input type="time" name="visit_time" id="visit_time"
                                        value="{{ old('visit_time') }}"
                                        class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-800 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent transition
                                            @error('visit_time') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">
                                    @error('visit_time')
                                        <p class="mt-1.5 text-xs text-rose-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Purpose --}}
                                <div class="sm:col-span-2">
                                    <label for="purpose"
                                        class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                                        Purpose of Visit <span class="text-rose-400">*</span>
                                    </label>
                                    <textarea name="purpose" id="purpose" rows="3"
                                        placeholder="Briefly describe the reason for the visit…"
                                        class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-800 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent transition resize-none
                                            @error('purpose') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">{{ old('purpose') }}</textarea>
                                    @error('purpose')
                                        <p class="mt-1.5 text-xs text-rose-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        {{-- Action bar --}}
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 px-6 py-4 flex items-center justify-between">
                            <p class="text-xs text-slate-400">
                                <span class="text-rose-400 font-semibold">*</span> Required fields
                            </p>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('tenant.visitors.index') }}"
                                    class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                                    Cancel
                                </a>
                                <button type="submit"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold text-white shadow-sm hover:shadow-md transition-all"
                                    style="background: linear-gradient(135deg, #059669, #0f766e);">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                    </svg>
                                    Generate Pass
                                </button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
            {{-- ── END RIGHT ── --}}

        </div>
    </div>

</x-tenant-layout>
