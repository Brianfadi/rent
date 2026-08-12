<x-tenant-layout>
    <x-slot name="title">Utility Bills</x-slot>

    @php
        $totalUnpaid = $utilities->where('status', '!=', 'paid')->sum('amount');
    @endphp

    @if($totalUnpaid > 0)
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                <div>
                    <p class="text-sm font-medium text-red-800">Total Unpaid Balance</p>
                    <p class="text-lg font-bold text-red-600">KES {{ number_format($totalUnpaid) }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bill Period</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($utilities as $utility)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full font-medium
                                @if($utility->type === 'water') bg-blue-100 text-blue-700
                                @elseif($utility->type === 'electricity') bg-yellow-100 text-yellow-700
                                @elseif($utility->type === 'internet') bg-purple-100 text-purple-700
                                @else bg-gray-100 text-gray-700 @endif">
                                {{ ucfirst($utility->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">KES {{ number_format($utility->amount) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $utility->bill_period ?? $utility->period }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $utility->due_date ? \Carbon\Carbon::parse($utility->due_date)->format('d M Y') : 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full font-medium
                                @if($utility->status === 'paid') bg-green-100 text-green-700
                                @elseif($utility->status === 'overdue') bg-red-100 text-red-700
                                @elseif($utility->status === 'pending') bg-yellow-100 text-yellow-700
                                @else bg-gray-100 text-gray-700 @endif">
                                {{ ucfirst($utility->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500">No utility bills found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-tenant-layout>
