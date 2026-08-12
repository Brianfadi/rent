<x-tenant-layout>
    <x-slot name="title">Lease Details</x-slot>

    <div class="max-w-6xl mx-auto">

        {{-- Back + heading --}}
        <div class="mb-6">
            <a href="{{ route('tenant.leases.index') }}"
                class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-slate-600 transition-colors mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Leases
            </a>
            <h2 class="text-2xl font-bold text-slate-800">Lease Details</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                {{ $lease->unit?->property?->name ?? '' }}
                @if($lease->unit) &mdash; Unit {{ $lease->unit->unit_number }} @endif
            </p>
        </div>

        @php
            $daysLeft  = now()->diffInDays($lease->end_date, false);
            $isActive  = $lease->status === 'active';
            $totalDays = $lease->start_date->diffInDays($lease->end_date);
            $elapsed   = $lease->start_date->diffInDays(now());
            $pct       = $totalDays > 0 ? min(100, round(($elapsed / $totalDays) * 100)) : 100;
            $statusMap = [
                'active'     => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'dot' => 'bg-emerald-500', 'label' => 'Active'],
                'expired'    => ['bg' => 'bg-slate-100',   'text' => 'text-slate-600',   'dot' => 'bg-slate-400',   'label' => 'Expired'],
                'terminated' => ['bg' => 'bg-rose-100',    'text' => 'text-rose-700',    'dot' => 'bg-rose-500',    'label' => 'Terminated'],
            ];
            $s = $statusMap[$lease->status] ?? $statusMap['expired'];
        @endphp

        {{-- Hero card --}}
        <div class="relative rounded-2xl overflow-hidden shadow-sm mb-6"
            style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);">
            <div class="absolute inset-0 opacity-10"
                style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 28px 28px;"></div>
            <div class="absolute left-0 top-0 bottom-0 w-1 rounded-l-2xl"
                style="background: linear-gradient(180deg, #10b981, #3b82f6);"></div>

            <div class="relative px-8 py-7 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                <div class="flex items-center gap-5">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg flex-shrink-0"
                        style="background: linear-gradient(135deg, #059669, #0f766e);">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-emerald-400 text-xs font-semibold uppercase tracking-widest mb-0.5">Lease Agreement</p>
                        <h3 class="text-xl font-bold text-white">
                            {{ $lease->unit?->property?->name ?? 'Property' }} &mdash; Unit {{ $lease->unit?->unit_number ?? 'N/A' }}
                        </h3>
                        <div class="flex items-center gap-2 mt-1.5">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $s['bg'] }} {{ $s['text'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $s['dot'] }}"></span>
                                {{ $s['label'] }}
                            </span>
                            @if($lease->deposit_paid)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-900/50 text-emerald-300 border border-emerald-800">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                                    Deposit Paid
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-900/40 text-amber-300 border border-amber-800">
                                    Deposit Unpaid
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <div class="bg-white/10 border border-white/15 rounded-xl px-5 py-3 text-center backdrop-blur-sm">
                        <p class="text-slate-400 text-xs font-medium uppercase tracking-wider">Monthly Rent</p>
                        <p class="text-emerald-400 text-xl font-bold mt-0.5">KES {{ number_format($lease->rent_amount) }}</p>
                    </div>
                    @if($isActive)
                    <div class="bg-white/10 border border-white/15 rounded-xl px-5 py-3 text-center backdrop-blur-sm">
                        <p class="text-slate-400 text-xs font-medium uppercase tracking-wider">Days Left</p>
                        <p class="text-xl font-bold mt-0.5 {{ $daysLeft < 30 ? 'text-amber-400' : 'text-white' }}">
                            {{ $daysLeft > 0 ? $daysLeft : '—' }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Progress bar --}}
            @if($isActive && $daysLeft > 0)
            <div class="relative px-8 pb-5">
                <div class="flex justify-between text-xs mb-1.5">
                    <span class="text-slate-500">{{ $lease->start_date->format('d M Y') }}</span>
                    <span class="font-medium {{ $daysLeft < 30 ? 'text-amber-400' : 'text-slate-400' }}">
                        {{ $pct }}% elapsed &bull; {{ $daysLeft }} days remaining
                    </span>
                    <span class="text-slate-500">{{ $lease->end_date->format('d M Y') }}</span>
                </div>
                <div class="h-2 bg-white/10 rounded-full overflow-hidden">
                    <div class="h-full rounded-full" style="width: {{ $pct }}%; background: linear-gradient(90deg, #10b981, {{ $daysLeft < 30 ? '#f59e0b' : '#3b82f6' }});"></div>
                </div>
            </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            {{-- LEFT: main details + invoices --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- Lease Summary --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                            style="background: linear-gradient(135deg, #dbeafe, #bfdbfe);">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </span>
                        <h3 class="font-semibold text-slate-800">Lease Summary</h3>
                    </div>
                    <div class="p-6 grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @php
                            $summaryFields = [
                                ['label' => 'Start Date',    'value' => $lease->start_date->format('d M Y'),     'color' => 'bg-emerald-50 text-emerald-700'],
                                ['label' => 'End Date',      'value' => $lease->end_date->format('d M Y'),       'color' => $daysLeft < 30 && $isActive ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-blue-700'],
                                ['label' => 'Monthly Rent',  'value' => 'KES '.number_format($lease->rent_amount), 'color' => 'bg-emerald-50 text-emerald-700'],
                                ['label' => 'Deposit',       'value' => 'KES '.number_format($lease->deposit_amount ?? 0), 'color' => 'bg-violet-50 text-violet-700'],
                                ['label' => 'Deposit Status','value' => $lease->deposit_paid ? 'Paid' : 'Unpaid', 'color' => $lease->deposit_paid ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'],
                                ['label' => 'Lease Status',  'value' => ucfirst($lease->status),                 'color' => $isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-50 text-slate-600'],
                            ];
                        @endphp
                        @foreach($summaryFields as $field)
                        <div class="rounded-xl p-4 {{ $field['color'] }}">
                            <p class="text-xs font-medium opacity-60 uppercase tracking-wider mb-1">{{ $field['label'] }}</p>
                            <p class="text-sm font-bold">{{ $field['value'] }}</p>
                        </div>
                        @endforeach
                    </div>

                    {{-- Terms / notes --}}
                    @if($lease->terms || $lease->notes)
                    <div class="px-6 pb-6 border-t border-slate-100 pt-4 space-y-3">
                        @if($lease->terms)
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Terms</p>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $lease->terms }}</p>
                        </div>
                        @endif
                        @if($lease->notes)
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Notes</p>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $lease->notes }}</p>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- Download contract --}}
                    @if($lease->contract_file)
                    <div class="px-6 pb-6">
                        <a href="{{ route('tenant.documents.download.lease', $lease) }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition-all"
                            style="background: linear-gradient(135deg, #059669, #0f766e);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Download Contract
                        </a>
                    </div>
                    @endif
                </div>

                {{-- Invoices --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                                style="background: linear-gradient(135deg, #fef3c7, #fde68a);">
                                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                                </svg>
                            </span>
                            <h3 class="font-semibold text-slate-800">Related Invoices</h3>
                        </div>
                        <span class="text-xs text-slate-400">{{ $lease->invoices->count() }} total</span>
                    </div>

                    @if($lease->invoices->count())
                        @foreach($lease->invoices as $invoice)
                            @php
                                $invMap = [
                                    'paid'    => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'dot' => 'bg-emerald-400'],
                                    'overdue' => ['bg' => 'bg-rose-100',    'text' => 'text-rose-700',    'dot' => 'bg-rose-400'],
                                    'pending' => ['bg' => 'bg-amber-100',   'text' => 'text-amber-700',   'dot' => 'bg-amber-400'],
                                ];
                                $iv = $invMap[$invoice->status] ?? $invMap['pending'];
                            @endphp
                            <div class="flex items-center justify-between px-6 py-3.5 border-b border-slate-50 hover:bg-slate-50/70 transition-colors last:border-0">
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">{{ $invoice->invoice_number }}</p>
                                        <p class="text-xs text-slate-400">
                                            Due: {{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') : '—' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <p class="text-sm font-bold text-slate-800">KES {{ number_format($invoice->total_amount ?? $invoice->amount) }}</p>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $iv['bg'] }} {{ $iv['text'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $iv['dot'] }}"></span>
                                        {{ ucfirst($invoice->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="flex flex-col items-center py-12 text-center">
                            <svg class="w-10 h-10 text-slate-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                            </svg>
                            <p class="text-sm text-slate-400">No invoices linked to this lease.</p>
                        </div>
                    @endif
                </div>

            </div>
            {{-- END LEFT --}}

            {{-- RIGHT sidebar --}}
            <div class="space-y-5">

                {{-- Property info --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                            style="background: linear-gradient(135deg, #dbeafe, #ede9fe);">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </span>
                        <h3 class="font-semibold text-slate-800">Property</h3>
                    </div>
                    <div class="p-5 space-y-3">
                        @if($lease->unit?->property)
                            @foreach([
                                ['label' => 'Name',    'value' => $lease->unit->property->name],
                                ['label' => 'Address', 'value' => $lease->unit->property->address ?? '—'],
                                ['label' => 'City',    'value' => $lease->unit->property->city ?? '—'],
                            ] as $row)
                            <div class="flex items-start gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 flex-shrink-0 mt-1.5"></span>
                                <div>
                                    <p class="text-xs text-slate-400">{{ $row['label'] }}</p>
                                    <p class="text-sm font-semibold text-slate-700">{{ $row['value'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p class="text-sm text-slate-400">Property information not available.</p>
                        @endif
                    </div>
                </div>

                {{-- Unit info --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                            style="background: linear-gradient(135deg, #d1fae5, #a7f3d0);">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                            </svg>
                        </span>
                        <h3 class="font-semibold text-slate-800">Unit</h3>
                    </div>
                    <div class="p-5 space-y-3">
                        @if($lease->unit)
                            @php
                                $unitRows = [
                                    ['label' => 'Unit Number', 'value' => $lease->unit->unit_number],
                                    ['label' => 'Type',        'value' => ucfirst($lease->unit->unit_type ?? 'N/A')],
                                    ['label' => 'Floor',       'value' => $lease->unit->floor ? $lease->unit->floor.'F' : 'N/A'],
                                    ['label' => 'Size',        'value' => $lease->unit->size_sqm ? $lease->unit->size_sqm.' m²' : 'N/A'],
                                ];
                            @endphp
                            @foreach($unitRows as $row)
                            <div class="flex items-start gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 flex-shrink-0 mt-1.5"></span>
                                <div>
                                    <p class="text-xs text-slate-400">{{ $row['label'] }}</p>
                                    <p class="text-sm font-semibold text-slate-700">{{ $row['value'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p class="text-sm text-slate-400">Unit information not available.</p>
                        @endif
                    </div>
                </div>

                {{-- Quick actions --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
                    <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-3">Actions</p>
                    <div class="space-y-2">
                        <a href="{{ route('tenant.leases.renew') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-sky-50 transition-colors group">
                            <span class="w-8 h-8 rounded-lg bg-sky-50 group-hover:bg-sky-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                            </span>
                            <span class="text-sm font-medium text-slate-700">Request Renewal</span>
                        </a>
                        <a href="{{ route('tenant.payments.make') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-emerald-50 transition-colors group">
                            <span class="w-8 h-8 rounded-lg bg-emerald-50 group-hover:bg-emerald-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </span>
                            <span class="text-sm font-medium text-slate-700">Make Payment</span>
                        </a>
                        <a href="{{ route('tenant.payments.outstanding') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-rose-50 transition-colors group">
                            <span class="w-8 h-8 rounded-lg bg-rose-50 group-hover:bg-rose-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                            </span>
                            <span class="text-sm font-medium text-slate-700">View Outstanding</span>
                        </a>
                    </div>
                </div>

            </div>
            {{-- END RIGHT --}}

        </div>
    </div>

</x-tenant-layout>
