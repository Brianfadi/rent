<x-admin-layout>
    <x-slot name="title">Units</x-slot>

    @php
        $filter = $filter ?? 'all';
        $statusCounts = [
            'all'         => $units->total(),
            'vacant'      => \App\Models\Unit::where('status','vacant')->count(),
            'occupied'    => \App\Models\Unit::where('status','occupied')->count(),
            'maintenance' => \App\Models\Unit::where('status','maintenance')->count(),
        ];
    @endphp

    {{-- ── Hero Header ─────────────────────────────────────────────── --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-cyan-600 via-blue-600 to-indigo-700 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-10 -right-10 w-56 h-56 rounded-full bg-white/10"></div>
        <div class="absolute top-4 right-40 w-14 h-14 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-8 -left-6 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full backdrop-blur-sm">Property Management</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Units</h1>
                <p class="text-blue-100 text-sm mt-1">Manage all rental units across your properties</p>
                <div class="flex items-center gap-6 mt-4">
                    <div class="text-center">
                        <p class="text-3xl font-black text-white">{{ $statusCounts['all'] }}</p>
                        <p class="text-xs text-blue-200 mt-0.5">Total Units</p>
                    </div>
                    <div class="w-px h-10 bg-white/30"></div>
                    <div class="text-center">
                        <p class="text-3xl font-black text-white">{{ $statusCounts['occupied'] }}</p>
                        <p class="text-xs text-blue-200 mt-0.5">Occupied</p>
                    </div>
                    <div class="w-px h-10 bg-white/30"></div>
                    <div class="text-center">
                        <p class="text-3xl font-black text-white">{{ $statusCounts['vacant'] }}</p>
                        <p class="text-xs text-blue-200 mt-0.5">Vacant</p>
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.units.create') }}"
               class="inline-flex items-center gap-2 bg-white text-blue-700 hover:bg-blue-50 font-bold px-5 py-3 rounded-2xl shadow-lg hover:shadow-xl transition-all text-sm flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Add Unit
            </a>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3.5 rounded-2xl mb-6 shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- ── Filter Tabs ──────────────────────────────────────────────── --}}
    <div class="flex items-center gap-2 mb-6 flex-wrap">
        @php
            $tabs = [
                'all'         => ['label'=>'All Units',    'route'=>route('admin.units.index'),    'color'=>'blue'],
                'vacant'      => ['label'=>'Vacant',       'route'=>route('admin.units.vacant'),   'color'=>'emerald'],
                'occupied'    => ['label'=>'Occupied',     'route'=>route('admin.units.occupied'), 'color'=>'indigo'],
            ];
            $colorActive = ['blue'=>'bg-blue-600 text-white shadow-md','emerald'=>'bg-emerald-500 text-white shadow-md','indigo'=>'bg-indigo-600 text-white shadow-md'];
            $colorIdle   = ['blue'=>'bg-white text-blue-700 border border-blue-200 hover:bg-blue-50','emerald'=>'bg-white text-emerald-700 border border-emerald-200 hover:bg-emerald-50','indigo'=>'bg-white text-indigo-700 border border-indigo-200 hover:bg-indigo-50'];
        @endphp
        @foreach($tabs as $key => $tab)
            <a href="{{ $tab['route'] }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold transition-all
                   {{ $filter === $key ? $colorActive[$tab['color']] : $colorIdle[$tab['color']] }}">
                {{ $tab['label'] }}
                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full text-xs font-black
                    {{ $filter === $key ? 'bg-white/25' : 'bg-gray-100' }}">
                    {{ $statusCounts[$key] }}
                </span>
            </a>
        @endforeach

        {{-- Maintenance quick chip --}}
        <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            {{ $statusCounts['maintenance'] }} in maintenance
        </span>
    </div>

    {{-- ── Table Card ───────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/60">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-blue-600 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </div>
                <span class="text-sm font-bold text-gray-700">
                    {{ $filter === 'all' ? 'All Units' : ucfirst($filter).' Units' }}
                </span>
            </div>
            <span class="text-xs text-gray-400 font-medium">{{ $units->total() }} total</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Unit</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Property</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Rent</th>
                        <th class="px-4 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Floor</th>
                        <th class="px-4 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($units as $unit)
                        @php
                            $statusCfg = [
                                'vacant'      => ['bg-emerald-100 text-emerald-700', 'bg-emerald-500'],
                                'occupied'    => ['bg-blue-100 text-blue-700',       'bg-blue-500'],
                                'maintenance' => ['bg-amber-100 text-amber-700',     'bg-amber-500'],
                            ];
                            $sc = $statusCfg[$unit->status] ?? ['bg-gray-100 text-gray-600','bg-gray-400'];
                            $typeLabel = ucwords(str_replace('_',' ',$unit->unit_type));
                        @endphp
                        <tr class="hover:bg-blue-50/30 transition-colors group">
                            {{-- Unit number --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-100 to-indigo-200 flex items-center justify-center flex-shrink-0">
                                        <span class="text-blue-700 font-black text-xs">{{ $unit->unit_number }}</span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-800 group-hover:text-blue-700 transition-colors">Unit {{ $unit->unit_number }}</p>
                                        @if($unit->size_sqm)
                                            <p class="text-xs text-gray-400">{{ $unit->size_sqm }} m²</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            {{-- Property --}}
                            <td class="px-4 py-4">
                                <p class="text-sm font-semibold text-gray-700">{{ $unit->property->name }}</p>
                                @if($unit->property->city)
                                    <p class="text-xs text-gray-400">{{ $unit->property->city }}</p>
                                @endif
                            </td>
                            {{-- Type --}}
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold">{{ $typeLabel }}</span>
                            </td>
                            {{-- Rent --}}
                            <td class="px-4 py-4">
                                <p class="text-sm font-bold text-gray-800">KES {{ number_format($unit->rent_amount) }}</p>
                                <p class="text-xs text-gray-400">Dep: KES {{ number_format($unit->deposit_amount) }}</p>
                            </td>
                            {{-- Floor --}}
                            <td class="px-4 py-4 text-center">
                                <span class="text-sm font-semibold text-gray-600">{{ $unit->floor !== null ? 'Floor '.$unit->floor : '—' }}</span>
                            </td>
                            {{-- Status --}}
                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $sc[0] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $sc[1] }}"></span>
                                    {{ ucfirst($unit->status) }}
                                </span>
                            </td>
                            {{-- Actions --}}
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-1 opacity-60 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.units.show', $unit) }}"
                                       class="p-1.5 rounded-lg text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="View">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.units.edit', $unit) }}"
                                       class="p-1.5 rounded-lg text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.units.destroy', $unit) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete Unit {{ $unit->unit_number }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-gray-500 hover:text-red-600 hover:bg-red-50 transition-colors" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center">
                                        <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                                    </div>
                                    <p class="text-sm font-semibold text-gray-500">No units found</p>
                                    <a href="{{ route('admin.units.create') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800">+ Add your first unit</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $units->links() }}</div>

</x-admin-layout>
