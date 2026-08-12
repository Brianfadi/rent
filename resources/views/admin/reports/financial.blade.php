<x-admin-layout>
    <x-slot name="title">Financial Report - {{ date('F', mktime(0, 0, 0, $month, 1)) }} {{ $year }}</x-slot>

    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" class="flex items-center gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Month</label>
                <select name="month" class="mt-1 block rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Year</label>
                <select name="year" class="mt-1 block rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    @foreach(range(date('Y'), date('Y') - 5) as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="mt-6 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-sm">Filter</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm font-medium text-gray-500">Total Revenue</p>
            <p class="text-3xl font-bold text-gray-900">KES {{ number_format($totalRevenue) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm font-medium text-gray-500">Total Outstanding</p>
            <p class="text-3xl font-bold text-red-600">KES {{ number_format($totalOutstanding) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm font-medium text-gray-500">Total Paid</p>
            <p class="text-3xl font-bold text-green-600">KES {{ number_format($totalPaid) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <h3 class="text-lg font-semibold">Payment Methods</h3>
            </div>
            <div class="p-4">
                @if($paymentsByMethod->count())
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500">
                                <th class="pb-2">Method</th>
                                <th class="pb-2">Total</th>
                                <th class="pb-2">Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($paymentsByMethod as $method)
                            <tr class="border-t">
                                <td class="py-2 capitalize">{{ $method->payment_method }}</td>
                                <td class="py-2">KES {{ number_format($method->total) }}</td>
                                <td class="py-2">{{ $method->count }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500">No payment data for this period</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <h3 class="text-lg font-semibold">Monthly Revenue ({{ $year }})</h3>
            </div>
            <div class="p-4">
                @if($monthlyRevenue->count())
                    @php $maxRevenue = $monthlyRevenue->max('total'); @endphp
                    <div class="flex items-end gap-2 h-48">
                        @foreach($monthlyRevenue as $mr)
                            @php $height = $maxRevenue > 0 ? ($mr->total / $maxRevenue) * 100 : 0; @endphp
                            <div class="flex-1 flex flex-col items-center">
                                <span class="text-xs text-gray-500 mb-1">KES {{ number_format($mr->total) }}</span>
                                <div class="w-full bg-indigo-500 rounded-t" style="height: {{ $height }}%"></div>
                                <span class="text-xs text-gray-500 mt-1">{{ date('M', mktime(0, 0, 0, $mr->month, 1)) }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">No revenue data for this year</p>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>
