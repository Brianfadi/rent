<x-tenant-layout>
    <x-slot name="title">My Property</x-slot>

    {{-- No property state --}}
    @if(!$property)
        <div class="max-w-lg mx-auto mt-16 flex flex-col items-center text-center">
            <div class="w-20 h-20 rounded-2xl flex items-center justify-center mb-5"
                style="background: linear-gradient(135deg, #f1f5f9, #e2e8f0);">
                <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-700 mb-2">No Property Assigned</h3>
            <p class="text-sm text-slate-400 leading-relaxed">
                You don't have a property assigned to your account yet.<br>Please contact your property manager.
            </p>
        </div>

    @else

    @php
        $daysLeft  = now()->diffInDays($lease->end_date, false);
        $leaseActive = $daysLeft > 0;
        $amenities = $property->amenities ?? [];
        $unitAmenities = $unit->amenities ?? [];
        $unitFeatures  = $unit->features  ?? [];
    @endphp

    <div class="max-w-6xl mx-auto space-y-6">

        {{-- ── Hero banner ── --}}
        <div class="relative rounded-2xl overflow-hidden shadow-sm"
            style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%); min-height: 180px;">

            {{-- decorative dots --}}
            <div class="absolute inset-0 opacity-10"
                style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 28px 28px;"></div>

            {{-- left accent bar --}}
            <div class="absolute left-0 top-0 bottom-0 w-1 rounded-l-2xl"
                style="background: linear-gradient(180deg, #10b981, #059669);"></div>

            <div class="relative px-8 py-7 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                <div class="flex items-center gap-5">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg flex-shrink-0"
                        style="background: linear-gradient(135deg, #10b981, #059669);">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-emerald-400 text-xs font-semibold uppercase tracking-widest mb-0.5">My Property</p>
                        <h2 class="text-2xl font-bold text-white">{{ $property->name }}</h2>
                        <p class="text-slate-400 text-sm mt-1 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $property->address }}@if($property->city), {{ $property->city }}@endif
                        </p>
                    </div>
                </div>

                {{-- Unit badge --}}
                @if($unit)
                <div class="flex flex-wrap gap-3">
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-xl px-5 py-3 text-center">
                        <p class="text-slate-400 text-xs font-medium uppercase tracking-wider">Unit</p>
                        <p class="text-white text-xl font-bold mt-0.5">{{ $unit->unit_number }}</p>
                    </div>
                    @if($lease)
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-xl px-5 py-3 text-center">
                        <p class="text-slate-400 text-xs font-medium uppercase tracking-wider">Monthly Rent</p>
                        <p class="text-emerald-400 text-xl font-bold mt-0.5">KES {{ number_format($lease->rent_amount) }}</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-xl px-5 py-3 text-center">
                        <p class="text-slate-400 text-xs font-medium uppercase tracking-wider">Lease</p>
                        <p class="text-xl font-bold mt-0.5 {{ $daysLeft < 30 ? 'text-amber-400' : 'text-white' }}">
                            {{ $daysLeft > 0 ? $daysLeft . 'd' : 'Expired' }}
                        </p>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>

        {{-- ── Main grid ── --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            {{-- LEFT: property + unit details (2 cols) --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- About Property --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                            style="background: linear-gradient(135deg, #dbeafe, #ede9fe);">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <h3 class="font-semibold text-slate-800">About This Property</h3>
                    </div>
                    <div class="px-6 py-5">
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $property->description ?? 'No description available for this property.' }}
                        </p>
                        {{-- Property meta chips --}}
                        <div class="flex flex-wrap gap-2 mt-4">
                            @if($property->property_type)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                    {{ ucfirst($property->property_type) }}
                                </span>
                            @endif
                            @if($property->city)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-100">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $property->city }}@if($property->state), {{ $property->state }}@endif
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                {{ ucfirst($property->status ?? 'Active') }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Unit Details --}}
                @if($unit)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                            style="background: linear-gradient(135deg, #d1fae5, #a7f3d0);">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                            </svg>
                        </span>
                        <h3 class="font-semibold text-slate-800">Your Unit</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
                            @php
                                $unitStats = [
                                    ['label' => 'Unit No.',  'value' => $unit->unit_number,                         'color' => 'bg-emerald-50 text-emerald-600'],
                                    ['label' => 'Type',      'value' => ucfirst($unit->unit_type ?? 'N/A'),          'color' => 'bg-indigo-50 text-indigo-600'],
                                    ['label' => 'Floor',     'value' => $unit->floor ? $unit->floor . 'F' : 'N/A',  'color' => 'bg-sky-50 text-sky-600'],
                                    ['label' => 'Size',      'value' => $unit->size_sqm ? $unit->size_sqm . ' m²' : 'N/A', 'color' => 'bg-violet-50 text-violet-600'],
                                ];
                            @endphp
                            @foreach($unitStats as $stat)
                            <div class="rounded-xl p-4 text-center {{ $stat['color'] }}">
                                <p class="text-lg font-bold">{{ $stat['value'] }}</p>
                                <p class="text-xs font-medium opacity-70 mt-0.5">{{ $stat['label'] }}</p>
                            </div>
                            @endforeach
                        </div>

                        {{-- Unit amenities/features --}}
                        @if(!empty($unitAmenities) || !empty($unitFeatures))
                            <div class="border-t border-slate-100 pt-4">
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Unit Features</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach(array_merge((array)$unitFeatures, (array)$unitAmenities) as $feat)
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                            <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            {{ $feat }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Property Amenities --}}
                @if(!empty($amenities))
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                            style="background: linear-gradient(135deg, #fef3c7, #fde68a);">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </span>
                        <h3 class="font-semibold text-slate-800">Property Amenities</h3>
                    </div>
                    <div class="px-6 py-5">
                        <div class="flex flex-wrap gap-2">
                            @foreach($amenities as $amenity)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    {{ $amenity }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

            </div>
            {{-- END LEFT --}}

            {{-- RIGHT sidebar --}}
            <div class="space-y-5">

                {{-- Lease Summary card --}}
                @if($lease)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                            style="background: linear-gradient(135deg, #dbeafe, #bfdbfe);">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </span>
                        <h3 class="font-semibold text-slate-800">Lease Summary</h3>
                    </div>
                    <div class="p-5 space-y-3">
                        {{-- Status pill --}}
                        <div class="flex items-center justify-between py-2 border-b border-slate-50">
                            <span class="text-xs text-slate-400 font-medium">Status</span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold
                                {{ $leaseActive ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $leaseActive ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                {{ $leaseActive ? 'Active' : 'Expired' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-50">
                            <span class="text-xs text-slate-400 font-medium">Start Date</span>
                            <span class="text-sm font-semibold text-slate-700">{{ $lease->start_date->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-50">
                            <span class="text-xs text-slate-400 font-medium">End Date</span>
                            <span class="text-sm font-semibold text-slate-700">{{ $lease->end_date->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-50">
                            <span class="text-xs text-slate-400 font-medium">Days Remaining</span>
                            <span class="text-sm font-bold {{ $daysLeft < 30 ? 'text-amber-600' : 'text-slate-700' }}">
                                {{ $daysLeft > 0 ? $daysLeft . ' days' : 'Expired' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-xs text-slate-400 font-medium">Monthly Rent</span>
                            <span class="text-base font-bold text-emerald-600">KES {{ number_format($lease->rent_amount) }}</span>
                        </div>

                        {{-- Expiry warning --}}
                        @if($daysLeft > 0 && $daysLeft <= 30)
                        <div class="mt-1 rounded-xl bg-amber-50 border border-amber-100 p-3 flex items-start gap-2">
                            <svg class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                            <p class="text-xs text-amber-700">Your lease expires soon. Consider requesting a renewal.</p>
                        </div>
                        @endif

                        <a href="{{ route('tenant.leases.show', $lease->id) }}"
                            class="mt-2 flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl text-sm font-semibold text-white transition-all"
                            style="background: linear-gradient(135deg, #3b82f6, #2563eb);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            View Full Lease
                        </a>
                    </div>
                </div>
                @endif

                {{-- Contact card --}}
                @if($property->contact_name || $property->contact_phone || $property->contact_email)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                            style="background: linear-gradient(135deg, #fce7f3, #ede9fe);">
                            <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </span>
                        <h3 class="font-semibold text-slate-800">Property Contact</h3>
                    </div>
                    <div class="p-5 space-y-3">
                        @if($property->contact_name)
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </span>
                            <div>
                                <p class="text-xs text-slate-400">Manager</p>
                                <p class="text-sm font-semibold text-slate-700">{{ $property->contact_name }}</p>
                            </div>
                        </div>
                        @endif
                        @if($property->contact_phone)
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-emerald-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </span>
                            <div>
                                <p class="text-xs text-slate-400">Phone</p>
                                <p class="text-sm font-semibold text-slate-700">{{ $property->contact_phone }}</p>
                            </div>
                        </div>
                        @endif
                        @if($property->contact_email)
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-sky-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <div>
                                <p class="text-xs text-slate-400">Email</p>
                                <p class="text-sm font-semibold text-slate-700 truncate">{{ $property->contact_email }}</p>
                            </div>
                        </div>
                        @endif

                        {{-- Message shortcut --}}
                        <a href="{{ route('tenant.messages.create') }}"
                            class="mt-1 flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                            Send Message
                        </a>
                    </div>
                </div>
                @endif

                {{-- Quick actions --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
                    <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-3">Quick Actions</p>
                    <div class="space-y-2">
                        <a href="{{ route('tenant.maintenance.create') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-orange-50 transition-colors group">
                            <span class="w-8 h-8 rounded-lg bg-orange-50 group-hover:bg-orange-100 flex items-center justify-center flex-shrink-0 transition-colors">
                                <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </span>
                            <span class="text-sm font-medium text-slate-700">Report Maintenance Issue</span>
                        </a>
                        <a href="{{ route('tenant.leases.renew') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-sky-50 transition-colors group">
                            <span class="w-8 h-8 rounded-lg bg-sky-50 group-hover:bg-sky-100 flex items-center justify-center flex-shrink-0 transition-colors">
                                <svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            </span>
                            <span class="text-sm font-medium text-slate-700">Request Lease Renewal</span>
                        </a>
                        <a href="{{ route('tenant.documents.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-teal-50 transition-colors group">
                            <span class="w-8 h-8 rounded-lg bg-teal-50 group-hover:bg-teal-100 flex items-center justify-center flex-shrink-0 transition-colors">
                                <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </span>
                            <span class="text-sm font-medium text-slate-700">View Documents</span>
                        </a>
                    </div>
                </div>

            </div>
            {{-- END RIGHT --}}

        </div>
    </div>

    @endif

</x-tenant-layout>
