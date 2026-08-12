<x-admin-layout>
    <x-slot name="title">Maintenance Request Details</x-slot>

    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">Request: {{ $maintenance->title }}</h2>
        <div class="space-x-2">
            <a href="{{ route('admin.maintenance.edit', $maintenance) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Edit Request</a>
            <a href="{{ route('admin.maintenance.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Back to Requests</a>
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
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Request Information</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <dt class="text-xs font-medium text-gray-500 uppercase">Title</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->title }}</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-xs font-medium text-gray-500 uppercase">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->description ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Priority</dt>
                        <dd class="mt-1">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if ($maintenance->priority === 'low') bg-blue-100 text-blue-800
                                @elseif ($maintenance->priority === 'medium') bg-yellow-100 text-yellow-800
                                @elseif ($maintenance->priority === 'high') bg-orange-100 text-orange-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($maintenance->priority) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Status</dt>
                        <dd class="mt-1">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if ($maintenance->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif ($maintenance->status === 'in_progress') bg-blue-100 text-blue-800
                                @elseif ($maintenance->status === 'completed') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst(str_replace('_', ' ', $maintenance->status)) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Assigned To</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->assignedStaff->name ?? 'Unassigned' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Cost</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->cost ? 'KES ' . number_format($maintenance->cost) : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Scheduled Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->scheduled_date ? $maintenance->scheduled_date->format('d/m/Y') : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Completed Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->completed_date ? $maintenance->completed_date->format('d/m/Y') : 'N/A' }}</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-xs font-medium text-gray-500 uppercase">Created At</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-xs font-medium text-gray-500 uppercase">Notes</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->notes ?? 'N/A' }}</dd>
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
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->unit->unit_number }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Property</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->unit->property->name }}</dd>
                    </div>
                </dl>
            </div>

            @if ($maintenance->tenant)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Tenant</h3>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->tenant->full_name ?? $maintenance->tenant->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Phone</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->tenant->phone ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->tenant->email ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>
            @endif

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Update</h3>
                <form action="{{ route('admin.maintenance.update', $maintenance) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-3">
                        <div>
                            <label for="status" class="block text-xs font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" id="status" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="pending" {{ $maintenance->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ $maintenance->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ $maintenance->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $maintenance->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
