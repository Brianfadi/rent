<x-tenant-layout>
    <x-slot name="title">Documents Center</x-slot>

    <div class="space-y-8">
        <!-- Lease Documents -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Lease Documents</h3>
            </div>
            <div class="p-6">
                @forelse($tenant->leases as $lease)
                    <div class="flex items-center justify-between py-3 border-b last:border-0">
                        <div>
                            <p class="text-sm font-medium text-gray-900">Lease #{{ $lease->lease_number ?? $lease->id }}</p>
                            <p class="text-xs text-gray-500">{{ $lease->start_date->format('d M Y') }} - {{ $lease->end_date->format('d M Y') }}</p>
                        </div>
                        <a href="{{ route('tenant.documents.download.lease', $lease) }}" class="inline-flex items-center gap-1 text-sm text-emerald-600 hover:text-emerald-800">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Download
                        </a>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">No lease documents available.</p>
                @endforelse
            </div>
        </div>

        <!-- Payment Receipts -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Payment Receipts</h3>
            </div>
            <div class="p-6">
                @forelse($tenant->payments->sortByDesc('payment_date')->take(10) as $payment)
                    <div class="flex items-center justify-between py-3 border-b last:border-0">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $payment->receipt_number ?? 'Receipt #' . $payment->id }}</p>
                            <p class="text-xs text-gray-500">{{ $payment->payment_date->format('d M Y') }} - KES {{ number_format($payment->amount) }}</p>
                        </div>
                        <a href="{{ route('tenant.documents.download.receipt', $payment) }}" class="inline-flex items-center gap-1 text-sm text-emerald-600 hover:text-emerald-800">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Receipt
                        </a>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">No payment receipts available.</p>
                @endforelse
            </div>
        </div>

        <!-- Notices -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Notices</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-500 text-sm">No notices at this time.</p>
            </div>
        </div>
    </div>
</x-tenant-layout>
