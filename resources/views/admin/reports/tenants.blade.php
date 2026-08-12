<x-admin-layout>
    <x-slot name="title">Tenant Report</x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm font-medium text-gray-500">Total Tenants</p>
            <p class="text-3xl font-bold text-gray-900">{{ $totalTenants }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm font-medium text-gray-500">Active Leases</p>
            <p class="text-3xl font-bold text-green-600">{{ $activeLeases }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm font-medium text-gray-500">Total Rent Collected</p>
            <p class="text-3xl font-bold text-indigo-600">KES {{ number_format($totalRentCollected) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b">
            <h3 class="text-lg font-semibold">All Tenants</h3>
        </div>
        <div class="p-4">
            @if($tenants->count())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500">
                                <th class="pb-2">Name</th>
                                <th class="pb-2">Email</th>
                                <th class="pb-2">Phone</th>
                                <th class="pb-2">Leases</th>
                                <th class="pb-2">Payments</th>
                                <th class="pb-2">Total Invoices</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tenants as $tenant)
                            <tr class="border-t">
                                <td class="py-2 font-medium text-gray-900">{{ $tenant->full_name ?? $tenant->name }}</td>
                                <td class="py-2">{{ $tenant->email }}</td>
                                <td class="py-2">{{ $tenant->phone ?? 'N/A' }}</td>
                                <td class="py-2">{{ $tenant->leases_count }}</td>
                                <td class="py-2">{{ $tenant->payments_count }}</td>
                                <td class="py-2">KES {{ number_format($tenant->total_invoices ?? 0) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500">No tenants found</p>
            @endif
        </div>
    </div>
</x-admin-layout>
