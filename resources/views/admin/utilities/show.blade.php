<x-admin-layout>
    <x-slot name="title">Utility Bill Details</x-slot>

    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">Utility Bill</h2>
        <div class="space-x-2">
            <a href="{{ route('admin.utilities.edit', $utility) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Edit Bill</a>
            <a href="{{ route('admin.utilities.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Back to Bills</a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Bill Information</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Type</dt>
                        <dd class="mt-1">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if ($utility->type === 'water') bg-blue-100 text-blue-800
                                @elseif ($utility->type === 'electricity') bg-yellow-100 text-yellow-800
                                @elseif ($utility->type === 'gas') bg-orange-100 text-orange-800
                                @elseif ($utility->type === 'internet') bg-purple-100 text-purple-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($utility->type) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Status</dt>
                        <dd class="mt-1">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if ($utility->status === 'paid') bg-green-100 text-green-800
                                @elseif ($utility->status === 'pending') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($utility->status) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Amount</dt>
                        <dd class="mt-1 text-sm text-gray-900">KES {{ number_format($utility->amount, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Bill Period</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $utility->bill_period }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Due Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $utility->due_date ? $utility->due_date->format('d/m/Y') : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Created At</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $utility->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-xs font-medium text-gray-500 uppercase">Notes</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $utility->notes ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Unit</h3>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Unit Number</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $utility->unit->unit_number ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Property</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $utility->unit->property->name ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>

            @if ($utility->tenant)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Tenant</h3>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $utility->tenant->full_name ?? $utility->tenant->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Phone</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $utility->tenant->phone ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $utility->tenant->email ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>
            @endif
        </div>
    </div>
</x-admin-layout>
