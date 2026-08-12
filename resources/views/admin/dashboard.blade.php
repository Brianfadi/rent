<x-admin-layout>
    <x-slot name="title">Dashboard</x-slot>

    {{-- ── KPI Stat Cards ───────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

        {{-- Total Properties --}}
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow group">
            <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-blue-50 group-hover:bg-blue-100 transition-colors"></div>
            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Properties</p>
                    <p class="text-3xl font-black text-gray-800 mt-1">{{ $totalProperties }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-blue-600 flex items-center justify-center shadow-md flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
            <a href="{{ route('admin.properties.index') }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:text-blue-800">View all <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></a>
        </div>

        {{-- Total Units --}}
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow group">
            <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-indigo-50 group-hover:bg-indigo-100 transition-colors"></div>
            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Units</p>
                    <p class="text-3xl font-black text-gray-800 mt-1">{{ $totalUnits }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-indigo-600 flex items-center justify-center shadow-md flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </div>
            </div>
            <a href="{{ route('admin.units.index') }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-800">View all <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></a>
        </div>

        {{-- Occupied Units --}}
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow group">
            <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-emerald-50 group-hover:bg-emerald-100 transition-colors"></div>
            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Occupied Units</p>
                    <p class="text-3xl font-black text-gray-800 mt-1">{{ $occupiedUnits }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-emerald-500 flex items-center justify-center shadow-md flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="mt-3 text-xs font-semibold text-emerald-600">{{ $occupancyRate }}% occupancy rate</p>
        </div>

        {{-- Vacant Units --}}
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow group">
            <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-amber-50 group-hover:bg-amber-100 transition-colors"></div>
            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Vacant Units</p>
                    <p class="text-3xl font-black text-gray-800 mt-1">{{ $vacantUnits }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-amber-500 flex items-center justify-center shadow-md flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </div>
            </div>
            <p class="mt-3 text-xs font-semibold text-amber-600">{{ $vacancyRate }}% vacancy rate</p>
        </div>

        {{-- Total Tenants --}}
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow group">
            <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-violet-50 group-hover:bg-violet-100 transition-colors"></div>
            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Tenants</p>
                    <p class="text-3xl font-black text-gray-800 mt-1">{{ $totalTenants }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-violet-600 flex items-center justify-center shadow-md flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <a href="{{ route('admin.tenants.index') }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-violet-600 hover:text-violet-800">View all <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></a>
        </div>

        {{-- Active Leases --}}
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow group">
            <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-teal-50 group-hover:bg-teal-100 transition-colors"></div>
            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Active Leases</p>
                    <p class="text-3xl font-black text-gray-800 mt-1">{{ $activeLeases }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-teal-500 flex items-center justify-center shadow-md flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
            <a href="{{ route('admin.leases.index') }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-teal-600 hover:text-teal-800">View all <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></a>
        </div>

        {{-- Expired Leases --}}
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow group">
            <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-red-50 group-hover:bg-red-100 transition-colors"></div>
            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Expired Leases</p>
                    <p class="text-3xl font-black text-gray-800 mt-1">{{ $expiredLeases }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-red-500 flex items-center justify-center shadow-md flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="mt-3 text-xs font-semibold text-red-500">Needs attention</p>
        </div>

        {{-- Monthly Revenue --}}
        <div class="relative overflow-hidden bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl shadow-md p-5 hover:shadow-lg transition-shadow group">
            <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-white/10"></div>
            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-emerald-100 uppercase tracking-wide">Monthly Revenue</p>
                    <p class="text-2xl font-black text-white mt-1">KES {{ number_format($monthlyRevenue) }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-white/20 flex items-center justify-center flex-shrink-0 border border-white/20">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="mt-3 text-xs font-semibold text-emerald-100">{{ now()->format('F Y') }}</p>
        </div>
    </div>

    {{-- ── Revenue / Annual / Outstanding row ──────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl shadow-md p-5">
            <div class="absolute -right-3 -bottom-3 w-16 h-16 rounded-full bg-white/10"></div>
            <p class="text-xs font-semibold text-blue-200 uppercase tracking-wide">Annual Revenue</p>
            <p class="text-2xl font-black text-white mt-1">KES {{ number_format($annualRevenue) }}</p>
            <p class="text-xs text-blue-200 mt-2">{{ now()->year }} total collected</p>
        </div>
        <div class="relative overflow-hidden bg-gradient-to-br from-orange-500 to-red-500 rounded-2xl shadow-md p-5">
            <div class="absolute -right-3 -bottom-3 w-16 h-16 rounded-full bg-white/10"></div>
            <p class="text-xs font-semibold text-orange-100 uppercase tracking-wide">Outstanding Rent</p>
            <p class="text-2xl font-black text-white mt-1">KES {{ number_format($outstandingRent) }}</p>
            <p class="text-xs text-orange-100 mt-2">Pending + overdue invoices</p>
        </div>
        <div class="grid grid-rows-2 gap-4">
            <div class="relative overflow-hidden bg-gradient-to-br from-pink-500 to-rose-600 rounded-2xl shadow-md px-5 py-3 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-pink-100 uppercase tracking-wide">Pending Maintenance</p>
                    <p class="text-2xl font-black text-white">{{ $pendingMaintenance }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <div class="relative overflow-hidden bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl shadow-md px-5 py-3 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-amber-100 uppercase tracking-wide">In Progress</p>
                    <p class="text-2xl font-black text-white">{{ $inProgressMaintenance }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Charts Row ───────────────────────────────────────────────────── --}}
    @php
        $maxRevenue = count($monthlyChartData) ? (max($monthlyChartData) ?: 1) : 1;
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-8">

        {{-- Revenue Bar Chart (3/5) --}}
        <div class="lg:col-span-3 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-bold text-gray-800">Revenue Overview</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Last 6 months collected</p>
                </div>
                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-3 py-1.5 rounded-xl">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Completed payments
                </span>
            </div>
            <div class="flex items-end justify-between gap-3" style="height:180px">
                @foreach($monthlyChartData as $i => $revenue)
                    @php
                        $pct = max(($revenue / $maxRevenue) * 100, 3);
                        $label = $monthlyChartLabels[$i] ?? '';
                        $isLatest = $i === count($monthlyChartData) - 1;
                    @endphp
                    <div class="flex flex-col items-center flex-1 h-full justify-end gap-1.5">
                        <span class="text-xs font-semibold {{ $isLatest ? 'text-indigo-600' : 'text-gray-400' }} whitespace-nowrap">
                            {{ $revenue > 0 ? 'KES '.number_format($revenue/1000, 0).'k' : '—' }}
                        </span>
                        <div class="w-full relative rounded-t-xl overflow-hidden transition-all duration-500"
                             style="height:{{ $pct }}%; max-height:140px">
                            <div class="absolute inset-0 {{ $isLatest ? 'bg-gradient-to-t from-indigo-600 to-blue-400' : 'bg-gradient-to-t from-indigo-200 to-indigo-100' }} rounded-t-xl hover:from-indigo-500 hover:to-blue-300 transition-all cursor-default"
                                 title="{{ $label }}: KES {{ number_format($revenue) }}"></div>
                        </div>
                        <span class="text-xs text-gray-400 whitespace-nowrap">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Occupancy Donut (2/5) --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col">
            <div class="mb-4">
                <h3 class="text-base font-bold text-gray-800">Occupancy</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $totalUnits }} total units</p>
            </div>

            {{-- Big rate circle --}}
            <div class="flex flex-col items-center justify-center flex-1 gap-4">
                <div class="relative w-36 h-36">
                    <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36">
                        <circle cx="18" cy="18" r="15.9" fill="none" stroke="#f3f4f6" stroke-width="3.5"/>
                        @php
                            $dash = round(($occupancyRate / 100) * 100);
                            $circumference = 100;
                        @endphp
                        <circle cx="18" cy="18" r="15.9" fill="none"
                                stroke="url(#occGradient)" stroke-width="3.5"
                                stroke-dasharray="{{ $dash }} {{ $circumference - $dash }}"
                                stroke-linecap="round"/>
                        <defs>
                            <linearGradient id="occGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" style="stop-color:#10b981"/>
                                <stop offset="100%" style="stop-color:#06b6d4"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-black text-gray-800">{{ $occupancyRate }}%</span>
                        <span class="text-xs text-gray-400 font-medium">occupied</span>
                    </div>
                </div>
                <div class="w-full space-y-2">
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-gray-600"><span class="w-3 h-3 rounded-sm bg-emerald-500 inline-block"></span>Occupied</span>
                        <span class="font-bold text-gray-800">{{ $occupiedUnits }} units</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-emerald-400 to-teal-500 rounded-full transition-all duration-700" style="width: {{ $occupancyRate }}%"></div>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-gray-600"><span class="w-3 h-3 rounded-sm bg-amber-400 inline-block"></span>Vacant</span>
                        <span class="font-bold text-gray-800">{{ $vacantUnits }} units</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-amber-400 to-orange-400 rounded-full transition-all duration-700" style="width: {{ $vacancyRate }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Recent Payments & Tenants ────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        {{-- Recent Payments --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Recent Payments</h3>
                </div>
                <a href="{{ route('admin.payments.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">View all →</a>
            </div>
            @if($recentPayments->count())
                <div class="divide-y divide-gray-50">
                    @foreach($recentPayments as $payment)
                        @php
                            $statusMap = ['completed'=>['bg-emerald-100 text-emerald-700','●'],'pending'=>['bg-amber-100 text-amber-700','●'],'failed'=>['bg-red-100 text-red-700','●']];
                            $st = $statusMap[$payment->status ?? 'completed'] ?? ['bg-gray-100 text-gray-600','●'];
                        @endphp
                        <div class="flex items-center gap-3 px-6 py-3.5 hover:bg-gray-50 transition-colors">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-100 to-indigo-200 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-700 font-bold text-sm">{{ strtoupper(substr($payment->tenant->full_name ?? 'N', 0, 1)) }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ $payment->tenant->full_name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-400">{{ $payment->payment_date->format('M d, Y') }} · {{ ucfirst($payment->payment_method ?? '') }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-sm font-bold text-gray-800">KES {{ number_format($payment->amount) }}</p>
                                <span class="text-xs px-2 py-0.5 rounded-full font-semibold {{ $st[0] }}">{{ ucfirst($payment->status ?? 'completed') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-12 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <p class="text-sm text-gray-500 font-medium">No recent payments</p>
                </div>
            @endif
        </div>

        {{-- Recent Tenants --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-violet-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Recent Tenants</h3>
                </div>
                <a href="{{ route('admin.tenants.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">View all →</a>
            </div>
            @if($recentTenants->count())
                <div class="divide-y divide-gray-50">
                    @foreach($recentTenants as $tenant)
                        @php
                            $colors = ['from-violet-100 to-purple-200 text-violet-700','from-blue-100 to-indigo-200 text-blue-700','from-emerald-100 to-teal-200 text-emerald-700','from-rose-100 to-pink-200 text-rose-700','from-amber-100 to-orange-200 text-amber-700'];
                            $c = $colors[$loop->index % count($colors)];
                        @endphp
                        <div class="flex items-center gap-3 px-6 py-3.5 hover:bg-gray-50 transition-colors">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br {{ $c }} flex items-center justify-center flex-shrink-0">
                                <span class="font-bold text-sm">{{ strtoupper(substr($tenant->full_name ?? $tenant->name ?? 'T', 0, 1)) }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ $tenant->full_name ?? $tenant->name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-400 truncate">{{ $tenant->email ?? 'N/A' }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-xs text-gray-500">{{ $tenant->phone ?? $tenant->phone_number ?? '' }}</p>
                                <p class="text-xs text-gray-400">{{ $tenant->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-12 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <p class="text-sm text-gray-500 font-medium">No tenants yet</p>
                </div>
            @endif
        </div>
    </div>

    {{-- ── Alerts Row ───────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        {{-- Lease Expiry Alerts --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-amber-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Lease Expiry Alerts</h3>
                </div>
                <span class="inline-flex items-center gap-1 {{ $expiringLeases->count() > 0 ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-500' }} text-xs font-bold px-2.5 py-1 rounded-full">
                    {{ $expiringLeases->count() }} expiring
                </span>
            </div>
            @if($expiringLeases->count())
                <div class="divide-y divide-gray-50">
                    @foreach($expiringLeases as $lease)
                        @php
                            $daysLeft = now()->diffInDays($lease->end_date, false);
                            $urgency = $daysLeft <= 7 ? ['bg-red-50 border-red-200','text-red-600','bg-red-500'] : ($daysLeft <= 14 ? ['bg-amber-50 border-amber-200','text-amber-600','bg-amber-500'] : ['bg-blue-50 border-blue-200','text-blue-600','bg-blue-500']);
                        @endphp
                        <div class="flex items-center gap-3 px-6 py-3.5 {{ $urgency[0] }} border-l-4 {{ $urgency[2] }}">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-800">{{ $lease->tenant->full_name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">Unit {{ $lease->unit->unit_number ?? 'N/A' }} · {{ $lease->unit->property->name ?? 'N/A' }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-xs font-bold {{ $urgency[1] }}">{{ $daysLeft }}d left</p>
                                <p class="text-xs text-gray-400">{{ $lease->end_date->format('M d, Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-12">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-sm font-semibold text-gray-600">All clear!</p>
                    <p class="text-xs text-gray-400 mt-0.5">No leases expiring soon</p>
                </div>
            @endif
        </div>

        {{-- Overdue Invoice Alerts --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-red-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Payment Due Alerts</h3>
                </div>
                <span class="inline-flex items-center gap-1 {{ $overdueInvoices->count() > 0 ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500' }} text-xs font-bold px-2.5 py-1 rounded-full">
                    {{ $overdueInvoices->count() }} overdue
                </span>
            </div>
            @if($overdueInvoices->count())
                <div class="divide-y divide-gray-50">
                    @foreach($overdueInvoices as $invoice)
                        @php
                            $daysOverdue = now()->diffInDays($invoice->due_date);
                            $sev = $daysOverdue > 30 ? ['bg-red-50 border-red-400','text-red-600'] : ($daysOverdue > 14 ? ['bg-orange-50 border-orange-400','text-orange-600'] : ['bg-amber-50 border-amber-400','text-amber-600']);
                        @endphp
                        <div class="flex items-center gap-3 px-6 py-3.5 {{ $sev[0] }} border-l-4">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-800">{{ $invoice->tenant->full_name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">Unit {{ $invoice->unit->unit_number ?? 'N/A' }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-sm font-bold text-gray-800">KES {{ number_format($invoice->total_amount ?? $invoice->amount ?? 0) }}</p>
                                <p class="text-xs {{ $sev[1] }} font-semibold">{{ $daysOverdue }}d overdue</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-12">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-sm font-semibold text-gray-600">All clear!</p>
                    <p class="text-xs text-gray-400 mt-0.5">No overdue invoices</p>
                </div>
            @endif
        </div>
    </div>

    {{-- ── Recent Maintenance Requests ──────────────────────────────────── --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-gray-800">Recent Maintenance Requests</h3>
            </div>
            <a href="{{ route('admin.maintenance.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">View all →</a>
        </div>

        @if($recentRequests->count())
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Title</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Unit</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Tenant</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Priority</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($recentRequests as $req)
                            @php
                                $priority = $req->priority ?? 'medium';
                                $status   = $req->status ?? 'pending';
                                $priorityBadge = ['urgent'=>'bg-red-100 text-red-700','high'=>'bg-orange-100 text-orange-700','medium'=>'bg-amber-100 text-amber-700','low'=>'bg-green-100 text-green-700'];
                                $statusBadge   = ['open'=>'bg-blue-100 text-blue-700','pending'=>'bg-amber-100 text-amber-700','in_progress'=>'bg-indigo-100 text-indigo-700','completed'=>'bg-emerald-100 text-emerald-700','cancelled'=>'bg-red-100 text-red-700'];
                                $pb = $priorityBadge[$priority] ?? 'bg-gray-100 text-gray-600';
                                $sb = $statusBadge[$status]     ?? 'bg-gray-100 text-gray-600';
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-3.5">
                                    <p class="text-sm font-semibold text-gray-800">{{ $req->title ?? Str::limit($req->description ?? 'N/A', 40) }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="text-xs font-mono bg-gray-100 text-gray-600 px-2 py-1 rounded-lg">{{ $req->unit->unit_number ?? 'N/A' }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-sm text-gray-600">{{ $req->tenant->full_name ?? 'N/A' }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $pb }}">{{ ucfirst($priority) }}</span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $sb }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-gray-400">{{ $req->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-12">
                <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l5.654-4.654m5.657-5.657l1.985-1.985a1.5 1.5 0 012.122 2.12l-1.985 1.987"/></svg>
                </div>
                <p class="text-sm font-semibold text-gray-600">No maintenance requests</p>
            </div>
        @endif
    </div>

</x-admin-layout>
