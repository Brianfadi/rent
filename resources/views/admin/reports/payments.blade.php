<x-admin-layout>
    <x-slot name="title">Payment Report - {{ $year }}</x-slot>

    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" class="flex items-center gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Year</label>
                <select name="year" onchange="this.form.submit()" class="mt-1 block rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    @foreach(range(date('Y'), date('Y') - 5) as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <noscript><button type="submit" class="mt-6 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-sm">Filter</button></noscript>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <p class="text-sm font-medium text-gray-500">Total Collected ({{ $year }})</p>
        <p class="text-3xl font-bold text-green-600">KES {{ number_format($totalCollected) }}</p>
    </div>

    @if($methodBreakdown->count())
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <div class="p-4 border-b -mx-6 -mt-6 mb-4">
                <h3 class="text-lg font-semibold">Payment Method Breakdown</h3>
            </div>
            @php $maxMethodTotal = $methodBreakdown->max('total'); @endphp
            @foreach($methodBreakdown as $method)
                @php $pct = $totalCollected > 0 ? ($method->total / $totalCollected) * 100 : 0; @endphp
                <div class="mb-4">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="capitalize font-medium text-gray-700">{{ $method->payment_method }}</span>
                        <span class="text-gray-500">KES {{ number_format($method->total) }} ({{ number_format($pct, 1) }}%)</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        <div class="bg-indigo-500 h-4 rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b">
            <h3 class="text-lg font-semibold">Payments ({{ $year }})</h3>
        </div>
        <div class="p-4">
            @if($payments->count())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500">
                                <th class="pb-2">Receipt #</th>
                                <th class="pb-2">Tenant</th>
                                <th class="pb-2">Invoice</th>
                                <th class="pb-2">Amount</th>
                                <th class="pb-2">Method</th>
                                <th class="pb-2">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                            <tr class="border-t">
                                <td class="py-2 font-medium text-gray-900">{{ $payment->receipt_number ?? $payment->id }}</td>
                                <td class="py-2">{{ $payment->tenant->full_name ?? $payment->tenant->name ?? 'N/A' }}</td>
                                <td class="py-2">{{ $payment->invoice->invoice_number ?? 'N/A' }}</td>
                                <td class="py-2">KES {{ number_format($payment->amount) }}</td>
                                <td class="py-2 capitalize">{{ $payment->payment_method }}</td>
                                <td class="py-2">{{ $payment->payment_date->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500">No payments found for {{ $year }}</p>
            @endif
        </div>
    </div>
</x-admin-layout>
