<x-tenant-layout>
    <x-slot name="title">Dashboard</x-slot>

    @php
        $lease = $activeLease;
        $unit = $lease?->unit;
        $property = $unit?->property;
        $daysLeft = $lease ? now()->diffInDays($lease->end_date, false) : 0;
    @endphp

    <!-- Welcome -->
    <div class="bg-gradient-to-r from-emerald-600 to-emerald-800 rounded-xl p-6 mb-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Welcome, {{ $tenant->first_name }}!</h2>
                <p class="text-emerald-100 mt-1">{{ $property?->name ?? 'No property assigned' }} - {{ $unit?->unit_number ?? '' }}</p>
            </div>
            @if($lease)
                <div class="text-right">
                    <p class="text-emerald-200 text-sm">Lease Expires</p>
                    <p class="text-2xl font-bold {{ $daysLeft < 30 ? 'text-yellow-300' : '' }}">{{ $daysLeft }} days</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <p class="text-sm text-gray-500">Monthly Rent</p>
            <p class="text-2xl font-bold text-gray-900">KES {{ number_format($lease?->rent_amount ?? 0) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <p class="text-sm text-gray-500">Outstanding Balance</p>
            <p class="text-2xl font-bold {{ $totalDue > 0 ? 'text-red-600' : 'text-green-600' }}">KES {{ number_format($totalDue) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <p class="text-sm text-gray-500">Next Payment Due</p>
            <p class="text-2xl font-bold text-gray-900">
                @php $nextDue = $invoices->first()?->due_date; @endphp
                {{ $nextDue ? $nextDue->format('d M Y') : 'N/A' }}
            </p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <p class="text-sm text-gray-500">Maintenance Requests</p>
            <p class="text-2xl font-bold text-gray-900">{{ $maintenanceRequests->count() }}</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('tenant.payments.make') }}" class="bg-white rounded-xl shadow-sm p-4 border border-gray-100 hover:shadow-md transition-shadow text-center">
            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            </div>
            <p class="text-sm font-medium text-gray-700">Pay Rent</p>
        </a>
        <a href="{{ route('tenant.maintenance.create') }}" class="bg-white rounded-xl shadow-sm p-4 border border-gray-100 hover:shadow-md transition-shadow text-center">
            <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <p class="text-sm font-medium text-gray-700">Maintenance</p>
        </a>
        <a href="{{ route('tenant.leases.show', $lease?->id ?? 0) }}" class="bg-white rounded-xl shadow-sm p-4 border border-gray-100 hover:shadow-md transition-shadow text-center">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <p class="text-sm font-medium text-gray-700">My Lease</p>
        </a>
        <a href="{{ route('tenant.messages.create') }}" class="bg-white rounded-xl shadow-sm p-4 border border-gray-100 hover:shadow-md transition-shadow text-center">
            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            </div>
            <p class="text-sm font-medium text-gray-700">Contact</p>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Invoices -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-4 border-b flex justify-between items-center">
                <h3 class="font-semibold text-gray-800">Recent Invoices</h3>
                <a href="{{ route('tenant.payments.outstanding') }}" class="text-sm text-emerald-600 hover:underline">View All</a>
            </div>
            <div class="p-4">
                @if($invoices->count())
                    @foreach($invoices as $invoice)
                        <div class="flex items-center justify-between py-2 border-b last:border-0">
                            <div>
                                <p class="text-sm font-medium">{{ $invoice->invoice_number }}</p>
                                <p class="text-xs text-gray-500">Due: {{ $invoice->due_date->format('d M Y') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold">KES {{ number_format($invoice->total_amount) }}</p>
                                <span class="text-xs px-2 py-1 rounded {{ $invoice->status === 'paid' ? 'bg-green-100 text-green-700' : ($invoice->status === 'overdue' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-500 text-sm">No invoices yet.</p>
                @endif
            </div>
        </div>

        <!-- Recent Payments -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-4 border-b flex justify-between items-center">
                <h3 class="font-semibold text-gray-800">Recent Payments</h3>
                <a href="{{ route('tenant.payments.history') }}" class="text-sm text-emerald-600 hover:underline">View All</a>
            </div>
            <div class="p-4">
                @if($payments->count())
                    @foreach($payments as $payment)
                        <div class="flex items-center justify-between py-2 border-b last:border-0">
                            <div>
                                <p class="text-sm font-medium">{{ $payment->receipt_number ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $payment->payment_date->format('d M Y') }} - {{ ucfirst($payment->payment_method) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-emerald-600">KES {{ number_format($payment->amount) }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-500 text-sm">No payments yet.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Maintenance Requests -->
    @if($maintenanceRequests->count())
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 mt-6">
        <div class="p-4 border-b flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Active Maintenance Requests</h3>
            <a href="{{ route('tenant.maintenance.index') }}" class="text-sm text-emerald-600 hover:underline">View All</a>
        </div>
        <div class="p-4">
            @foreach($maintenanceRequests as $req)
                <div class="flex items-center justify-between py-2 border-b last:border-0">
                    <div>
                        <p class="text-sm font-medium">{{ $req->title }}</p>
                        <p class="text-xs text-gray-500">{{ $req->created_at->format('d M Y') }}</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="text-xs px-2 py-1 rounded {{ $req->priority === 'emergency' ? 'bg-red-100 text-red-700' : ($req->priority === 'high' ? 'bg-orange-100 text-orange-700' : 'bg-blue-100 text-blue-700') }}">
                            {{ ucfirst($req->priority) }}
                        </span>
                        <span class="text-xs px-2 py-1 rounded {{ $req->status === 'completed' ? 'bg-green-100 text-green-700' : ($req->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                            {{ ucfirst(str_replace('_', ' ', $req->status)) }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</x-tenant-layout>
