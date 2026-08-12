<x-admin-layout>
    <x-slot name="title">Reports</x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <a href="{{ route('admin.reports.financial') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition block">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg font-semibold text-gray-900">Financial Report</p>
                    <p class="text-sm text-gray-500 mt-1">Revenue, payments, and outstanding balances</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.reports.occupancy') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition block">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg font-semibold text-gray-900">Occupancy Report</p>
                    <p class="text-sm text-gray-500 mt-1">Unit occupancy rates and property breakdown</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.reports.tenants') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition block">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg font-semibold text-gray-900">Tenant Report</p>
                    <p class="text-sm text-gray-500 mt-1">Tenant statistics and lease information</p>
                </div>
                <div class="bg-indigo-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.reports.payments') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition block">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg font-semibold text-gray-900">Payment Report</p>
                    <p class="text-sm text-gray-500 mt-1">Payment methods and collection details</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
            </div>
        </a>
    </div>
</x-admin-layout>
