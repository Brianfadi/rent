<x-tenant-layout>
    <x-slot name="title">Payment History</x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-800">Payment History</h2>
            <a href="{{ route('tenant.payments.make') }}"
                class="px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition-colors">
                Make Payment
            </a>
        </div>

        @if($payments->count())
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-sm text-gray-500 border-b border-gray-100">
                            <th class="px-6 py-3 font-medium">Receipt</th>
                            <th class="px-6 py-3 font-medium">Invoice</th>
                            <th class="px-6 py-3 font-medium">Amount</th>
                            <th class="px-6 py-3 font-medium">Date</th>
                            <th class="px-6 py-3 font-medium">Method</th>
                            <th class="px-6 py-3 font-medium">Status</th>
                            <th class="px-6 py-3 font-medium"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($payments as $payment)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $payment->receipt_number ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $payment->invoice?->invoice_number ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    KES {{ number_format($payment->amount) }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $payment->payment_date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <span class="capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs px-2 py-1 rounded {{ $payment->status === 'completed' ? 'bg-green-100 text-green-700' : ($payment->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : ($payment->status === 'failed' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700')) }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ route('tenant.payments.receipt', $payment) }}"
                                        class="text-emerald-600 hover:text-emerald-800 font-medium">
                                        View Receipt
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-6">
                {{ $payments->links() }}
            </div>
        @else
            <div class="p-6 text-center">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-gray-500 text-sm">No payments found.</p>
                <a href="{{ route('tenant.payments.make') }}" class="text-emerald-600 hover:underline text-sm font-medium mt-1 inline-block">
                    Make your first payment
                </a>
            </div>
        @endif
    </div>
</x-tenant-layout>
