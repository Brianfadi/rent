<x-admin-layout>
    <x-slot name="title">{{ $tenant->full_name }}</x-slot>

    @php
        $activeLease    = $tenant->activeLease ?? $tenant->leases->where('status','active')->first();
        $totalPaid      = $tenant->payments->where('status','completed')->sum('amount');
        $totalInvoiced  = $tenant->invoices->sum('total_amount');
        $leaseCount     = $tenant->leases->count();
        $initials       = strtoupper(substr($tenant->first_name,0,1).substr($tenant->last_name,0,1));
        $avatarGradient = 'from-violet-500 to-indigo-600';
    @endphp

    {{-- ── Hero Banner ──────────────────────────────────────────────── --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-violet-600 via-indigo-600 to-blue-700 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-10 -right-10 w-56 h-56 rounded-full bg-white/10"></div>
        <div class="absolute top-4 right-48 w-16 h-16 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-8 -left-6 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-5">
            <div class="flex items-center gap-5">
                {{-- Avatar --}}
                <div class="flex-shrink-0">
                    @if($tenant->photo)
                        <img src="{{ asset('storage/'.$tenant->photo) }}" alt="{{ $tenant->full_name }}"
                             class="w-20 h-20 rounded-2xl object-cover border-4 border-white/30 shadow-xl">
                    @else
                        <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm border-2 border-white/30 flex items-center justify-center shadow-xl">
                            <span class="text-white font-black text-3xl">{{ $initials }}</span>
                        </div>
                    @endif
                </div>
                <div>
                    <a href="{{ route('admin.tenants.index') }}"
                       class="inline-flex items-center gap-1.5 text-white/70 hover:text-white text-xs font-medium mb-2 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        All Tenants
                    </a>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight">{{ $tenant->full_name }}</h1>
                    <div class="flex items-center gap-2 mt-2 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 bg-white/20 border border-white/30 text-white text-xs font-bold px-3 py-1.5 rounded-xl">
                            <span class="w-2 h-2 rounded-full {{ $tenant->is_active ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                            {{ $tenant->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        @if($tenant->occupation)
                            <span class="bg-white/15 text-white text-xs font-semibold px-3 py-1.5 rounded-xl">{{ $tenant->occupation }}</span>
                        @endif
                        @if($activeLease)
                            <span class="bg-emerald-400/30 text-white text-xs font-semibold px-3 py-1.5 rounded-xl">
                                Unit {{ $activeLease->unit?->unit_number ?? '—' }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            {{-- Quick actions --}}
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('admin.tenants.edit', $tenant) }}"
                   class="inline-flex items-center gap-2 bg-white/20 hover:bg-white/30 border border-white/30 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <a href="{{ route('admin.payments.create') }}"
                   class="inline-flex items-center gap-2 bg-white text-violet-700 hover:bg-violet-50 font-bold px-4 py-2.5 rounded-xl shadow-md transition-all text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Record Payment
                </a>
            </div>
        </div>
    </div>

    {{-- ── KPI Row ───────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-5 shadow-md">
            <p class="text-emerald-100 text-xs font-bold uppercase tracking-wide">Total Paid</p>
            <p class="text-2xl font-black text-white mt-1">KSH {{ number_format($totalPaid) }}</p>
            <p class="text-emerald-200 text-xs mt-1">{{ $tenant->payments->where('status','completed')->count() }} payments</p>
        </div>
        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-5 shadow-md">
            <p class="text-blue-100 text-xs font-bold uppercase tracking-wide">Total Invoiced</p>
            <p class="text-2xl font-black text-white mt-1">KSH {{ number_format($totalInvoiced) }}</p>
            <p class="text-blue-200 text-xs mt-1">{{ $tenant->invoices->count() }} invoices</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Leases</p>
            <p class="text-2xl font-black text-gray-800 mt-1">{{ $leaseCount }}</p>
            <p class="text-gray-400 text-xs mt-1">{{ $activeLease ? '1 active' : 'None active' }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Maintenance</p>
            <p class="text-2xl font-black text-gray-800 mt-1">{{ $tenant->maintenanceRequests->count() }}</p>
            <p class="text-gray-400 text-xs mt-1">{{ $tenant->maintenanceRequests->where('status','pending')->count() }} pending</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── Left Column (2/3) ────────────────────────────────────── --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Personal Info --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-indigo-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Personal Information</h3>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @php
                        $personalFields = [
                            'Full Name'     => $tenant->full_name,
                            'Email'         => $tenant->email,
                            'Phone'         => $tenant->phone ?? '—',
                            'Gender'        => ucfirst($tenant->gender ?? '—'),
                            'Date of Birth' => $tenant->date_of_birth?->format('M d, Y') ?? '—',
                            'ID Type'       => ucwords(str_replace('_',' ',$tenant->id_type ?? '—')),
                            'ID Number'     => $tenant->id_number ?? '—',
                            'Occupation'    => $tenant->occupation ?? '—',
                        ];
                    @endphp
                    @foreach($personalFields as $label => $value)
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">{{ $label }}</p>
                            <p class="text-sm font-semibold text-gray-800">{{ $value }}</p>
                        </div>
                    @endforeach
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Status</p>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $tenant->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $tenant->is_active ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                            {{ $tenant->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Employer --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-blue-50 to-cyan-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Employer Details</h3>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Employer Name</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $tenant->employer_name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Employer Phone</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $tenant->employer_phone ?? '—' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Employer Address</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $tenant->employer_address ?? '—' }}</p>
                    </div>
                </div>
            </div>

            {{-- Emergency Contact --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-rose-50 to-pink-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-rose-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Emergency Contact</h3>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Contact Name</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $tenant->emergency_contact_name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Contact Phone</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $tenant->emergency_contact_phone ?? '—' }}</p>
                    </div>
                </div>
            </div>

            {{-- Notes --}}
            @if($tenant->notes)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-amber-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Notes</h3>
                </div>
                <div class="p-6">
                    <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $tenant->notes }}</p>
                </div>
            </div>
            @endif

            {{-- Lease History --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-teal-50 to-emerald-50 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-teal-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-gray-800">Lease History</h3>
                    </div>
                    <span class="text-xs font-bold bg-teal-100 text-teal-700 px-2.5 py-1 rounded-full">{{ $leaseCount }} total</span>
                </div>
                @if($tenant->leases->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead><tr class="border-b border-gray-100 bg-gray-50/50">
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">Unit</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">Property</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">Period</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">Rent</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wide">Status</th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($tenant->leases as $lease)
                                @php
                                    $lActive = ($lease->status ?? '') === 'active';
                                @endphp
                                <tr class="hover:bg-teal-50/30 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex items-center px-2 py-1 rounded-lg bg-gray-100 text-gray-700 text-xs font-mono font-bold">{{ $lease->unit?->unit_number ?? '—' }}</span>
                                    </td>
                                    <td class="px-4 py-3.5 text-sm text-gray-700">{{ $lease->unit?->property?->name ?? '—' }}</td>
                                    <td class="px-4 py-3.5">
                                        <p class="text-xs font-semibold text-gray-700">{{ $lease->start_date->format('M d, Y') }}</p>
                                        <p class="text-xs text-gray-400">→ {{ $lease->end_date->format('M d, Y') }}</p>
                                    </td>
                                    <td class="px-4 py-3.5 text-sm font-bold text-gray-800">KSH {{ number_format($lease->rent_amount) }}</td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold {{ $lActive ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $lActive ? 'bg-emerald-500' : 'bg-gray-400' }}"></span>
                                            {{ $lActive ? 'Active' : 'Expired' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <div class="flex flex-col items-center justify-center py-10">
                        <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <p class="text-sm text-gray-500 font-semibold">No lease history</p>
                    </div>
                @endif
            </div>

            {{-- Payment History --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-emerald-50 to-teal-50 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-gray-800">Payment History</h3>
                    </div>
                    <span class="text-xs font-bold bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full">
                        KSH {{ number_format($totalPaid) }} collected
                    </span>
                </div>
                @if($tenant->payments->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead><tr class="border-b border-gray-100 bg-gray-50/50">
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">Receipt</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">Amount</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">Method</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wide">Status</th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($tenant->payments as $payment)
                                @php
                                    $pStatus = $payment->status ?? 'completed';
                                    $psCfg = match($pStatus) {
                                        'completed' => 'bg-emerald-100 text-emerald-700',
                                        'pending'   => 'bg-amber-100 text-amber-700',
                                        'failed'    => 'bg-red-100 text-red-700',
                                        default     => 'bg-gray-100 text-gray-600',
                                    };
                                    $methodIcons = ['cash'=>'💵','bank_transfer'=>'🏦','mpesa'=>'📱','credit_card'=>'💳','check'=>'📄','other'=>'💰'];
                                    $mIcon = $methodIcons[$payment->payment_method ?? 'other'] ?? '💰';
                                @endphp
                                <tr class="hover:bg-emerald-50/30 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <span class="text-xs font-mono font-bold text-gray-600">{{ $payment->receipt_number ?? '#'.$payment->id }}</span>
                                    </td>
                                    <td class="px-4 py-3.5 text-sm text-gray-600">
                                        {{ ($payment->payment_date ?? $payment->created_at)->format('M d, Y') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-sm font-black text-gray-800">KSH {{ number_format($payment->amount) }}</td>
                                    <td class="px-4 py-3.5 text-sm text-gray-600">{{ $mIcon }} {{ ucwords(str_replace('_',' ',$payment->payment_method ?? '—')) }}</td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $psCfg }}">{{ ucfirst($pStatus) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <div class="flex flex-col items-center justify-center py-10">
                        <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <p class="text-sm text-gray-500 font-semibold">No payments yet</p>
                    </div>
                @endif
            </div>

            {{-- Maintenance Requests --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-orange-50 to-amber-50 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-orange-500 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-gray-800">Maintenance Requests</h3>
                    </div>
                    <span class="text-xs font-bold bg-orange-100 text-orange-700 px-2.5 py-1 rounded-full">{{ $tenant->maintenanceRequests->count() }} total</span>
                </div>
                @if($tenant->maintenanceRequests->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead><tr class="border-b border-gray-100 bg-gray-50/50">
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">Title</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wide">Priority</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wide">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">Date</th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($tenant->maintenanceRequests as $req)
                                @php
                                    $pBadge = ['urgent'=>'bg-red-100 text-red-700','high'=>'bg-orange-100 text-orange-700','medium'=>'bg-amber-100 text-amber-700','low'=>'bg-green-100 text-green-700'];
                                    $sBadge = ['completed'=>'bg-emerald-100 text-emerald-700','in_progress'=>'bg-blue-100 text-blue-700','pending'=>'bg-amber-100 text-amber-700','cancelled'=>'bg-gray-100 text-gray-500'];
                                    $rp = $req->priority ?? 'medium';
                                    $rs = $req->status ?? 'pending';
                                @endphp
                                <tr class="hover:bg-orange-50/30 transition-colors">
                                    <td class="px-5 py-3.5 text-sm font-semibold text-gray-800">{{ $req->title ?? Str::limit($req->description ?? '—', 45) }}</td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $pBadge[$rp] ?? 'bg-gray-100 text-gray-600' }}">{{ ucfirst($rp) }}</span>
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $sBadge[$rs] ?? 'bg-gray-100 text-gray-600' }}">{{ ucfirst(str_replace('_',' ',$rs)) }}</span>
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-gray-500">{{ $req->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <div class="flex flex-col items-center justify-center py-10">
                        <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <p class="text-sm text-gray-500 font-semibold">No maintenance requests</p>
                    </div>
                @endif
            </div>

            {{-- Documents --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-slate-50 to-gray-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-slate-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Documents</h3>
                </div>
                <div class="p-6">
                    @if(!empty($tenant->documents) && count($tenant->documents) > 0)
                        <ul class="divide-y divide-gray-100">
                            @foreach($tenant->documents as $doc)
                                <li class="py-3 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        </div>
                                        <span class="text-sm font-semibold text-gray-800 truncate">{{ $doc['name'] ?? basename($doc['file_path'] ?? '') }}</span>
                                    </div>
                                    @if(!empty($doc['file_path']))
                                        <a href="{{ asset('storage/'.$doc['file_path']) }}" target="_blank"
                                           class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex-shrink-0">Download</a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="flex flex-col items-center justify-center py-8">
                            <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="text-sm text-gray-500 font-semibold">No documents uploaded</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>{{-- end left col --}}

        {{-- ── Right Column (1/3) ───────────────────────────────────── --}}
        <div class="space-y-6">

            {{-- Photo card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-indigo-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Photo</h3>
                </div>
                <div class="p-5">
                    @if($tenant->photo)
                        <img src="{{ asset('storage/'.$tenant->photo) }}" alt="{{ $tenant->full_name }}"
                             class="w-full rounded-xl object-cover border border-gray-100 shadow-sm">
                    @else
                        <div class="w-full h-40 rounded-xl bg-gradient-to-br from-violet-100 to-indigo-200 flex flex-col items-center justify-center gap-2">
                            <span class="text-4xl font-black text-violet-600">{{ $initials }}</span>
                            <p class="text-xs text-violet-400 font-medium">No photo uploaded</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Active Lease card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-teal-50 to-emerald-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-teal-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Current Lease</h3>
                </div>
                <div class="p-5">
                    @if($activeLease)
                        <div class="space-y-3">
                            <div class="flex items-center gap-3 p-3 bg-emerald-50 rounded-xl border border-emerald-100">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-100 to-emerald-200 flex items-center justify-center flex-shrink-0">
                                    <span class="text-teal-700 font-black text-sm">{{ $activeLease->unit?->unit_number ?? '—' }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">Unit {{ $activeLease->unit?->unit_number ?? '—' }}</p>
                                    <p class="text-xs text-gray-500">{{ $activeLease->unit?->property?->name ?? '—' }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-gray-50 rounded-xl p-3">
                                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">Start</p>
                                    <p class="text-xs font-semibold text-gray-700">{{ $activeLease->start_date->format('M d, Y') }}</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-3">
                                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">End</p>
                                    <p class="text-xs font-semibold text-gray-700">{{ $activeLease->end_date->format('M d, Y') }}</p>
                                </div>
                            </div>
                            <div class="bg-emerald-600 rounded-xl p-4 text-center">
                                <p class="text-emerald-100 text-xs font-bold uppercase">Monthly Rent</p>
                                <p class="text-2xl font-black text-white mt-1">KSH {{ number_format($activeLease->rent_amount) }}</p>
                            </div>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-8 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-600">No active lease</p>
                            <p class="text-xs text-gray-400 mt-0.5">Tenant is currently unassigned</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- User Account card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-indigo-50 to-blue-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">User Account</h3>
                </div>
                <div class="p-5">
                    @if($tenant->user)
                        <div class="flex items-center gap-3 mb-4 p-3 bg-indigo-50 rounded-xl">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-200 to-blue-300 flex items-center justify-center flex-shrink-0">
                                <span class="text-indigo-700 font-black text-sm">{{ strtoupper(substr($tenant->user->name,0,1)) }}</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-gray-800 truncate">{{ $tenant->user->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $tenant->user->email }}</p>
                            </div>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between">
                                <span class="text-gray-500 font-medium">Role</span>
                                <span class="font-bold text-gray-700 capitalize">{{ $tenant->user->role ?? 'tenant' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500 font-medium">Joined</span>
                                <span class="font-bold text-gray-700">{{ $tenant->user->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-6 text-center">
                            <p class="text-sm font-semibold text-gray-500">No user account linked</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Quick Actions</p>
                <div class="space-y-2">
                    <a href="{{ route('admin.tenants.edit', $tenant) }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit Tenant
                    </a>
                    <a href="{{ route('admin.payments.create') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Record Payment
                    </a>
                    <a href="{{ route('admin.leases.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-teal-50 hover:bg-teal-100 text-teal-700 text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        View Leases
                    </a>
                    <form action="{{ route('admin.tenants.destroy', $tenant) }}" method="POST"
                          onsubmit="return confirm('Delete {{ $tenant->full_name }}? This cannot be undone.')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-sm font-semibold transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Delete Tenant
                        </button>
                    </form>
                </div>
            </div>

        </div>{{-- end right col --}}
    </div>

</x-admin-layout>
