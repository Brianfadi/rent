<x-admin-layout>
    <x-slot:header>{{ $property->name }}</x-slot:header>

    {{-- Back + Actions --}}
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('admin.properties.index') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-blue-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Properties
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.properties.edit', $property) }}"
               class="inline-flex items-center gap-2 bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 px-4 py-2 rounded-xl text-sm font-semibold shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            <form action="{{ route('admin.properties.destroy', $property) }}" method="POST"
                  onsubmit="return confirm('Delete \'{{ addslashes($property->name) }}\'? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-white hover:bg-red-50 text-red-600 border border-red-200 px-4 py-2 rounded-xl text-sm font-semibold shadow-sm transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Delete
                </button>
            </form>
        </div>
    </div>

    {{-- Hero Banner --}}
    <div class="relative rounded-2xl overflow-hidden mb-6 shadow-sm border border-gray-100">
        @if ($property->image)
            <img src="{{ asset('storage/' . $property->image) }}" alt="{{ $property->name }}"
                 class="w-full h-56 object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
        @else
            <div class="w-full h-56 bg-gradient-to-br from-blue-500 via-indigo-500 to-purple-600"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
        @endif

        <div class="absolute bottom-0 left-0 right-0 px-6 py-5">
            <div class="flex items-end justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        @if ($property->status === 'active')
                            <span class="inline-flex items-center gap-1.5 bg-green-500 text-white text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-white rounded-full"></span> Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 bg-red-500 text-white text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-white rounded-full"></span> Inactive
                            </span>
                        @endif
                        @if ($property->property_type)
                            <span class="bg-white/20 backdrop-blur-sm text-white text-xs font-medium px-2.5 py-1 rounded-full">
                                {{ $property->property_type }}
                            </span>
                        @endif
                    </div>
                    <h2 class="text-2xl font-bold text-white leading-tight">{{ $property->name }}</h2>
                    <p class="text-white/80 text-sm mt-1 flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ $property->address }}{{ $property->city ? ', ' . $property->city : '' }}{{ $property->country ? ', ' . $property->country : '' }}
                    </p>
                </div>
                <div class="text-right hidden sm:block">
                    <p class="text-white/60 text-xs">Property Code</p>
                    <p class="text-white font-mono font-bold text-sm">{{ $property->property_code ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Stat Pills --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
            <div class="p-2 bg-purple-50 rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400">Total Units</p>
                <p class="text-xl font-bold text-gray-800">{{ $property->units->count() }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
            <div class="p-2 bg-amber-50 rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400">Occupied</p>
                <p class="text-xl font-bold text-gray-800">{{ $property->units->where('status','occupied')->count() }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
            <div class="p-2 bg-green-50 rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400">Vacant</p>
                <p class="text-xl font-bold text-gray-800">{{ $property->units->where('status','vacant')->count() }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
            <div class="p-2 bg-blue-50 rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400">Inspections</p>
                <p class="text-xl font-bold text-gray-800">{{ $property->inspections->count() }}</p>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- LEFT: Details + Units + Inspections --}}
        <div class="xl:col-span-2 space-y-6">

            {{-- Property Details --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="flex items-center gap-2 px-6 py-4 border-b border-gray-50">
                    <div class="p-1.5 bg-blue-50 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Property Details</h3>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                    @php
                        $details = [
                            ['label' => 'Property Code', 'value' => $property->property_code ?? null],
                            ['label' => 'Property Type', 'value' => $property->property_type ?? null],
                            ['label' => 'Category',      'value' => $property->category ?? null],
                            ['label' => 'Owner',         'value' => $property->owner->name ?? null],
                            ['label' => 'Created By',    'value' => $property->creator->name ?? null],
                            ['label' => 'Created',       'value' => $property->created_at->format('M d, Y')],
                        ];
                    @endphp
                    @foreach ($details as $detail)
                        <div>
                            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-1">{{ $detail['label'] }}</p>
                            <p class="text-sm font-medium text-gray-800">{{ $detail['value'] ?? '—' }}</p>
                        </div>
                    @endforeach

                    @if ($property->description)
                        <div class="sm:col-span-2">
                            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-1">Description</p>
                            <p class="text-sm text-gray-700 leading-relaxed">{{ $property->description }}</p>
                        </div>
                    @endif

                    @if ($property->amenities && count($property->amenities) > 0)
                        <div class="sm:col-span-2">
                            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-2">Amenities</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($property->amenities as $amenity)
                                    <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        {{ $amenity }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Units --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
                    <div class="flex items-center gap-2">
                        <div class="p-1.5 bg-purple-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Units</h3>
                    </div>
                    <span class="bg-purple-50 text-purple-700 text-xs font-semibold px-2.5 py-1 rounded-full">{{ $property->units->count() }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gray-50/70">
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Unit</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Rent</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($property->units as $unit)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-6 py-3.5 text-sm font-semibold text-gray-800">{{ $unit->name }}</td>
                                    <td class="px-6 py-3.5 text-sm text-gray-500">{{ $unit->type ?? '—' }}</td>
                                    <td class="px-6 py-3.5 text-sm font-medium text-gray-700">{{ number_format($unit->rent, 2) }}</td>
                                    <td class="px-6 py-3.5">
                                        @if ($unit->status === 'occupied')
                                            <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                                <span class="w-1.5 h-1.5 bg-amber-400 rounded-full"></span> Occupied
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                                <span class="w-1.5 h-1.5 bg-green-400 rounded-full"></span> Vacant
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center text-gray-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mb-2 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                                            <p class="text-sm">No units added yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Inspections --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
                    <div class="flex items-center gap-2">
                        <div class="p-1.5 bg-teal-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Inspection History</h3>
                    </div>
                    <span class="bg-teal-50 text-teal-700 text-xs font-semibold px-2.5 py-1 rounded-full">{{ $property->inspections->count() }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gray-50/70">
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Inspector</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($property->inspections as $inspection)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-6 py-3.5 text-sm text-gray-700">
                                        {{ $inspection->scheduled_date ? \Carbon\Carbon::parse($inspection->scheduled_date)->format('M d, Y') : '—' }}
                                    </td>
                                    <td class="px-6 py-3.5 text-sm text-gray-500">{{ ucfirst(str_replace('_', ' ', $inspection->type ?? '—')) }}</td>
                                    <td class="px-6 py-3.5 text-sm text-gray-500">{{ $inspection->inspector_name ?? '—' }}</td>
                                    <td class="px-6 py-3.5">
                                        @php
                                            $s = $inspection->status ?? 'pending';
                                            $colors = ['completed' => 'bg-green-50 text-green-700', 'pending' => 'bg-amber-50 text-amber-700', 'cancelled' => 'bg-red-50 text-red-700'];
                                            $dots   = ['completed' => 'bg-green-400', 'pending' => 'bg-amber-400', 'cancelled' => 'bg-red-400'];
                                        @endphp
                                        <span class="inline-flex items-center gap-1 {{ $colors[$s] ?? 'bg-gray-50 text-gray-600' }} text-xs font-semibold px-2.5 py-1 rounded-full">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $dots[$s] ?? 'bg-gray-400' }}"></span>
                                            {{ ucfirst($s) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center text-gray-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mb-2 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                                            <p class="text-sm">No inspections recorded.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>{{-- end left --}}

        {{-- RIGHT Sidebar --}}
        <div class="space-y-6">

            {{-- Location Card --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="flex items-center gap-2 px-6 py-4 border-b border-gray-50">
                    <div class="p-1.5 bg-green-50 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Location</h3>
                </div>
                <div class="p-5 space-y-3">
                    @foreach ([
                        ['Address', $property->address],
                        ['City',    $property->city],
                        ['State',   $property->state],
                        ['ZIP',     $property->zip],
                        ['Country', $property->country],
                    ] as [$label, $val])
                        @if ($val)
                            <div class="flex items-start justify-between gap-2">
                                <span class="text-xs text-gray-400 font-medium mt-0.5 shrink-0">{{ $label }}</span>
                                <span class="text-sm text-gray-700 font-medium text-right">{{ $val }}</span>
                            </div>
                        @endif
                    @endforeach

                    @if ($property->google_map_location)
                        <div class="pt-2 border-t border-gray-50">
                            <a href="{{ $property->google_map_location }}" target="_blank"
                               class="flex items-center justify-center gap-2 w-full bg-green-50 hover:bg-green-100 text-green-700 text-sm font-semibold py-2.5 rounded-xl transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                Open in Google Maps
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Gallery --}}
            @if ($property->images && count($property->images) > 0)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="flex items-center gap-2 px-6 py-4 border-b border-gray-50">
                        <div class="p-1.5 bg-rose-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Gallery</h3>
                        <span class="ml-auto bg-rose-50 text-rose-600 text-xs font-semibold px-2 py-0.5 rounded-full">{{ count($property->images) }}</span>
                    </div>
                    <div class="p-4 grid grid-cols-2 gap-2">
                        @foreach ($property->images as $img)
                            <a href="{{ asset('storage/' . $img) }}" target="_blank" class="block rounded-xl overflow-hidden group">
                                <img src="{{ asset('storage/' . $img) }}" alt=""
                                     class="w-full h-24 object-cover group-hover:scale-105 transition-transform duration-300">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Occupancy Visual --}}
            @if ($property->units->count() > 0)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="p-1.5 bg-amber-50 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Occupancy</h3>
                    </div>
                    @php
                        $total    = $property->units->count();
                        $occupied = $property->units->where('status','occupied')->count();
                        $pct      = $total > 0 ? round(($occupied / $total) * 100) : 0;
                    @endphp
                    <div class="flex items-center justify-between text-sm mb-2">
                        <span class="text-gray-500">{{ $occupied }} / {{ $total }} occupied</span>
                        <span class="font-bold text-gray-800">{{ $pct }}%</span>
                    </div>
                    <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500
                            {{ $pct >= 80 ? 'bg-red-400' : ($pct >= 50 ? 'bg-amber-400' : 'bg-green-400') }}"
                             style="width: {{ $pct }}%"></div>
                    </div>
                    <div class="flex justify-between mt-3">
                        <span class="flex items-center gap-1.5 text-xs text-gray-500">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span> Occupied
                        </span>
                        <span class="flex items-center gap-1.5 text-xs text-gray-500">
                            <span class="w-2.5 h-2.5 rounded-full bg-green-400 inline-block"></span> Vacant
                        </span>
                    </div>
                </div>
            @endif

        </div>{{-- end right --}}
    </div>{{-- end grid --}}

</x-admin-layout>
