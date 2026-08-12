<x-tenant-layout>
    <x-slot name="title">My Leases</x-slot>

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">My Leases</h2>
            <p class="text-sm text-slate-500 mt-0.5">All your lease agreements in one place</p>
        </div>
        <a href="{{ route('tenant.leases.renew') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-sm hover:shadow-md transition-all"
            style="background: linear-gradient(135deg, #059669, #0f766e);">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Request Renewal
        </a>
    </div>

    @if($leases->count())

        {{-- Summary strip --}}
        @php
            $active     = $leases->where('status', 'active')->count();
            $expired    = $leases->where('status', 'expired')->count();
            $terminated = $leases->where('status', 'terminated')->count();
        @endphp
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-emerald-50">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $active }}</p>
                    <p class="text-xs text-slate-400 font-medium">Active</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-slate-100">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $expired }}</p>
                    <p class="text-xs text-slate-400 font-medium">Expired</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-rose-50">
                    <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </span>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $terminated }}</p>
                    <p class="text-xs text-slate-400 font-medium">Terminated</p>
                </div>
            </div>
        </div>

        {{-- Lease cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($leases as $lease)
                @php
                    $daysLeft = now()->diffInDays($lease->end_date, false);
                    $isActive = $lease->status === 'active';
                    $statusMap = [
                        'active'     => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'dot' => 'bg-emerald-500', 'label' => 'Active'],
                        'expired'    => ['bg' => 'bg-slate-100',   'text' => 'text-slate-600',   'dot' => 'bg-slate-400',   'label' => 'Expired'],
                        'terminated' => ['bg' => 'bg-rose-100',    'text' => 'text-rose-700',    'dot' => 'bg-rose-500',    'label' => 'Terminated'],
                    ];
                    $s = $statusMap[$lease->status] ?? $statusMap['expired'];
                @endphp

                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition-all group">

                    {{-- Card top accent --}}
                    <div class="h-1.5 w-full {{ $isActive ? '' : 'bg-slate-200' }}"
                        style="{{ $isActive ? 'background: linear-gradient(90deg, #059669, #0f766e, #3b82f6)' : '' }}"></div>

                    <div class="p-6">
                        {{-- Property + status --}}
                        <div class="flex items-start justify-between gap-3 mb-5">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"
                                    style="background: linear-gradient(135deg, {{ $isActive ? '#059669, #0f766e' : '#64748b, #475569' }});">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs text-slate-400 truncate">{{ $lease->unit?->property?->name ?? 'N/A' }}</p>
                                    <p class="text-base font-bold text-slate-800">Unit {{ $lease->unit?->unit_number ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold flex-shrink-0 {{ $s['bg'] }} {{ $s['text'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $s['dot'] }}"></span>
                                {{ $s['label'] }}
                            </span>
                        </div>

                        {{-- Key metrics --}}
                        <div class="grid grid-cols-2 gap-3 mb-5">
                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-xs text-slate-400 font-medium mb-0.5">Monthly Rent</p>
                                <p class="text-base font-bold text-emerald-600">KES {{ number_format($lease->rent_amount) }}</p>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-xs text-slate-400 font-medium mb-0.5">Deposit</p>
                                <p class="text-base font-bold text-slate-700">KES {{ number_format($lease->deposit_amount ?? 0) }}</p>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-xs text-slate-400 font-medium mb-0.5">Start Date</p>
                                <p class="text-sm font-semibold text-slate-700">{{ $lease->start_date->format('d M Y') }}</p>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-xs text-slate-400 font-medium mb-0.5">End Date</p>
                                <p class="text-sm font-semibold {{ $isActive && $daysLeft < 30 ? 'text-amber-600' : 'text-slate-700' }}">
                                    {{ $lease->end_date->format('d M Y') }}
                                </p>
                            </div>
                        </div>

                        {{-- Days remaining bar (active leases only) --}}
                        @if($isActive && $daysLeft > 0)
                            @php
                                $totalDays = $lease->start_date->diffInDays($lease->end_date);
                                $elapsed   = $lease->start_date->diffInDays(now());
                                $pct       = $totalDays > 0 ? min(100, round(($elapsed / $totalDays) * 100)) : 100;
                                $barColor  = $daysLeft < 30 ? '#f59e0b' : '#10b981';
                            @endphp
                            <div class="mb-5">
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="text-slate-400 font-medium">Lease Progress</span>
                                    <span class="font-semibold {{ $daysLeft < 30 ? 'text-amber-600' : 'text-slate-600' }}">
                                        {{ $daysLeft }} days left
                                    </span>
                                </div>
                                <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all" style="width: {{ $pct }}%; background: {{ $barColor }};"></div>
                                </div>
                            </div>
                        @endif

                        {{-- Expiry warning --}}
                        @if($isActive && $daysLeft > 0 && $daysLeft <= 30)
                            <div class="mb-4 rounded-xl bg-amber-50 border border-amber-100 px-4 py-2.5 flex items-center gap-2">
                                <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                                <p class="text-xs text-amber-700 font-medium">Lease expiring soon — consider requesting a renewal.</p>
                            </div>
                        @endif

                        {{-- Footer actions --}}
                        <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full {{ $lease->deposit_paid ? 'bg-emerald-400' : 'bg-amber-400' }}"></span>
                                <span class="text-xs text-slate-500">Deposit {{ $lease->deposit_paid ? 'paid' : 'unpaid' }}</span>
                            </div>
                            <a href="{{ route('tenant.leases.show', $lease) }}"
                                class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-600 hover:text-emerald-700 transition-colors">
                                View Details
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    @else
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-4"
                style="background: linear-gradient(135deg, #f1f5f9, #e2e8f0);">
                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <p class="text-sm font-semibold text-slate-600">No leases found</p>
            <p class="text-xs text-slate-400 mt-1">Your lease agreements will appear here once assigned.</p>
        </div>
    @endif

</x-tenant-layout>
