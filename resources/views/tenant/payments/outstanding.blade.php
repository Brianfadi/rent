<x-tenant-layout>
    <x-slot name="title">Outstanding Payments</x-slot>

    @php
        $totalOutstanding = $invoices->sum('total_amount');
        $totalPenalties = $invoices->sum('penalties');
        $grandTotal = $totalOutstanding + $totalPenalties;
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <p class="text-sm text-gray-500">Total Outstanding</p>
            <p class="text-2xl font-bold text-gray-900">KES {{ number_format($totalOutstanding) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <p class="text-sm text-gray-500">Total Penalties</p>
            <p class="text-2xl font-bold text-red-600">KES {{ number_format($totalPenalties) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <p class="text-sm text-gray-500">Grand Total Due</p>
            <p class="text-2xl font-bold text-emerald-600">KES {{ number_format($grandTotal) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800">Unpaid Invoices</h2>
        </div>

        @if($invoices->count())
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-sm text-gray-500 border-b border-gray-100">
                            <th class="px-6 py-3 font-medium">Invoice #</th>
                            <th class="px-6 py-3 font-medium">Due Date</th>
                            <th class="px-6 py-3 font-medium">Amount</th>
                            <th class="px-6 py-3 font-medium">Penalties</th>
                            <th class="px-6 py-3 font-medium">Total</th>
                            <th class="px-6 py-3 font-medium">Status</th>
                            <th class="px-6 py-3 font-medium"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($invoices as $invoice)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $invoice->invoice_number }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $invoice->due_date->format('d M Y') }}
                                    @if($invoice->due_date->isPast())
                                        <span class="text-xs text-red-500 ml-1">(Overdue)</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    KES {{ number_format($invoice->total_amount) }}
                                </td>
                                <td class="px-6 py-4 text-sm {{ $invoice->penalties > 0 ? 'text-red-600 font-medium' : 'text-gray-500' }}">
                                    KES {{ number_format($invoice->penalties ?? 0) }}
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-900">
                                    KES {{ number_format($invoice->total_amount + ($invoice->penalties ?? 0)) }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs px-2 py-1 rounded {{ $invoice->status === 'overdue' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ ucfirst($invoice->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('tenant.payments.make') }}"
                                        class="px-3 py-1.5 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition-colors">
                                        Pay Now
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6 text-center">
                <svg class="w-12 h-12 text-emerald-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-gray-500 text-sm">All invoices are paid. No outstanding balance.</p>
            </div>
        @endif
    </div>
</x-tenant-layout>
