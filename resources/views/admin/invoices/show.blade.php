<x-admin-layout title="Invoice Details">
    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Top Bar --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 no-print">
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.invoices.index') }}"
                       class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-indigo-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to Invoices
                    </a>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.invoices.edit', $invoice) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 text-white text-sm font-semibold rounded-xl hover:bg-amber-600 transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </a>
                    <button onclick="window.print()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-gray-700 text-white text-sm font-semibold rounded-xl hover:bg-gray-800 transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Print
                    </button>
                </div>
            </div>

            <div class="print-area space-y-6">

                {{-- Invoice Header Card --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    {{-- Gradient Banner --}}
                    <div class="h-2 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>

                    <div class="p-6 sm:p-8">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-8">
                            <div>
                                <div class="flex items-center gap-3 mb-1">
                                    <div class="p-2 bg-indigo-100 rounded-xl">
                                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h1 class="text-xl font-bold text-gray-900">INVOICE</h1>
                                        <p class="text-sm text-indigo-600 font-semibold">{{ $invoice->invoice_number }}</p>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-500 mt-2">Issued on {{ $invoice->created_at->format('M d, Y') }}</p>
                            </div>
                            <div class="text-right">
                                @if ($invoice->status === 'paid')
                                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 text-sm font-bold bg-emerald-100 text-emerald-800 rounded-full border border-emerald-200">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> PAID
                                    </span>
                                @elseif ($invoice->status === 'pending')
                                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 text-sm font-bold bg-amber-100 text-amber-800 rounded-full border border-amber-200">
                                        <span class="w-2 h-2 rounded-full bg-amber-500"></span> PENDING
                                    </span>
                                @elseif ($invoice->status === 'overdue')
                                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 text-sm font-bold bg-red-100 text-red-800 rounded-full border border-red-200">
                                        <span class="w-2 h-2 rounded-full bg-red-500"></span> OVERDUE
                                    </span>
                                @elseif ($invoice->status === 'cancelled')
                                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 text-sm font-bold bg-gray-100 text-gray-600 rounded-full border border-gray-200">
                                        <span class="w-2 h-2 rounded-full bg-gray-400"></span> CANCELLED
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 text-sm font-bold bg-gray-100 text-gray-800 rounded-full border border-gray-200">
                                        {{ strtoupper($invoice->status) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Info Grid --}}
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Tenant</p>
                                <p class="text-sm font-semibold text-gray-900">{{ $invoice->tenant?->full_name ?? '—' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Unit</p>
                                <p class="text-sm font-semibold text-gray-900">{{ $invoice->unit?->unit_number ?? ($invoice->lease?->unit?->unit_number ?? '—') }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Due Date</p>
                                <p class="text-sm font-semibold {{ ($invoice->due_date?->isPast() && $invoice->status !== 'paid') ? 'text-red-600' : 'text-gray-900' }}">
                                    {{ $invoice->due_date?->format('M d, Y') ?? '—' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Period Start</p>
                                <p class="text-sm font-semibold text-gray-900">{{ $invoice->period_start?->format('M d, Y') ?? '—' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Period End</p>
                                <p class="text-sm font-semibold text-gray-900">{{ $invoice->period_end?->format('M d, Y') ?? '—' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Created</p>
                                <p class="text-sm font-semibold text-gray-900">{{ $invoice->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Amount Breakdown --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <h2 class="text-sm font-bold text-gray-700 uppercase tracking-wide">Amount Breakdown</h2>
                    </div>
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount (KSH)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <tr class="hover:bg-gray-50/50">
                                <td class="px-6 py-4 text-sm text-gray-700 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-indigo-400 flex-shrink-0"></span>
                                    Rent Amount
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900 text-right">KSH {{ number_format($invoice->amount, 2) }}</td>
                            </tr>
                            @if (($invoice->late_penalty ?? 0) > 0)
                                <tr class="hover:bg-gray-50/50">
                                    <td class="px-6 py-4 text-sm text-gray-700 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-red-400 flex-shrink-0"></span>
                                        Late Penalty
                                    </td>
                                    <td class="px-6 py-4 text-sm font-semibold text-red-600 text-right">KSH {{ number_format($invoice->late_penalty, 2) }}</td>
                                </tr>
                            @endif
                        </tbody>
                        <tfoot>
                            <tr class="bg-indigo-50 border-t-2 border-indigo-100">
                                <td class="px-6 py-4 text-sm font-bold text-indigo-900">Total Due</td>
                                <td class="px-6 py-4 text-lg font-extrabold text-indigo-700 text-right">
                                    KSH {{ number_format($invoice->total_amount ?? ($invoice->amount + ($invoice->late_penalty ?? 0)), 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Notes --}}
                @if ($invoice->notes)
                    <div class="bg-amber-50 rounded-2xl border border-amber-100 shadow-sm p-6">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <h2 class="text-sm font-bold text-amber-800 uppercase tracking-wide">Notes</h2>
                        </div>
                        <p class="text-sm text-amber-900 whitespace-pre-wrap leading-relaxed">{{ $invoice->notes }}</p>
                    </div>
                @endif

                {{-- Payments Applied --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            <h2 class="text-sm font-bold text-gray-700 uppercase tracking-wide">Payments Applied</h2>
                        </div>
                        @if ($invoice->payments->count())
                            <span class="px-2.5 py-0.5 text-xs font-semibold bg-indigo-100 text-indigo-700 rounded-full">{{ $invoice->payments->count() }} payment(s)</span>
                        @endif
                    </div>

                    @if ($invoice->payments->count())
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Receipt #</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Method</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($invoice->payments as $payment)
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $payment->receipt_number ?? $payment->id }}</td>
                                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">KSH {{ number_format($payment->amount, 2) }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-600">{{ $payment->payment_date?->format('M d, Y') ?? $payment->created_at->format('M d, Y') }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-600 capitalize">{{ $payment->payment_method ?? '—' }}</td>
                                            <td class="px-6 py-4">
                                                @if ($payment->status === 'paid')
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold bg-emerald-100 text-emerald-800 rounded-full">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Paid
                                                    </span>
                                                @elseif ($payment->status === 'pending')
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold bg-amber-100 text-amber-800 rounded-full">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Pending
                                                    </span>
                                                @elseif ($payment->status === 'failed')
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold bg-red-100 text-red-800 rounded-full">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Failed
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold bg-gray-100 text-gray-700 rounded-full">
                                                        {{ ucfirst($payment->status) }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="flex flex-col items-center gap-2 py-12 text-gray-400">
                            <svg class="w-10 h-10 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            <p class="text-sm font-medium">No payments applied to this invoice</p>
                        </div>
                    @endif
                </div>

            </div>{{-- end print-area --}}
        </div>
    </div>

    <style>
        @@media print {
            body * { visibility: hidden; }
            .print-area, .print-area * { visibility: visible; }
            .print-area { position: absolute; left: 0; top: 0; width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</x-admin-layout>
