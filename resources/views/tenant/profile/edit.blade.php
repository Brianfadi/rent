<x-tenant-layout>
    <x-slot name="title">Edit Profile</x-slot>

    <div class="max-w-6xl mx-auto">

        {{-- Page heading --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('tenant.profile.show') }}"
                        class="flex items-center gap-1.5 text-sm text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to Profile
                    </a>
                </div>
                <h2 class="text-2xl font-bold text-slate-800">Edit Profile</h2>
                <p class="text-sm text-slate-500 mt-0.5">Update your personal details and contact information</p>
            </div>
        </div>

        <form method="POST" action="{{ route('tenant.profile.update') }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                {{-- ── LEFT: Avatar preview card ── --}}
                <div class="lg:col-span-1 space-y-4">

                    {{-- Identity card --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="h-20 w-full"
                            style="background: linear-gradient(135deg, #059669 0%, #0f766e 50%, #1d4ed8 100%);">
                            <div class="h-full w-full opacity-20"
                                style="background-image: radial-gradient(circle at 20% 80%, white 1px, transparent 1px), radial-gradient(circle at 80% 20%, white 1px, transparent 1px); background-size: 30px 30px;"></div>
                        </div>
                        <div class="flex flex-col items-center -mt-10 pb-6 px-5">
                            {{-- Avatar --}}
                            <div class="relative group">
                                <div class="w-20 h-20 rounded-2xl border-4 border-white shadow-lg overflow-hidden bg-white">
                                    @if($tenant->user && $tenant->user->avatar)
                                        <img src="{{ asset('storage/' . $tenant->user->avatar) }}"
                                            alt="Avatar" class="w-full h-full object-cover" id="avatarPreview">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-white text-2xl font-bold"
                                            style="background: linear-gradient(135deg, #6366f1, #8b5cf6);"
                                            id="avatarInitials">
                                            {{ strtoupper(substr($tenant->first_name, 0, 1)) }}{{ strtoupper(substr($tenant->last_name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('tenant.profile.update-photo') }}"
                                    enctype="multipart/form-data" id="photoForm">
                                    @csrf
                                    <label for="photoInput"
                                        class="absolute inset-0 flex items-center justify-center bg-black/50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </label>
                                    <input id="photoInput" type="file" name="photo" accept="image/*"
                                        class="hidden" onchange="document.getElementById('photoForm').submit()">
                                </form>
                            </div>

                            <h3 class="mt-3 text-base font-bold text-slate-800" id="previewName">
                                {{ $tenant->first_name }} {{ $tenant->last_name }}
                            </h3>
                            <p class="text-xs text-slate-400">{{ $tenant->email }}</p>
                            <span class="mt-2 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Active Tenant
                            </span>
                        </div>
                    </div>

                    {{-- Tips card --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-3">Tips</p>
                        <ul class="space-y-3 text-xs text-slate-500">
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Keep your phone number up to date so we can reach you.
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                An emergency contact helps us act fast in urgent situations.
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-slate-300 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Email address can only be changed by an administrator.
                            </li>
                        </ul>
                    </div>

                </div>
                {{-- ── END LEFT ── --}}

                {{-- ── RIGHT: Form sections ── --}}
                <div class="lg:col-span-2 space-y-5">

                    {{-- Personal Details section --}}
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
                                <h3 class="font-semibold text-slate-800">Personal Details</h3>
                                <p class="text-xs text-slate-400">Your name and contact information</p>
                            </div>
                        </div>
                        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">

                            {{-- First Name --}}
                            <div>
                                <label for="first_name"
                                    class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                                    First Name <span class="text-rose-400">*</span>
                                </label>
                                <input type="text" id="first_name" name="first_name"
                                    value="{{ old('first_name', $tenant->first_name) }}" required
                                    oninput="updatePreview()"
                                    class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-800 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition
                                        @error('first_name') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">
                                @error('first_name')
                                    <p class="mt-1.5 text-xs text-rose-500 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Last Name --}}
                            <div>
                                <label for="last_name"
                                    class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                                    Last Name <span class="text-rose-400">*</span>
                                </label>
                                <input type="text" id="last_name" name="last_name"
                                    value="{{ old('last_name', $tenant->last_name) }}" required
                                    oninput="updatePreview()"
                                    class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-800 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition
                                        @error('last_name') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">
                                @error('last_name')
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
                                    <input type="text" id="phone" name="phone"
                                        value="{{ old('phone', $tenant->phone) }}" required
                                        class="w-full rounded-xl border pl-10 pr-4 py-2.5 text-sm text-slate-800 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent transition
                                            @error('phone') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">
                                </div>
                                @error('phone')
                                    <p class="mt-1.5 text-xs text-rose-500 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Email (read-only) --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                                    Email Address
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-300">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </span>
                                    <input type="email" value="{{ $tenant->email }}" disabled
                                        class="w-full rounded-xl border border-slate-100 bg-slate-100 pl-10 pr-4 py-2.5 text-sm text-slate-400 cursor-not-allowed">
                                </div>
                                <p class="mt-1.5 text-xs text-slate-400 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    Managed by administrator
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- Emergency Contact section --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                            <span class="w-9 h-9 rounded-xl flex items-center justify-center"
                                style="background: linear-gradient(135deg, #fee2e2, #fef3c7);">
                                <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </span>
                            <div>
                                <h3 class="font-semibold text-slate-800">Emergency Contact</h3>
                                <p class="text-xs text-slate-400">Person to contact in case of an emergency</p>
                            </div>
                        </div>
                        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">

                            {{-- Emergency Name --}}
                            <div>
                                <label for="emergency_contact_name"
                                    class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                                    Contact Name
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </span>
                                    <input type="text" id="emergency_contact_name" name="emergency_contact_name"
                                        value="{{ old('emergency_contact_name', $tenant->emergency_contact_name) }}"
                                        placeholder="e.g. Jane Doe"
                                        class="w-full rounded-xl border border-slate-200 pl-10 pr-4 py-2.5 text-sm text-slate-800 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-rose-300 focus:border-transparent transition
                                            @error('emergency_contact_name') border-rose-400 bg-rose-50 @enderror">
                                </div>
                                @error('emergency_contact_name')
                                    <p class="mt-1.5 text-xs text-rose-500 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Emergency Phone --}}
                            <div>
                                <label for="emergency_contact_phone"
                                    class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                                    Contact Phone
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </span>
                                    <input type="text" id="emergency_contact_phone" name="emergency_contact_phone"
                                        value="{{ old('emergency_contact_phone', $tenant->emergency_contact_phone) }}"
                                        placeholder="e.g. +254 712 345 678"
                                        class="w-full rounded-xl border border-slate-200 pl-10 pr-4 py-2.5 text-sm text-slate-800 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-rose-300 focus:border-transparent transition
                                            @error('emergency_contact_phone') border-rose-400 bg-rose-50 @enderror">
                                </div>
                                @error('emergency_contact_phone')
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
                            <a href="{{ route('tenant.profile.show') }}"
                                class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                                Cancel
                            </a>
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold text-white transition-all shadow-sm hover:shadow-md"
                                style="background: linear-gradient(135deg, #059669, #0f766e);">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Save Changes
                            </button>
                        </div>
                    </div>

                </div>
                {{-- ── END RIGHT ── --}}

            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function updatePreview() {
            const first = document.getElementById('first_name').value || '';
            const last  = document.getElementById('last_name').value  || '';
            const name  = (first + ' ' + last).trim() || 'Your Name';
            const el = document.getElementById('previewName');
            if (el) el.textContent = name;

            // Update initials if no avatar image
            const initials = document.getElementById('avatarInitials');
            if (initials) {
                initials.textContent = (first.charAt(0) + last.charAt(0)).toUpperCase();
            }
        }
    </script>
    @endpush

</x-tenant-layout>
