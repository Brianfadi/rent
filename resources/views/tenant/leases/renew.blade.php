<x-tenant-layout>
    <x-slot name="title">Renew Lease</x-slot>

    <div class="mb-6">
        <a href="{{ route('tenant.leases.index') }}" class="text-emerald-600 hover:text-emerald-800 text-sm">&larr; Back to Leases</a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Renew Lease</h1>
    </div>

    @if($activeLease)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Current Lease</h2>
            <dl class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <dt class="text-sm text-gray-500">Start Date</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $activeLease->start_date->format('M d, Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">End Date</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $activeLease->end_date->format('M d, Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Current Rent</dt>
                    <dd class="text-sm font-medium text-gray-900">KES {{ number_format($activeLease->rent_amount) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="px-3 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-700">Active</span>
                    </dd>
                </div>
            </dl>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Request Renewal</h2>
        <form method="POST" action="{{ route('tenant.leases.renew.submit') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="requested_new_end_date" class="block text-sm font-medium text-gray-700 mb-1">Proposed New End Date</label>
                    <input type="date" name="requested_new_end_date" id="requested_new_end_date" value="{{ old('requested_new_end_date') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    @error('requested_new_end_date')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="proposed_rent_amount" class="block text-sm font-medium text-gray-700 mb-1">Proposed Rent Amount (KES)</label>
                    <input type="number" name="proposed_rent_amount" id="proposed_rent_amount" value="{{ old('proposed_rent_amount', $activeLease?->rent_amount) }}" step="0.01"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    @error('proposed_rent_amount')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" id="notes" rows="4" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                    Submit Renewal Request
                </button>
            </div>
        </form>
    </div>

    @if($tenant->leaseRenewalRequests->count())
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">My Renewal Requests</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Request Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Proposed End Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Proposed Rent</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($tenant->leaseRenewalRequests as $request)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $request->created_at->format('M d, Y') }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ \Carbon\Carbon::parse($request->requested_new_end_date)->format('M d, Y') }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">KES {{ number_format($request->proposed_rent_amount) }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $renewalStatusClasses = [
                                            'pending' => 'bg-yellow-100 text-yellow-700',
                                            'approved' => 'bg-emerald-100 text-emerald-700',
                                            'rejected' => 'bg-red-100 text-red-700',
                                        ];
                                    @endphp
                                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $renewalStatusClasses[$request->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-tenant-layout>
