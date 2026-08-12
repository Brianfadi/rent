<x-admin-layout>
    <x-slot name="title">Unit {{ $unit->unit_number }}</x-slot>

    @php
        $statusCfg = [
            'vacant'      => ['bg-emerald-100 text-emerald-700 border-emerald-200', 'bg-emerald-500', 'from-emerald-500 to-teal-600'],
            'occupied'    => ['bg-blue-100 text-blue-700 border-blue-200',           'bg-blue-500',    'from-blue-600 to-indigo-700'],
            'maintenance' => ['bg-amber-100 text-amber-700 border-amber-200',        'bg-amber-500',   'from-amber-500 to-orange-600'],
        ];
        $sc = $statusCfg[$unit->status] ?? ['bg-gray-100 text-gray-600 border-gray-200','bg-gray-400','from-gray-500 to-gray-600'];
    @endphp

    {{-- ── Hero Header ─────────────────────────────────────────────── --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $sc[2] }} px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-48 h-48 rounded-full bg-white/10"></div>
        <div class="absolute bottom-0 left-1/3 w-24 h-24 rounded-full bg-white/5"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('admin.units.index') }}"
                   class="inline-flex items-center gap-1.5 text-white/70 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Units
                </a>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Unit {{ $unit->unit_number }}</h1>
                <p class="text-white/80 text-sm mt-1">{{ $unit->property->name }}
                    @if($unit->property->city) · {{ $unit->property->city }}@endif
                </p>
                <div class="flex items-center gap-3 mt-3">
                    <span class="inline-flex items-center gap-1.5 bg-white/20 backdrop-blur-sm border border-white/30 text-white text-xs font-bold px-3 py-1.5 rounded-xl">
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                        {{ ucfirst($unit->status) }}
                    </span>
                    <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1.5 rounded-xl">
                        {{ ucwords(str_replace('_',' ',$unit->unit_type)) }}
                    </span>
                    @if($unit->floor !== null)
                        <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1.5 rounded-xl">Floor {{ $unit->floor }}</span>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('admin.units.edit', $unit) }}"
                   class="inline-flex items-center gap-2 bg-white/20 hover:bg-white/30 border border-white/30 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-all backdrop-blur-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <a href="{{ route('admin.units.create') }}"
                   class="inline-flex items-center gap-2 bg-white text-blue-700 hover:bg-blue-50 font-bold px-4 py-2.5 rounded-xl shadow-md transition-all text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    New Unit
                </a>
            </div>
        </div>
    </div>

    {{-- ── Content Grid ─────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left col (2/3) --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Key Metrics Row --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
                    <p class="text-2xl font-black text-gray-800">KES {{ number_format($unit->rent_amount) }}</p>
                    <p class="text-xs text-gray-500 font-semibold mt-1">Monthly Rent</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
                    <p class="text-2xl font-black text-gray-800">KES {{ number_format($unit->deposit_amount) }}</p>
                    <p class="text-xs text-gray-500 font-semibold mt-1">Deposit</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
                    <p class="text-2xl font-black text-gray-800">{{ $unit->size_sqm ? $unit->size_sqm.' m²' : '—' }}</p>
                    <p class="text-xs text-gray-500 font-semibold mt-1">Size</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
                    <p class="text-2xl font-black text-gray-800">{{ $unit->floor !== null ? 'Floor '.$unit->floor : '—' }}</p>
                    <p class="text-xs text-gray-500 font-semibold mt-1">Floor</p>
                </div>
            </div>

            {{-- Unit Details card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Unit Details</h3>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @php
                        $details = [
                            'Unit Number'  => $unit->unit_number,
                            'Unit Type'    => ucwords(str_replace('_',' ',$unit->unit_type)),
                            'Rent Amount'  => 'KES '.number_format($unit->rent_amount),
                            'Deposit'      => 'KES '.number_format($unit->deposit_amount),
                            'Floor'        => $unit->floor !== null ? 'Floor '.$unit->floor : 'N/A',
                            'Size'         => $unit->size_sqm ? $unit->size_sqm.' sqm' : 'N/A',
                        ];
                    @endphp
                    @foreach($details as $label => $value)
                        <div class="flex flex-col gap-1">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ $label }}</p>
                            <p class="text-sm font-semibold text-gray-800">{{ $value }}</p>
                        </div>
                    @endforeach
                    <div class="flex flex-col gap-1">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Status</p>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border w-fit
                            {{ ['vacant'=>'bg-emerald-50 text-emerald-700 border-emerald-200','occupied'=>'bg-blue-50 text-blue-700 border-blue-200','maintenance'=>'bg-amber-50 text-amber-700 border-amber-200'][$unit->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $sc[1] }}"></span>
                            {{ ucfirst($unit->status) }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Features --}}
            @if($unit->features && count($unit->features) > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-purple-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Features</h3>
                </div>
                <div class="p-6 flex flex-wrap gap-2">
                    @foreach($unit->features as $feature)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-violet-50 text-violet-700 border border-violet-100 text-xs font-semibold">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            {{ trim($feature) }}
                        </span>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Amenities --}}
            @if($unit->amenities && count($unit->amenities) > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-emerald-50 to-teal-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Amenities</h3>
                </div>
                <div class="p-6 flex flex-wrap gap-2">
                    @foreach($unit->amenities as $amenity)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            {{ trim($amenity) }}
                        </span>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Notes --}}
            @if($unit->notes)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-amber-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Notes</h3>
                </div>
                <div class="p-6">
                    <p class="text-sm text-gray-700 leading-relaxed">{{ $unit->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        {{-- Right col (1/3) --}}
        <div class="space-y-6">

            {{-- Property card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-indigo-50 to-blue-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Property</h3>
                </div>
                <div class="p-5 space-y-3">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Name</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $unit->property->name }}</p>
                    </div>
                    @if($unit->property->address)
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Address</p>
                        <p class="text-sm text-gray-600">{{ $unit->property->address }}</p>
                    </div>
                    @endif
                    @if($unit->property->city)
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">City</p>
                        <p class="text-sm text-gray-600">{{ $unit->property->city }}</p>
                    </div>
                    @endif
                    <a href="{{ route('admin.properties.show', $unit->property) }}"
                       class="mt-2 w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        View Property
                    </a>
                </div>
            </div>

            {{-- Current Lease card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-teal-50 to-emerald-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-teal-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Current Lease</h3>
                </div>
                <div class="p-5">
                    @if($unit->currentLease)
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-100 to-emerald-200 flex items-center justify-center flex-shrink-0">
                                    <span class="text-teal-700 font-black text-sm">{{ strtoupper(substr($unit->currentLease->tenant->full_name ?? 'T', 0, 1)) }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">{{ $unit->currentLease->tenant->full_name ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-400">Active tenant</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-gray-50">
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Start</p>
                                    <p class="text-sm font-semibold text-gray-700">{{ $unit->currentLease->start_date->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">End</p>
                                    <p class="text-sm font-semibold text-gray-700">{{ $unit->currentLease->end_date->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-6 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-500">No active lease</p>
                            <p class="text-xs text-gray-400 mt-0.5">This unit is currently unoccupied</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Quick Actions</p>
                <div class="space-y-2">
                    <a href="{{ route('admin.units.edit', $unit) }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit Unit
                    </a>
                    <a href="{{ route('admin.leases.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-teal-50 hover:bg-teal-100 text-teal-700 text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        View Leases
                    </a>
                    <a href="{{ route('admin.maintenance.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Maintenance
                    </a>
                </div>
            </div>
        </div>
    </div>

</x-admin-layout>
