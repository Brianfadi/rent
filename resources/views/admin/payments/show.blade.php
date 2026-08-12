<x-admin-layout>
    <x-slot name="title">Payment {{ $payment->receipt_number ?? '#'.$payment->id }}</x-slot>

    @php
        $status  = $payment->status ?? 'completed';
        $method  = $payment->payment_method ?? 'other';
        $heroCfg = match($status) {
            'completed' => 'from-emerald-600 via-teal-600 to-cyan-700',
            'pending'   => 'from-amber-500 via-orange-500 to-yellow-600',
            'failed'    => 'from-red-600 via-rose-600 to-pink-700',
            default     => 'from-gray-600 via-slate-600 to-gray-700',
        };
        $sCfg = match($status) {
            'completed' => 'bg-emerald-100 text-emerald-700',
            'pending'   => 'bg-amber-100 text-amber-700',
            'failed'    => 'bg-red-100 text-red-700',
            default     => 'bg-gray-100 text-gray-600',
        };
        $methodIcons = [
            'cash'          => ['💵','bg-emerald-100 text-emerald-700'],
            'bank_transfer' => ['🏦','bg-blue-100 text-blue-700'],
            'mpesa'         => ['📱','bg-green-100 text-green-700'],
            'credit_card'   => ['💳','bg-violet-100 text-violet-700'],
            'check'         => ['📄','bg-amber-100 text-amber-700'],
            'other'         => ['💰','bg-gray-100 text-gray-600'],
        ];
        $mCfg = $methodIcons[$method] ?? ['💰','bg-gray-100 text-gray-600'];
        $tenantName = $payment->tenant?->full_name ?? $payment->invoice?->tenant?->full_name ?? '—';
    @endphp

    {{-- ── Hero ────────────────────────────────────────────────────── --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $heroCfg }} px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-48 h-48 rounded-full bg-white/10"></div>
        <div class="absolute top-3 right-40 w-14 h-14 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-8 -left-6 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('admin.payments.index') }}"
                   class="inline-flex items-center gap-1.5 text-white/70 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Payments
                </a>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white font-mono">
                    {{ $payment->receipt_number ?? '#'.$payment->id }}
                </h1>
                <p class="text-white/80 text-sm mt-1">Payment receipt · {{ ($payment->payment_date ?? $payment->created_at)->format('M d, Y') }}</p>
                <div class="flex items-center gap-3 mt-3 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 bg-white/20 backdrop-blur-sm border border-white/30 text-white text-xs font-bold px-3 py-1.5 rounded-xl">
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                        {{ ucfirst($status) }}
                    </span>
                    <span class="bg-white/20 text-white text-xs font-bold px-3 py-1.5 rounded-xl">
                        {{ $mCfg[0] }} {{ ucwords(str_replace('_',' ',$method)) }}
                    </span>
                    <span class="bg-white/25 text-white text-sm font-black px-3 py-1.5 rounded-xl">
                        KSH {{ number_format($payment->amount, 2) }}
                    </span>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('admin.payments.create') }}"
                   class="inline-flex items-center gap-2 bg-white text-emerald-700 hover:bg-emerald-50 font-bold px-4 py-2.5 rounded-xl shadow-md transition-all text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    New Payment
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Details (2/3) --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Amount highlight card --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 shadow-md">
                    <p class="text-emerald-100 text-xs font-bold uppercase tracking-wide mb-1">Amount Paid</p>
                    <p class="text-4xl font-black text-white">KSH {{ number_format($payment->amount, 2) }}</p>
                    <p class="text-emerald-200 text-xs mt-2">{{ ($payment->payment_date ?? $payment->created_at)->format('l, F j, Y') }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex flex-col justify-between">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Status</p>
                    <div>
                        <span class="inline-flex items-center gap-2 text-sm font-bold px-3 py-2 rounded-xl {{ $sCfg }}">
                            @if($status === 'completed')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            @elseif($status === 'pending')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            @endif
                            {{ ucfirst($status) }}
                        </span>
                        <p class="text-xs text-gray-400 mt-2">Recorded {{ $payment->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            {{-- Payment Details card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-emerald-50 to-teal-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Payment Details</h3>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @php
                        $details = [
                            'Receipt Number'   => $payment->receipt_number ?? '—',
                            'Transaction ID'   => $payment->transaction_id ?? '—',
                            'Reference Number' => $payment->reference_number ?? '—',
                            'Payment Date'     => ($payment->payment_date ?? $payment->created_at)->format('M d, Y'),
                            'Recorded At'      => $payment->created_at->format('M d, Y g:i A'),
                        ];
                    @endphp
                    @foreach($details as $label => $value)
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">{{ $label }}</p>
                            <p class="text-sm font-semibold text-gray-800 font-mono">{{ $value }}</p>
                        </div>
                    @endforeach
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Payment Method</p>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-bold {{ $mCfg[1] }}">
                            {{ $mCfg[0] }} {{ ucwords(str_replace('_',' ',$method)) }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Notes --}}
            @if($payment->notes)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-amber-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Notes</h3>
                </div>
                <div class="p-6">
                    <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $payment->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        {{-- Right sidebar (1/3) --}}
        <div class="space-y-6">

            {{-- Tenant --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-purple-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Tenant</h3>
                </div>
                <div class="p-5">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-violet-100 to-purple-200 flex items-center justify-center flex-shrink-0">
                            <span class="text-violet-700 font-black text-base">{{ strtoupper(substr($tenantName, 0, 1)) }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-800">{{ $tenantName }}</p>
                            <p class="text-xs text-gray-400">Tenant</p>
                        </div>
                    </div>
                    @if($payment->tenant)
                        <a href="{{ route('admin.tenants.show', $payment->tenant) }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-violet-50 text-violet-700 hover:bg-violet-100 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            View Tenant Profile
                        </a>
                    @endif
                </div>
            </div>

            {{-- Invoice --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-indigo-50 to-blue-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Invoice</h3>
                </div>
                <div class="p-5">
                    @if($payment->invoice)
                        <div class="space-y-2 mb-3">
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Invoice #</p>
                                <span class="font-mono text-sm font-bold text-indigo-700">{{ $payment->invoice->invoice_number }}</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Total Amount</p>
                                <p class="text-sm font-bold text-gray-800">KSH {{ number_format($payment->invoice->total_amount ?? $payment->invoice->amount ?? 0, 2) }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Invoice Status</p>
                                @php
                                    $is = $payment->invoice->status ?? 'pending';
                                    $iCfg = ['paid'=>'bg-emerald-100 text-emerald-700','pending'=>'bg-amber-100 text-amber-700','overdue'=>'bg-red-100 text-red-700'];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $iCfg[$is] ?? 'bg-gray-100 text-gray-600' }}">{{ ucfirst($is) }}</span>
                            </div>
                        </div>
                        <a href="{{ route('admin.invoices.show', $payment->invoice) }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 transition-colors">
                            View Invoice
                        </a>
                    @else
                        <p class="text-sm text-gray-400 text-center py-4">No invoice linked</p>
                    @endif
                </div>
            </div>

            {{-- Danger zone --}}
            <div class="bg-white rounded-2xl shadow-sm border border-red-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-red-100 bg-red-50">
                    <p class="text-sm font-bold text-red-700">Danger Zone</p>
                </div>
                <div class="p-5">
                    <p class="text-xs text-gray-500 mb-3">Deleting a payment is permanent and cannot be undone.</p>
                    <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST"
                          onsubmit="return confirm('Delete receipt {{ $payment->receipt_number }}? This cannot be undone.')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Delete Payment
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

</x-admin-layout>
