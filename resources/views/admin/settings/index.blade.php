<x-admin-layout>
    <x-slot name="title">Settings</x-slot>

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-700 via-gray-800 to-slate-900 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-10 -right-10 w-52 h-52 rounded-full bg-white/5"></div>
        <div class="absolute top-4 right-44 w-14 h-14 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-8 -left-6 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="relative">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <span class="text-white/60 text-xs font-semibold uppercase tracking-widest">Administration</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">System Settings</h1>
            <p class="text-gray-400 text-sm mt-1">Configure your application, integrations and staff access</p>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3.5 rounded-2xl mb-6 shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Settings Nav Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        @php
            $settingsNav = [
                ['label'=>'General',  'desc'=>'System name, currency, timezone', 'route'=>'admin.settings.general',  'icon'=>'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z', 'color'=>'bg-slate-700 text-white'],
                ['label'=>'Payments', 'desc'=>'M-Pesa, Stripe, PayPal, bank',     'route'=>'admin.settings.payment',  'icon'=>'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z', 'color'=>'bg-emerald-600 text-white'],
                ['label'=>'Email',    'desc'=>'SMTP configuration',               'route'=>'admin.settings.email',    'icon'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'color'=>'bg-blue-600 text-white'],
                ['label'=>'SMS',      'desc'=>'SMS gateway & sender ID',          'route'=>'admin.settings.sms',      'icon'=>'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z', 'color'=>'bg-violet-600 text-white'],
                ['label'=>'Security', 'desc'=>'2FA, passwords, login limits',     'route'=>'admin.settings.security', 'icon'=>'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'color'=>'bg-red-600 text-white'],
            ];
        @endphp
        @foreach($settingsNav as $nav)
            <a href="{{ route($nav['route']) }}"
               class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg p-5 flex items-center gap-4 transition-all hover:-translate-y-0.5">
                <div class="w-11 h-11 rounded-2xl {{ $nav['color'] }} flex items-center justify-center flex-shrink-0 shadow-md group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $nav['icon'] }}"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-gray-800 group-hover:text-indigo-700 transition-colors">{{ $nav['label'] }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ $nav['desc'] }}</p>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-indigo-500 ml-auto flex-shrink-0 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        @endforeach
    </div>

    {{-- Staff Management --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Staff Table (3/5) --}}
        <div class="lg:col-span-3 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-slate-50 to-gray-50 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-slate-700 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Staff Accounts</h3>
                </div>
                <span class="text-xs font-bold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-full">{{ $staff->count() }} members</span>
            </div>

            @if($staff->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50/50">
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">Member</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">Role</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wide">Status</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wide">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($staff as $user)
                                @php
                                    $roleColors = [
                                        'super_admin'       => 'bg-red-100 text-red-700',
                                        'property_owner'    => 'bg-violet-100 text-violet-700',
                                        'property_manager'  => 'bg-blue-100 text-blue-700',
                                        'accountant'        => 'bg-emerald-100 text-emerald-700',
                                        'maintenance_staff' => 'bg-amber-100 text-amber-700',
                                    ];
                                    $avatarColors = [
                                        'super_admin'       => 'from-red-100 to-rose-200 text-red-700',
                                        'property_owner'    => 'from-violet-100 to-purple-200 text-violet-700',
                                        'property_manager'  => 'from-blue-100 to-indigo-200 text-blue-700',
                                        'accountant'        => 'from-emerald-100 to-teal-200 text-emerald-700',
                                        'maintenance_staff' => 'from-amber-100 to-orange-200 text-amber-700',
                                    ];
                                    $rc = $roleColors[$user->role] ?? 'bg-gray-100 text-gray-600';
                                    $ac = $avatarColors[$user->role] ?? 'from-gray-100 to-gray-200 text-gray-600';
                                @endphp
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br {{ $ac }} flex items-center justify-center flex-shrink-0 text-xs font-black">
                                                {{ strtoupper(substr($user->name,0,1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-gray-800 truncate">{{ $user->name }}</p>
                                                <p class="text-xs text-gray-400 truncate">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $rc }}">
                                            {{ ucwords(str_replace('_',' ',$user->role)) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-600' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $user->is_active ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-right">
                                        <form method="POST" action="{{ route('admin.settings.users.toggle', $user) }}" class="inline">
                                            @csrf @method('PUT')
                                            <button type="submit"
                                                    class="text-xs font-bold px-3 py-1.5 rounded-lg transition-colors
                                                        {{ $user->is_active
                                                            ? 'text-red-600 bg-red-50 hover:bg-red-100'
                                                            : 'text-emerald-600 bg-emerald-50 hover:bg-emerald-100' }}">
                                                {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-12">
                    <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <p class="text-sm font-semibold text-gray-500">No staff accounts yet</p>
                </div>
            @endif
        </div>

        {{-- Create Staff Form (2/5) --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-indigo-50 to-blue-50 border-b border-gray-100">
                <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-800">Add Staff Member</p>
                    <p class="text-xs text-gray-400">Default password: <span class="font-mono font-bold">password</span></p>
                </div>
            </div>
            <div class="p-6">
                <form method="POST" action="{{ route('admin.settings.staff.create') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Jane Doe"
                               class="w-full px-4 py-2.5 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="jane@example.com"
                               class="w-full px-4 py-2.5 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all">
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+254700000000"
                               class="w-full px-4 py-2.5 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Role <span class="text-red-500">*</span></label>
                        <select name="role" required
                                class="w-full px-4 py-2.5 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all bg-white">
                            <option value="">— Select role —</option>
                            <option value="super_admin"       {{ old('role') === 'super_admin'       ? 'selected' : '' }}>Super Admin</option>
                            <option value="property_owner"    {{ old('role') === 'property_owner'    ? 'selected' : '' }}>Property Owner</option>
                            <option value="property_manager"  {{ old('role') === 'property_manager'  ? 'selected' : '' }}>Property Manager</option>
                            <option value="accountant"        {{ old('role') === 'accountant'        ? 'selected' : '' }}>Accountant</option>
                            <option value="maintenance_staff" {{ old('role') === 'maintenance_staff' ? 'selected' : '' }}>Maintenance Staff</option>
                        </select>
                        @error('role')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all mt-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        Create Account
                    </button>
                </form>
            </div>
        </div>
    </div>

</x-admin-layout>
