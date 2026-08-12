<x-tenant-layout>
    <x-slot name="title">Move-Out Requests</x-slot>

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Move-Out Request Status</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date Requested</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Admin Notes</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deposit Info</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($requests as $request)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $request->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full font-medium
                                @if($request->status === 'approved') bg-green-100 text-green-700
                                @elseif($request->status === 'rejected') bg-red-100 text-red-700
                                @elseif($request->status === 'completed') bg-gray-100 text-gray-700
                                @else bg-yellow-100 text-yellow-700 @endif">
                                {{ ucfirst($request->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 max-w-xs whitespace-pre-wrap">{{ $request->admin_notes ?? '—' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            @if($request->deposit_amount)
                                <p>KES {{ number_format($request->deposit_amount) }}</p>
                                <p class="text-xs text-gray-400">{{ $request->deposit_status ?? 'Pending' }}</p>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500">No move-out requests found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-tenant-layout>
