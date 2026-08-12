<x-admin-layout>
    <x-slot name="title">Lease Details</x-slot>

    @php
        $status = $lease->status;
        $heroCfg = match($status) {
            'active'     => 'from-teal-600 via-cyan-600 to-blue-700',
            'expired'    => 'from-gray-600 via-slate-600 to-gray-700',
            'terminated' => 'from-red-600 via-rose-600 to-pink-700',
            default      => 'from-gray-600 to-gray-700',
        };
        $sCfg = match($status) {
            'active'     => ['bg-emerald-100 text-emerald-700','bg-emerald-500'],
            'expired'    => ['bg-gray-100 text-gray-600','bg-gray-400'],
            'terminated' => ['bg-red-100 text-red-700','bg-red-500'],
            default      => ['bg-gray-100 text-gray-600','bg-gray-400'],
        };
        $daysLeft = now()->diffInDays($lease->end_date, false);
        $totalPaid = $lease->invoices->flatMap->payments->where('status','completed')->sum('amount');
    @endphp

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $heroCfg }} px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-48 h-48 rounded-full bg-white/10"></div>
        <div class="absolute top-3 right-40 w-14 h-14 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-8 -left-6 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('admin.leases.index') }}"
                   class="inline-flex items-center gap-1.5 text-white/70 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Leases
                </a>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Lease Agreement</h1>
                <p class="text-white/80 text-sm mt-1">
                    {{ $lease->tenant->full_name ?? '—' }} &mdash;
                    Unit {{ $lease->unit->unit_number ?? '—' }}, {{ $lease->unit->property->name ?? '—' }}
                </p>
                <div class="flex items-center gap-3 mt-3 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 bg-white/20 border border-white/30 text-white text-xs font-bold px-3 py-1.5 rounded-xl">
                        <span class="w-2 h-2 rounded-full {{ $sCfg[1] }}"></span>{{ ucfirst($status) }}
                    </span>
                    <span class="bg-white/20 text-white text-xs font-bold px-3 py-1.5 rounded-xl">
                        {{ $lease->start_date->format('M d, Y') }} → {{ $lease->end_date->format('M d, Y') }}
                    </span>
                    @if($status === 'active' && $daysLeft >= 0 && $daysLeft <= 30)
                        <span class="bg-amber-400/40 text-white text-xs font-bold px-3 py-1.5 rounded-xl">⚠ {{ $daysLeft }}d left</span>
                    @endif
                </div>
            </div>
            <div class="flex gap-2 flex-shrink-0">
                <a href="{{ route('admin.leases.edit', $lease) }}"
                   class="inline-flex items-center gap-2 bg-white/20 hover:bg-white/30 border border-white/30 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <a href="{{ route('admin.leases.create') }}"
                   class="inline-flex items-center gap-2 bg-white text-teal-700 hover:bg-teal-50 font-bold px-4 py-2.5 rounded-xl shadow-md text-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    New Lease
                </a>
            </div>
        </div>
    </div>

    {{-- KPI row --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        <div class="bg-gradient-to-br from-teal-500 to-cyan-600 rounded-2xl p-5 shadow-md">
            <p class="text-teal-100 text-xs font-bold uppercase tracking-wide">Monthly Rent</p>
            <p class="text-2xl font-black text-white mt-1">KSH {{ number_format($lease->rent_amount) }}</p>
        </div>
        <div class="bg-gradient-to-br from-indigo-500 to-blue-600 rounded-2xl p-5 shadow-md">
            <p class="text-indigo-100 text-xs font-bold uppercase tracking-wide">Deposit</p>
            <p class="text-2xl font-black text-white mt-1">KSH {{ number_format($lease->deposit_amount) }}</p>
            <p class="text-indigo-200 text-xs mt-1">{{ $lease->deposit_paid ? '✓ Paid' : '⚠ Unpaid' }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Total Collected</p>
            <p class="text-2xl font-black text-gray-800 mt-1">KSH {{ number_format($totalPaid) }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Duration</p>
            <p class="text-2xl font-black text-gray-800 mt-1">{{ $lease->start_date->diffInMonths($lease->end_date) }}mo</p>
            <p class="text-gray-400 text-xs mt-1">{{ $lease->start_date->format('M Y') }} – {{ $lease->end_date->format('M Y') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left (2/3) --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Lease details card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-teal-50 to-cyan-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-teal-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Lease Details</h3>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div><p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Start Date</p><p class="text-sm font-semibold text-gray-800">{{ $lease->start_date->format('M d, Y') }}</p></div>
                    <div><p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">End Date</p><p class="text-sm font-semibold text-gray-800">{{ $lease->end_date->format('M d, Y') }}</p></div>
                    <div><p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Rent Amount</p><p class="text-sm font-bold text-gray-800">KSH {{ number_format($lease->rent_amount) }}<span class="text-gray-400 font-normal text-xs ml-1">/month</span></p></div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Deposit</p>
                        <p class="text-sm font-bold text-gray-800">KSH {{ number_format($lease->deposit_amount) }}
                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold {{ $lease->deposit_paid ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $lease->deposit_paid ? 'Paid' : 'Unpaid' }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Status</p>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $sCfg[0] }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $sCfg[1] }}"></span>{{ ucfirst($status) }}
                        </span>
                    </div>
                    <div><p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Created</p><p class="text-sm text-gray-600">{{ $lease->created_at->format('M d, Y') }}</p></div>
                </div>
            </div>

            {{-- Terms --}}
            @if($lease->terms)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-indigo-50 to-blue-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h7"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Terms & Conditions</h3>
                </div>
                <div class="p-6"><p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $lease->terms }}</p></div>
            </div>
            @endif

            {{-- Notes --}}
            @if($lease->notes)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-amber-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Notes</h3>
                </div>
                <div class="p-6"><p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $lease->notes }}</p></div>
            </div>
            @endif

            {{-- Payment history --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-emerald-50 to-teal-50 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-gray-800">Payment History</h3>
                    </div>
                    <span class="text-xs font-bold bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full">KSH {{ number_format($totalPaid) }} collected</span>
                </div>
                @php $allPayments = $lease->invoices->flatMap->payments; @endphp
                @if($allPayments->count())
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
                            @foreach($allPayments as $payment)
                                @php
                                    $psCfg = match($payment->status ?? 'completed') {
                                        'completed' => 'bg-emerald-100 text-emerald-700',
                                        'pending'   => 'bg-amber-100 text-amber-700',
                                        'failed'    => 'bg-red-100 text-red-700',
                                        default     => 'bg-gray-100 text-gray-600',
                                    };
                                    $mIcons = ['cash'=>'💵','bank_transfer'=>'🏦','mpesa'=>'📱','credit_card'=>'💳','check'=>'📄','other'=>'💰'];
                                @endphp
                                <tr class="hover:bg-emerald-50/30 transition-colors">
                                    <td class="px-5 py-3 text-xs font-mono font-bold text-gray-600">{{ $payment->receipt_number ?? '#'.$payment->id }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ ($payment->payment_date ?? $payment->created_at)->format('M d, Y') }}</td>
                                    <td class="px-4 py-3 text-sm font-black text-gray-800">KSH {{ number_format($payment->amount) }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ ($mIcons[$payment->payment_method ?? 'other'] ?? '💰') }} {{ ucwords(str_replace('_',' ',$payment->payment_method ?? '—')) }}</td>
                                    <td class="px-4 py-3 text-center"><span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $psCfg }}">{{ ucfirst($payment->status ?? 'completed') }}</span></td>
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
                        <p class="text-sm text-gray-500 font-semibold">No payments recorded</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right (1/3) --}}
        <div class="space-y-6">

            {{-- Tenant card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-purple-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Tenant</h3>
                </div>
                <div class="p-5">
                    @if($lease->tenant)
                        <div class="flex items-center gap-3 mb-4 p-3 bg-violet-50 rounded-xl">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-violet-200 to-indigo-300 flex items-center justify-center flex-shrink-0">
                                <span class="text-violet-800 font-black text-base">{{ strtoupper(substr($lease->tenant->first_name,0,1)) }}</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-gray-800">{{ $lease->tenant->full_name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $lease->tenant->email }}</p>
                            </div>
                        </div>
                        <div class="space-y-2 text-xs mb-4">
                            <div class="flex justify-between"><span class="text-gray-500">Phone</span><span class="font-semibold text-gray-700">{{ $lease->tenant->phone ?? '—' }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Occupation</span><span class="font-semibold text-gray-700">{{ $lease->tenant->occupation ?? '—' }}</span></div>
                        </div>
                        <a href="{{ route('admin.tenants.show', $lease->tenant) }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-violet-50 text-violet-700 hover:bg-violet-100 transition-colors">
                            View Tenant Profile →
                        </a>
                    @else
                        <p class="text-sm text-gray-400 text-center py-4">Tenant not found</p>
                    @endif
                </div>
            </div>

            {{-- Unit card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-blue-50 to-cyan-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Unit / Property</h3>
                </div>
                <div class="p-5">
                    @if($lease->unit)
                        <div class="flex items-center gap-3 mb-4 p-3 bg-blue-50 rounded-xl">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-200 to-cyan-300 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-800 font-black text-sm">{{ $lease->unit->unit_number }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">{{ $lease->unit->property->name ?? '—' }}</p>
                                <p class="text-xs text-gray-500">{{ $lease->unit->property->address ?? '—' }}</p>
                            </div>
                        </div>
                        <div class="space-y-2 text-xs mb-4">
                            <div class="flex justify-between"><span class="text-gray-500">Unit Type</span><span class="font-semibold text-gray-700">{{ ucwords(str_replace('_',' ',$lease->unit->unit_type ?? '—')) }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Floor</span><span class="font-semibold text-gray-700">{{ $lease->unit->floor !== null ? 'Floor '.$lease->unit->floor : '—' }}</span></div>
                        </div>
                        <a href="{{ route('admin.units.show', $lease->unit) }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-blue-50 text-blue-700 hover:bg-blue-100 transition-colors">
                            View Unit →
                        </a>
                    @else
                        <p class="text-sm text-gray-400 text-center py-4">Unit not found</p>
                    @endif
                </div>
            </div>

            {{-- Invoices card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-indigo-50 to-blue-50 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-gray-800">Invoices</h3>
                    </div>
                    <span class="text-xs font-bold bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full">{{ $lease->invoices->count() }}</span>
                </div>
                <div class="p-4">
                    @if($lease->invoices->count())
                        <div class="space-y-2 max-h-64 overflow-y-auto">
                            @foreach($lease->invoices as $invoice)
                                @php
                                    $iCfg = match($invoice->status) {
                                        'paid'    => 'bg-emerald-100 text-emerald-700',
                                        'overdue' => 'bg-red-100 text-red-700',
                                        default   => 'bg-amber-100 text-amber-700',
                                    };
                                @endphp
                                <div class="flex items-center justify-between p-3 bg-gray-50 hover:bg-indigo-50 rounded-xl transition-colors">
                                    <div>
                                        <p class="text-xs font-mono font-bold text-gray-700">{{ $invoice->invoice_number ?? '#'.$invoice->id }}</p>
                                        <p class="text-xs text-gray-400">{{ $invoice->due_date?->format('M d, Y') ?? '—' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs font-black text-gray-800">KSH {{ number_format($invoice->total_amount ?? $invoice->amount ?? 0) }}</p>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold {{ $iCfg }}">{{ ucfirst($invoice->status) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400 text-center py-6">No invoices yet</p>
                    @endif
                </div>
            </div>

            {{-- Quick actions --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Quick Actions</p>
                <div class="space-y-2">
                    <a href="{{ route('admin.leases.edit', $lease) }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-teal-50 hover:bg-teal-100 text-teal-700 text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit Lease
                    </a>
                    <a href="{{ route('admin.payments.create') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Record Payment
                    </a>
                    <form action="{{ route('admin.leases.destroy', $lease) }}" method="POST"
                          onsubmit="return confirm('Delete this lease? The unit will be set back to vacant.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-sm font-semibold transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Delete Lease
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-admin-layout>
