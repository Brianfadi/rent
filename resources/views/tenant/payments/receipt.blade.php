<x-tenant-layout>
    <x-slot name="title">Receipt - {{ $payment->receipt_number }}</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8" id="receipt">
            <div class="text-center border-b border-gray-200 pb-6 mb-6">
                <h2 class="text-2xl font-bold text-gray-800">{{ config('app.name', 'Rent Management') }}</h2>
                <p class="text-sm text-gray-500">Payment Receipt</p>
            </div>

            <div class="flex justify-between mb-6">
                <div>
                    <p class="text-sm text-gray-500">Receipt #</p>
                    <p class="text-base font-semibold text-gray-800">{{ $payment->receipt_number ?? 'N/A' }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Date</p>
                    <p class="text-base font-semibold text-gray-800">{{ $payment->payment_date->format('d M Y') }}</p>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-4 mb-6">
                <h3 class="text-sm font-medium text-gray-500 mb-2">Tenant Information</h3>
                <p class="text-base font-semibold text-gray-800">{{ $payment->tenant?->name ?? $payment->invoice?->tenant?->name ?? 'N/A' }}</p>
                <p class="text-sm text-gray-600">{{ $payment->invoice?->lease?->unit?->unit_number ?? '' }} - {{ $payment->invoice?->lease?->unit?->property?->name ?? '' }}</p>
            </div>

            <table class="w-full mb-6">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-2 text-sm font-medium text-gray-500">Description</th>
                        <th class="text-right py-2 text-sm font-medium text-gray-500">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="py-3 text-sm text-gray-800">
                            Invoice: {{ $payment->invoice?->invoice_number ?? 'N/A' }}
                            @if($payment->invoice?->description)
                                <br><span class="text-gray-500">{{ $payment->invoice->description }}</span>
                            @endif
                        </td>
                        <td class="py-3 text-sm text-right font-medium text-gray-800">KES {{ number_format($payment->amount, 2) }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="border-t border-gray-200">
                        <td class="py-3 text-base font-bold text-gray-800">Total Paid</td>
                        <td class="py-3 text-base font-bold text-right text-emerald-600">KES {{ number_format($payment->amount, 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            <div class="grid grid-cols-2 gap-4 border-t border-gray-200 pt-4 mb-6">
                <div>
                    <p class="text-sm text-gray-500">Payment Method</p>
                    <p class="text-sm font-semibold text-gray-800 capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Transaction ID</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $payment->transaction_id ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="text-xs px-2 py-1 rounded {{ $payment->status === 'completed' ? 'bg-green-100 text-green-700' : ($payment->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                        {{ ucfirst($payment->status) }}
                    </span>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-6 text-center">
                <p class="text-xs text-gray-400">Thank you for your payment. This receipt serves as an official record of your transaction.</p>
            </div>
        </div>

        <div class="flex justify-center mt-6">
            <button onclick="window.print()"
                class="px-6 py-2.5 bg-emerald-600 text-white font-medium rounded-lg hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition-colors">
                Print Receipt
            </button>
        </div>
    </div>
</x-tenant-layout>
