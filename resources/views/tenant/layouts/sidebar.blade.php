<aside class="w-72 flex-shrink-0 flex flex-col sticky top-0 h-screen"
    style="background: linear-gradient(180deg, #0f172a 0%, #1e293b 60%, #0f172a 100%);">

    {{-- Logo & Branding (sticky header) --}}
    <div class="flex-shrink-0 px-6 py-5 border-b border-white/10">
        <a href="{{ route('tenant.dashboard') }}" class="flex items-center gap-3 group">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg"
                style="background: linear-gradient(135deg, #10b981, #059669);">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </div>
            <div>
                <h2 class="text-white font-bold text-base leading-tight tracking-wide">RentManager</h2>
                <p class="text-emerald-400 text-xs font-medium">Tenant Portal</p>
            </div>
        </a>
    </div>

    {{-- Tenant Avatar / Info (sticky sub-header) --}}
    <div class="flex-shrink-0 px-6 py-4 border-b border-white/10">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm shadow"
                style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div class="overflow-hidden">
                <p class="text-white text-sm font-semibold truncate">{{ Auth::user()->name }}</p>
                <p class="text-slate-400 text-xs truncate">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>

    {{-- Navigation (scrollable middle) --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5 text-sm"
        style="scrollbar-width: thin; scrollbar-color: rgba(255,255,255,0.12) transparent;">

        {{-- Helper macro for nav links --}}
        @php
            function tenantNavLink($route, $label, $icon, $activeColor = 'emerald') {
                $isActive = request()->routeIs($route);
                $colors = [
                    'emerald' => ['bg' => 'bg-emerald-500/20', 'text' => 'text-emerald-400', 'icon_bg' => 'bg-emerald-500'],
                    'indigo'  => ['bg' => 'bg-indigo-500/20',  'text' => 'text-indigo-400',  'icon_bg' => 'bg-indigo-500'],
                    'sky'     => ['bg' => 'bg-sky-500/20',     'text' => 'text-sky-400',     'icon_bg' => 'bg-sky-500'],
                    'violet'  => ['bg' => 'bg-violet-500/20',  'text' => 'text-violet-400',  'icon_bg' => 'bg-violet-500'],
                    'amber'   => ['bg' => 'bg-amber-500/20',   'text' => 'text-amber-400',   'icon_bg' => 'bg-amber-500'],
                    'rose'    => ['bg' => 'bg-rose-500/20',    'text' => 'text-rose-400',    'icon_bg' => 'bg-rose-500'],
                    'teal'    => ['bg' => 'bg-teal-500/20',    'text' => 'text-teal-400',    'icon_bg' => 'bg-teal-500'],
                    'orange'  => ['bg' => 'bg-orange-500/20',  'text' => 'text-orange-400',  'icon_bg' => 'bg-orange-500'],
                    'pink'    => ['bg' => 'bg-pink-500/20',    'text' => 'text-pink-400',    'icon_bg' => 'bg-pink-500'],
                ];
                $c = $colors[$activeColor] ?? $colors['emerald'];
                return $isActive ? $c : null;
            }
        @endphp

        {{-- Dashboard --}}
        @php $active = request()->routeIs('tenant.dashboard'); @endphp
        <a href="{{ route('tenant.dashboard') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-emerald-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 transition-all
                {{ $active ? 'bg-emerald-500 shadow-lg shadow-emerald-500/30' : 'bg-white/5 group-hover:bg-emerald-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-emerald-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">
                Dashboard
            </span>
        </a>

        {{-- Section: My Account --}}
        <div class="pt-5 pb-1.5 px-3">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">My Account</p>
        </div>

        @php $active = request()->routeIs('tenant.profile.*'); @endphp
        <a href="{{ route('tenant.profile.show') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-indigo-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-indigo-500 shadow-lg shadow-indigo-500/30' : 'bg-white/5 group-hover:bg-indigo-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-indigo-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-indigo-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">My Profile</span>
        </a>

        {{-- Section: Property & Lease --}}
        <div class="pt-5 pb-1.5 px-3">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Property & Lease</p>
        </div>

        @php $active = request()->routeIs('tenant.property.*'); @endphp
        <a href="{{ route('tenant.property.show') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-sky-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-sky-500 shadow-lg shadow-sky-500/30' : 'bg-white/5 group-hover:bg-sky-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-sky-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-sky-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">My Property</span>
        </a>

        @php $active = request()->routeIs('tenant.leases.*') && !request()->routeIs('tenant.leases.renew'); @endphp
        <a href="{{ route('tenant.leases.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-sky-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-sky-500 shadow-lg shadow-sky-500/30' : 'bg-white/5 group-hover:bg-sky-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-sky-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-sky-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">My Lease</span>
        </a>

        @php $active = request()->routeIs('tenant.leases.renew'); @endphp
        <a href="{{ route('tenant.leases.renew') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-sky-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-sky-500 shadow-lg shadow-sky-500/30' : 'bg-white/5 group-hover:bg-sky-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-sky-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-sky-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">Lease Renewal</span>
        </a>

        {{-- Section: Rent & Payments --}}
        <div class="pt-5 pb-1.5 px-3">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Rent & Payments</p>
        </div>

        @php $active = request()->routeIs('tenant.payments.make'); @endphp
        <a href="{{ route('tenant.payments.make') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-emerald-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-emerald-500 shadow-lg shadow-emerald-500/30' : 'bg-white/5 group-hover:bg-emerald-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-emerald-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">Make Payment</span>
        </a>

        @php $active = request()->routeIs('tenant.payments.history'); @endphp
        <a href="{{ route('tenant.payments.history') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-emerald-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-emerald-500 shadow-lg shadow-emerald-500/30' : 'bg-white/5 group-hover:bg-emerald-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-emerald-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">Payment History</span>
        </a>

        @php $active = request()->routeIs('tenant.payments.outstanding'); @endphp
        <a href="{{ route('tenant.payments.outstanding') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-rose-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-rose-500 shadow-lg shadow-rose-500/30' : 'bg-white/5 group-hover:bg-rose-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-rose-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-rose-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">Outstanding Balances</span>
        </a>

        {{-- Section: Maintenance --}}
        <div class="pt-5 pb-1.5 px-3">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Maintenance</p>
        </div>

        @php $active = request()->routeIs('tenant.maintenance.create'); @endphp
        <a href="{{ route('tenant.maintenance.create') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-orange-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-orange-500 shadow-lg shadow-orange-500/30' : 'bg-white/5 group-hover:bg-orange-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-orange-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-orange-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">Submit Request</span>
        </a>

        @php $active = request()->routeIs('tenant.maintenance.index'); @endphp
        <a href="{{ route('tenant.maintenance.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-orange-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-orange-500 shadow-lg shadow-orange-500/30' : 'bg-white/5 group-hover:bg-orange-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-orange-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-orange-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">My Requests</span>
        </a>

        {{-- Section: Documents --}}
        <div class="pt-5 pb-1.5 px-3">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Documents</p>
        </div>

        @php $active = request()->routeIs('tenant.documents.*'); @endphp
        <a href="{{ route('tenant.documents.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-teal-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-teal-500 shadow-lg shadow-teal-500/30' : 'bg-white/5 group-hover:bg-teal-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-teal-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-teal-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">Documents Center</span>
        </a>

        {{-- Section: Communication --}}
        <div class="pt-5 pb-1.5 px-3">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Communication</p>
        </div>

        @php $active = request()->routeIs('tenant.messages.*'); @endphp
        <a href="{{ route('tenant.messages.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-violet-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-violet-500 shadow-lg shadow-violet-500/30' : 'bg-white/5 group-hover:bg-violet-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-violet-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-violet-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">Messages</span>
        </a>

        @php $active = request()->routeIs('tenant.tickets.*'); @endphp
        <a href="{{ route('tenant.tickets.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-violet-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-violet-500 shadow-lg shadow-violet-500/30' : 'bg-white/5 group-hover:bg-violet-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-violet-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-violet-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">Support Tickets</span>
        </a>

        {{-- Section: Utilities --}}
        <div class="pt-5 pb-1.5 px-3">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Utilities</p>
        </div>

        @php $active = request()->routeIs('tenant.utilities.*'); @endphp
        <a href="{{ route('tenant.utilities.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-amber-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-amber-500 shadow-lg shadow-amber-500/30' : 'bg-white/5 group-hover:bg-amber-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-amber-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-amber-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">Utility Bills</span>
        </a>

        {{-- Section: Visitors --}}
        <div class="pt-5 pb-1.5 px-3">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Visitors</p>
        </div>

        @php $active = request()->routeIs('tenant.visitors.*'); @endphp
        <a href="{{ route('tenant.visitors.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-pink-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-pink-500 shadow-lg shadow-pink-500/30' : 'bg-white/5 group-hover:bg-pink-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-pink-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-pink-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">Visitor Management</span>
        </a>

        {{-- Section: Feedback & Move Out --}}
        <div class="pt-5 pb-1.5 px-3">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Feedback & Move Out</p>
        </div>

        @php $active = request()->routeIs('tenant.complaints.*'); @endphp
        <a href="{{ route('tenant.complaints.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-rose-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-rose-500 shadow-lg shadow-rose-500/30' : 'bg-white/5 group-hover:bg-rose-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-rose-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-rose-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">Complaints & Suggestions</span>
        </a>

        @php $active = request()->routeIs('tenant.moveout.*'); @endphp
        <a href="{{ route('tenant.moveout.create') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-rose-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-rose-500 shadow-lg shadow-rose-500/30' : 'bg-white/5 group-hover:bg-rose-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-rose-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-rose-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">Move-Out Request</span>
        </a>

        {{-- Section: Notifications --}}
        <div class="pt-5 pb-1.5 px-3">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Notifications</p>
        </div>

        @php $active = request()->routeIs('tenant.notifications.*'); @endphp
        <a href="{{ route('tenant.notifications.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 group
                {{ $active ? 'bg-sky-500/20' : 'hover:bg-white/5' }}">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $active ? 'bg-sky-500 shadow-lg shadow-sky-500/30' : 'bg-white/5 group-hover:bg-sky-500/30' }}">
                <svg class="w-4 h-4 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-sky-400' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </span>
            <span class="{{ $active ? 'text-sky-300 font-semibold' : 'text-slate-300 group-hover:text-white' }}">Notifications</span>
        </a>

    </nav>

    {{-- Logout Footer (sticky footer) --}}
    <div class="flex-shrink-0 px-4 py-4 border-t border-white/10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 hover:bg-rose-500/15 hover:text-rose-400 transition-all duration-150 group">
                <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 bg-white/5 group-hover:bg-rose-500/20 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </span>
                <span class="text-sm font-medium">Sign Out</span>
            </button>
        </form>
    </div>

</aside>
