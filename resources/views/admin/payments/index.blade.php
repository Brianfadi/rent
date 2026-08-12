<x-admin-layout>
    <x-slot name="title">Payments</x-slot>

    @php
        $totalCollected = $payments->sum('amount');
        $completedCount = $payments->where('status', 'completed')->count();
        $methodIcons = [
            'cash'          => ['💵', 'bg-emerald-100 text-emerald-700'],
            'bank_transfer' => ['🏦', 'bg-blue-100 text-blue-700'],
            'mpesa'         => ['📱', 'bg-green-100 text-green-700'],
            'credit_card'   => ['💳', 'bg-violet-100 text-violet-700'],
            'check'         => ['📄', 'bg-amber-100 text-amber-700'],
            'other'         => ['💰', 'bg-gray-100 text-gray-600'],
        ];
    @endphp

    {{-- ── Hero Banner ──────────────────────────────────────────────── --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 via-teal-600 to-cyan-700 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-10 -right-10 w-56 h-56 rounded-full bg-white/10"></div>
        <div class="absolute top-3 right-44 w-14 h-14 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-8 -left-6 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full backdrop-blur-sm">Billing</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Payments</h1>
                <p class="text-emerald-100 text-sm mt-1">Track and manage all rent collections</p>
                <div class="flex items-center gap-6 mt-4">
                    <div>
                        <p class="text-3xl font-black text-white">{{ $payments->total() }}</p>
                        <p class="text-xs text-emerald-200 mt-0.5">Total Records</p>
                    </div>
                    <div class="w-px h-10 bg-white/30"></div>
                    <div>
                        <p class="text-3xl font-black text-white">KSH {{ number_format($payments->sum('amount')) }}</p>
                        <p class="text-xs text-emerald-200 mt-0.5">This Page Total</p>
                    </div>
                    <div class="w-px h-10 bg-white/30"></div>
                    <div>
                        <p class="text-3xl font-black text-white">{{ $completedCount }}</p>
                        <p class="text-xs text-emerald-200 mt-0.5">Completed</p>
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.payments.create') }}"
               class="inline-flex items-center gap-2 bg-white text-emerald-700 hover:bg-emerald-50 font-bold px-5 py-3 rounded-2xl shadow-lg hover:shadow-xl transition-all text-sm flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Record Payment
            </a>
        </div>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3.5 rounded-2xl mb-6 shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- ── Payment Method Summary Chips ─────────────────────────────── --}}
    @php
        $methodTotals = $payments->groupBy('payment_method')->map(fn($g) => ['count'=>$g->count(),'total'=>$g->sum('amount')]);
        $methodLabels = ['cash'=>'Cash','bank_transfer'=>'Bank Transfer','mpesa'=>'M-Pesa','credit_card'=>'Credit Card','check'=>'Cheque','other'=>'Other'];
    @endphp
    @if($methodTotals->count())
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
        @foreach($methodTotals as $method => $data)
            @php $cfg = $methodIcons[$method] ?? ['💰','bg-gray-100 text-gray-600']; @endphp
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-4 py-3 flex flex-col gap-1 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-2">
                    <span class="text-base">{{ $cfg[0] }}</span>
                    <span class="text-xs font-bold {{ $cfg[1] }} px-2 py-0.5 rounded-lg">{{ $methodLabels[$method] ?? ucfirst($method) }}</span>
                </div>
                <p class="text-lg font-black text-gray-800">{{ $data['count'] }}</p>
                <p class="text-xs text-gray-500 font-medium">KSH {{ number_format($data['total']) }}</p>
            </div>
        @endforeach
    </div>
    @endif

    {{-- ── Table Card ───────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/60">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-emerald-600 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <span class="text-sm font-bold text-gray-700">All Payments</span>
            </div>
            <span class="text-xs text-gray-400 font-medium">{{ $payments->total() }} records</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Receipt</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tenant</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Invoice</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Method</th>
                        <th class="px-4 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($payments as $payment)
                        @php
                            $tenantName = $payment->tenant?->full_name ?? $payment->invoice?->tenant?->full_name ?? '—';
                            $method     = $payment->payment_method ?? 'other';
                            $mCfg       = $methodIcons[$method] ?? ['💰','bg-gray-100 text-gray-600'];
                            $status     = $payment->status ?? 'completed';
                            $sCfg       = match($status) {
                                'completed' => ['bg-emerald-100 text-emerald-700', 'bg-emerald-500'],
                                'pending'   => ['bg-amber-100 text-amber-700',     'bg-amber-500'],
                                'failed'    => ['bg-red-100 text-red-700',         'bg-red-500'],
                                default     => ['bg-gray-100 text-gray-600',       'bg-gray-400'],
                            };
                        @endphp
                        <tr class="hover:bg-emerald-50/30 transition-colors group">

                            {{-- Receipt --}}
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.payments.show', $payment) }}"
                                   class="inline-flex items-center gap-2 group/link">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-100 to-teal-200 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <span class="text-sm font-bold text-gray-800 group-hover/link:text-emerald-700 transition-colors font-mono">
                                        {{ $payment->receipt_number ?? '#'.$payment->id }}
                                    </span>
                                </a>
                            </td>

                            {{-- Tenant --}}
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-indigo-100 to-purple-200 flex items-center justify-center flex-shrink-0">
                                        <span class="text-indigo-700 font-black text-xs">{{ strtoupper(substr($tenantName, 0, 1)) }}</span>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-700">{{ $tenantName }}</span>
                                </div>
                            </td>

                            {{-- Invoice --}}
                            <td class="px-4 py-4">
                                @if($payment->invoice)
                                    <a href="{{ route('admin.invoices.show', $payment->invoice) }}"
                                       class="inline-flex items-center px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-mono font-semibold hover:bg-indigo-100 transition-colors">
                                        {{ $payment->invoice->invoice_number }}
                                    </a>
                                @else
                                    <span class="text-gray-400 text-sm">—</span>
                                @endif
                            </td>

                            {{-- Amount --}}
                            <td class="px-4 py-4">
                                <p class="text-sm font-black text-gray-800">KSH {{ number_format($payment->amount) }}</p>
                                <p class="text-xs text-gray-400">{{ number_format($payment->amount, 2) }}</p>
                            </td>

                            {{-- Date --}}
                            <td class="px-4 py-4">
                                <p class="text-sm font-semibold text-gray-700">
                                    {{ ($payment->payment_date ?? $payment->created_at)->format('M d, Y') }}
                                </p>
                                <p class="text-xs text-gray-400">{{ ($payment->payment_date ?? $payment->created_at)->format('D') }}</p>
                            </td>

                            {{-- Method --}}
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-bold {{ $mCfg[1] }}">
                                    <span>{{ $mCfg[0] }}</span>
                                    {{ $methodLabels[$method] ?? ucfirst(str_replace('_',' ',$method)) }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $sCfg[0] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $sCfg[1] }}"></span>
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-1 opacity-60 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.payments.show', $payment) }}"
                                       class="p-1.5 rounded-lg text-gray-500 hover:text-emerald-600 hover:bg-emerald-50 transition-colors" title="View">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete receipt {{ $payment->receipt_number }}? This cannot be undone.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-gray-500 hover:text-red-600 hover:bg-red-50 transition-colors" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center">
                                        <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    </div>
                                    <p class="text-sm font-semibold text-gray-500">No payments recorded yet</p>
                                    <a href="{{ route('admin.payments.create') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-800">+ Record first payment</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $payments->links() }}</div>

</x-admin-layout>
