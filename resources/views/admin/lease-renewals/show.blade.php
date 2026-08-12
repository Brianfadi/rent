<x-admin-layout title="Renewal Request Details">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <a href="{{ route('admin.lease-renewals.index') }}" class="text-indigo-600 hover:text-indigo-900 mr-4">&larr; Back</a>
                    <h1 class="text-2xl font-semibold text-gray-900">Renewal Request Details</h1>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Renewal Information</h2>
                        <dl class="grid grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm text-gray-500">Status</dt>
                                <dd class="mt-1">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'approved' => 'bg-green-100 text-green-800',
                                            'rejected' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $statusColors[$renewal->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($renewal->status) }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-500">Requested New End Date</dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $renewal->requested_new_end_date?->format('M d, Y') ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-500">Proposed Rent Amount</dt>
                                <dd class="text-sm font-medium text-gray-900">${{ number_format($renewal->proposed_rent_amount, 2) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-500">Current Lease End Date</dt>
                                <dd class="text-sm text-gray-900">{{ $renewal->lease?->end_date?->format('M d, Y') ?? '—' }}</dd>
                            </div>
                            @if ($renewal->notes)
                                <div class="col-span-2">
                                    <dt class="text-sm text-gray-500 mb-1">Tenant Notes</dt>
                                    <dd class="text-sm text-gray-900 whitespace-pre-wrap">{{ $renewal->notes }}</dd>
                                </div>
                            @endif
                            @if ($renewal->admin_notes)
                                <div class="col-span-2">
                                    <dt class="text-sm text-gray-500 mb-1">Admin Notes</dt>
                                    <dd class="text-sm text-gray-900 whitespace-pre-wrap">{{ $renewal->admin_notes }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    @if ($renewal->status === 'pending')
                        <div class="bg-white rounded-lg shadow p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Actions</h2>
                            <div class="grid grid-cols-2 gap-4">
                                <form action="{{ route('admin.lease-renewals.approve', $renewal) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700" onclick="return confirm('Approve this renewal request?')">
                                        Approve Renewal
                                    </button>
                                </form>
                                <form action="{{ route('admin.lease-renewals.reject', $renewal) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-1">Rejection Reason</label>
                                        <textarea name="admin_notes" id="admin_notes" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="Required notes for rejection..." required></textarea>
                                        @error('admin_notes')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700" onclick="return confirm('Reject this renewal request?')">
                                        Reject Renewal
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Tenant Information</h2>
                        @if ($renewal->tenant)
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm text-gray-500">Name</dt>
                                    <dd class="text-sm font-medium text-gray-900">{{ $renewal->tenant->full_name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm text-gray-500">Email</dt>
                                    <dd class="text-sm text-gray-900">{{ $renewal->tenant->email }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm text-gray-500">Phone</dt>
                                    <dd class="text-sm text-gray-900">{{ $renewal->tenant->phone ?? '—' }}</dd>
                                </div>
                            </dl>
                        @else
                            <p class="text-sm text-gray-500">Tenant not found.</p>
                        @endif
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Lease / Unit</h2>
                        @if ($renewal->lease)
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm text-gray-500">Property</dt>
                                    <dd class="text-sm font-medium text-gray-900">{{ $renewal->lease->unit?->property?->name ?? '—' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm text-gray-500">Unit</dt>
                                    <dd class="text-sm text-gray-900">{{ $renewal->lease->unit?->unit_number ?? '—' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm text-gray-500">Current Rent</dt>
                                    <dd class="text-sm text-gray-900">${{ number_format($renewal->lease->rent_amount, 2) }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm text-gray-500">Lease Term</dt>
                                    <dd class="text-sm text-gray-900">{{ $renewal->lease->start_date->format('M d, Y') }} — {{ $renewal->lease->end_date->format('M d, Y') }}</dd>
                                </div>
                            </dl>
                        @else
                            <p class="text-sm text-gray-500">Lease not found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
