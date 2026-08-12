<x-admin-layout title="Expense Reports">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900">Expense Reports</h1>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-sm text-gray-500">This Month</p>
                    <p class="text-2xl font-bold text-gray-900">${{ number_format($totalThisMonth, 2) }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-sm text-gray-500">This Year</p>
                    <p class="text-2xl font-bold text-gray-900">${{ number_format($totalThisYear, 2) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">By Category</h2>
                    @if ($byCategory->count())
                        @php $maxCategory = $byCategory->max('total') ?: 1; @endphp
                        <div class="space-y-3">
                            @foreach ($byCategory as $cat)
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span class="text-gray-700">{{ $cat->name }}</span>
                                        <span class="font-medium text-gray-900">${{ number_format($cat->total ?? 0, 2) }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-indigo-500 h-2 rounded-full" style="width: {{ (($cat->total ?? 0) / $maxCategory) * 100 }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500">No expenses recorded this year.</p>
                    @endif
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Monthly Expenses (Last 6 Months)</h2>
                    @if (count($monthlyLabels) && max($monthlyAmounts) > 0)
                        @php $maxMonthly = max($monthlyAmounts); @endphp
                        <div class="flex items-end gap-3 h-48">
                            @foreach ($monthlyLabels as $i => $label)
                                <div class="flex-1 flex flex-col items-center justify-end h-full">
                                    <span class="text-xs font-medium text-gray-700 mb-1">${{ number_format($monthlyAmounts[$i], 0) }}</span>
                                    <div class="w-full bg-indigo-500 rounded-t-md" style="height: {{ ($monthlyAmounts[$i] / $maxMonthly) * 100 }}%; min-height: 4px;"></div>
                                    <span class="text-xs text-gray-500 mt-1 truncate w-full text-center">{{ $label }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500">No expense data available.</p>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">By Property (This Year)</h2>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Property</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total Expenses</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($byProperty as $prop)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $prop->property?->name ?? 'Unknown Property' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right font-medium">
                                    ${{ number_format($prop->total, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-6 py-12 text-center text-sm text-gray-500">No expenses recorded this year.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
