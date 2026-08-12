<x-tenant-layout>
    <x-slot name="title">My Profile</x-slot>

    <div class="max-w-6xl mx-auto">

        {{-- Page heading --}}
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-800">My Profile</h2>
            <p class="text-sm text-slate-500 mt-0.5">Manage your personal information and account security</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            {{-- ── LEFT COLUMN: Avatar card ── --}}
            <div class="lg:col-span-1 space-y-4">

                {{-- Avatar / Identity card --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    {{-- Cover banner --}}
                    <div class="h-24 w-full relative"
                        style="background: linear-gradient(135deg, #059669 0%, #0f766e 50%, #1d4ed8 100%);">
                        <div class="absolute inset-0 opacity-20"
                            style="background-image: radial-gradient(circle at 20% 80%, white 1px, transparent 1px), radial-gradient(circle at 80% 20%, white 1px, transparent 1px); background-size: 30px 30px;"></div>
                    </div>

                    {{-- Avatar --}}
                    <div class="flex flex-col items-center -mt-12 pb-6 px-6">
                        <div class="relative group">
                            <div class="w-24 h-24 rounded-2xl border-4 border-white shadow-lg overflow-hidden bg-white">
                                @if($tenant->user && $tenant->user->avatar)
                                    <img src="{{ asset('storage/' . $tenant->user->avatar) }}"
                                        alt="Avatar" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-white text-3xl font-bold"
                                        style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                                        {{ strtoupper(substr($tenant->first_name, 0, 1)) }}{{ strtoupper(substr($tenant->last_name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            {{-- Photo upload overlay --}}
                            <form method="POST" action="{{ route('tenant.profile.update-photo') }}"
                                enctype="multipart/form-data" id="photoForm">
                                @csrf
                                <label for="photoInput"
                                    class="absolute inset-0 flex items-center justify-center bg-black/50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </label>
                                <input id="photoInput" type="file" name="photo" accept="image/*"
                                    class="hidden" onchange="document.getElementById('photoForm').submit()">
                            </form>
                        </div>

                        <h3 class="mt-4 text-lg font-bold text-slate-800">
                            {{ $tenant->first_name }} {{ $tenant->last_name }}
                        </h3>
                        <p class="text-sm text-slate-500">{{ $tenant->email }}</p>

                        <span class="mt-2 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span>
                            Active Tenant
                        </span>

                        {{-- Action buttons --}}
                        <div class="mt-5 w-full space-y-2">
                            <a href="{{ route('tenant.profile.edit') }}"
                                class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl text-sm font-semibold text-white transition-all"
                                style="background: linear-gradient(135deg, #059669, #0f766e);">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Edit Profile
                            </a>
                            <button onclick="toggleSection('passwordSection')"
                                class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                Change Password
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Quick stats --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
                    <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-3">Quick Info</p>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs text-slate-400">Email</p>
                                <p class="text-sm font-medium text-slate-700 truncate">{{ $tenant->email }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs text-slate-400">Phone</p>
                                <p class="text-sm font-medium text-slate-700">{{ $tenant->phone ?? '—' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs text-slate-400">Account Role</p>
                                <p class="text-sm font-medium text-slate-700">Tenant</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            {{-- ── END LEFT COLUMN ── --}}

            {{-- ── RIGHT COLUMN: Info sections ── --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- Personal Information --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl flex items-center justify-center"
                                style="background: linear-gradient(135deg, #dbeafe, #ede9fe);">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </span>
                            <h3 class="font-semibold text-slate-800">Personal Information</h3>
                        </div>
                        <a href="{{ route('tenant.profile.edit') }}"
                            class="text-xs font-medium text-emerald-600 hover:text-emerald-700 flex items-center gap-1 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                            Edit
                        </a>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @php
                            $fields = [
                                ['label' => 'First Name',  'value' => $tenant->first_name,  'color' => 'bg-indigo-50 text-indigo-600'],
                                ['label' => 'Last Name',   'value' => $tenant->last_name,   'color' => 'bg-violet-50 text-violet-600'],
                                ['label' => 'Email Address','value' => $tenant->email,      'color' => 'bg-sky-50 text-sky-600'],
                                ['label' => 'Phone Number', 'value' => $tenant->phone ?? '—', 'color' => 'bg-emerald-50 text-emerald-600'],
                            ];
                        @endphp
                        @foreach($fields as $field)
                            <div class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full mt-2 flex-shrink-0 {{ $field['color'] }} opacity-80"></span>
                                <div>
                                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">{{ $field['label'] }}</p>
                                    <p class="mt-0.5 text-sm font-semibold text-slate-800">{{ $field['value'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Emergency Contact --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center"
                            style="background: linear-gradient(135deg, #fee2e2, #fef3c7);">
                            <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </span>
                        <h3 class="font-semibold text-slate-800">Emergency Contact</h3>
                    </div>
                    <div class="p-6">
                        @if($tenant->emergency_contact_name || $tenant->emergency_contact_phone)
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div class="flex items-start gap-3">
                                    <span class="w-2 h-2 rounded-full mt-2 flex-shrink-0 bg-rose-400"></span>
                                    <div>
                                        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Contact Name</p>
                                        <p class="mt-0.5 text-sm font-semibold text-slate-800">{{ $tenant->emergency_contact_name ?? '—' }}</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="w-2 h-2 rounded-full mt-2 flex-shrink-0 bg-orange-400"></span>
                                    <div>
                                        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Contact Phone</p>
                                        <p class="mt-0.5 text-sm font-semibold text-slate-800">{{ $tenant->emergency_contact_phone ?? '—' }}</p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center gap-4 py-4 px-5 rounded-xl bg-amber-50 border border-amber-100">
                                <svg class="w-8 h-8 text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                                <div>
                                    <p class="text-sm font-semibold text-amber-800">No emergency contact added</p>
                                    <p class="text-xs text-amber-600 mt-0.5">
                                        <a href="{{ route('tenant.profile.edit') }}" class="underline hover:no-underline">Edit your profile</a> to add one.
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Account Information --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center"
                            style="background: linear-gradient(135deg, #d1fae5, #a7f3d0);">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </span>
                        <h3 class="font-semibold text-slate-800">Account Information</h3>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="flex items-start gap-3">
                            <span class="w-2 h-2 rounded-full mt-2 flex-shrink-0 bg-emerald-400"></span>
                            <div>
                                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Linked Email</p>
                                <p class="mt-0.5 text-sm font-semibold text-slate-800">{{ $tenant->user->email ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-2 h-2 rounded-full mt-2 flex-shrink-0 bg-teal-400"></span>
                            <div>
                                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Account Role</p>
                                <div class="mt-1">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span>
                                        Tenant
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-2 h-2 rounded-full mt-2 flex-shrink-0 bg-sky-400"></span>
                            <div>
                                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Member Since</p>
                                <p class="mt-0.5 text-sm font-semibold text-slate-800">
                                    {{ $tenant->created_at ? $tenant->created_at->format('d M Y') : '—' }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-2 h-2 rounded-full mt-2 flex-shrink-0 bg-violet-400"></span>
                            <div>
                                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Last Updated</p>
                                <p class="mt-0.5 text-sm font-semibold text-slate-800">
                                    {{ $tenant->updated_at ? $tenant->updated_at->diffForHumans() : '—' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Change Password (collapsible) --}}
                <div id="passwordSection" class="hidden bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center"
                            style="background: linear-gradient(135deg, #ede9fe, #fce7f3);">
                            <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <h3 class="font-semibold text-slate-800">Change Password</h3>
                    </div>
                    <div class="p-6">
                        <form method="POST" action="{{ route('tenant.profile.update-password') }}">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">
                                        Current Password
                                    </label>
                                    <input type="password" name="current_password" required
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-violet-400 focus:border-transparent transition">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">
                                        New Password
                                    </label>
                                    <input type="password" name="password" required
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-violet-400 focus:border-transparent transition">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">
                                        Confirm Password
                                    </label>
                                    <input type="password" name="password_confirmation" required
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-violet-400 focus:border-transparent transition">
                                </div>
                            </div>
                            <div class="mt-5 flex items-center justify-between">
                                <p class="text-xs text-slate-400">Use at least 8 characters with a mix of letters and numbers.</p>
                                <button type="submit"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition-all"
                                    style="background: linear-gradient(135deg, #7c3aed, #6d28d9);">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
            {{-- ── END RIGHT COLUMN ── --}}

        </div>
    </div>

    @push('scripts')
    <script>
        function toggleSection(id) {
            const el = document.getElementById(id);
            if (el.classList.contains('hidden')) {
                el.classList.remove('hidden');
                el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else {
                el.classList.add('hidden');
            }
        }

        // Auto-open password form if there were validation errors
        @if($errors->has('current_password') || $errors->has('password'))
            document.addEventListener('DOMContentLoaded', () => toggleSection('passwordSection'));
        @endif
    </script>
    @endpush

</x-tenant-layout>
