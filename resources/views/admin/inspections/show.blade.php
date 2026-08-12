<x-admin-layout>
    <x-slot name="title">Inspection Details</x-slot>

    @php
        $typeCfg = [
            'move_in'   => ['🏠','from-emerald-600 to-teal-700','bg-emerald-100 text-emerald-700'],
            'move_out'  => ['🚪','from-red-600 to-rose-700',    'bg-red-100 text-red-700'],
            'routine'   => ['🔁','from-blue-600 to-indigo-700', 'bg-blue-100 text-blue-700'],
            'emergency' => ['⚡','from-orange-500 to-red-600',  'bg-orange-100 text-orange-700'],
            'other'     => ['📋','from-gray-600 to-slate-700',  'bg-gray-100 text-gray-600'],
        ];
        $statusCfg = [
            'scheduled'   => ['bg-amber-100 text-amber-700',   'bg-amber-500'],
            'in_progress' => ['bg-blue-100 text-blue-700',     'bg-blue-500'],
            'completed'   => ['bg-emerald-100 text-emerald-700','bg-emerald-500'],
            'cancelled'   => ['bg-red-100 text-red-700',       'bg-red-500'],
        ];
        $tc = $typeCfg[$inspection->type]           ?? ['📋','from-gray-600 to-slate-700','bg-gray-100 text-gray-600'];
        $sc = $statusCfg[$inspection->status ?? 'scheduled'] ?? ['bg-gray-100 text-gray-600','bg-gray-400'];
    @endphp

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $tc[1] }} px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-8 -right-8 w-48 h-48 rounded-full bg-white/10"></div>
        <div class="absolute top-3 right-40 w-14 h-14 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-8 -left-6 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('admin.inspections.index') }}"
                   class="inline-flex items-center gap-1.5 text-white/70 hover:text-white text-xs font-medium mb-3 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Inspections
                </a>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white">{{ $tc[0] }} Inspection</h1>
                <p class="text-white/80 text-sm mt-1">{{ $inspection->property->name }}
                    @if($inspection->unit) · Unit {{ $inspection->unit->unit_number }}@endif
                </p>
                <div class="flex items-center gap-3 mt-3 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 bg-white/20 border border-white/30 text-white text-xs font-bold px-3 py-1.5 rounded-xl">
                        <span class="w-2 h-2 rounded-full {{ $sc[1] }}"></span>
                        {{ ucwords(str_replace('_',' ',$inspection->status ?? 'scheduled')) }}
                    </span>
                    <span class="bg-white/20 text-white text-xs font-bold px-3 py-1.5 rounded-xl">
                        📅 {{ $inspection->scheduled_date->format('M d, Y') }}
                    </span>
                    <span class="bg-white/20 text-white text-xs font-bold px-3 py-1.5 rounded-xl">
                        {{ ucwords(str_replace('_',' ',$inspection->type)) }}
                    </span>
                </div>
            </div>
            <div class="flex gap-2 flex-shrink-0">
                <a href="{{ route('admin.inspections.edit', $inspection) }}"
                   class="inline-flex items-center gap-2 bg-white/20 hover:bg-white/30 border border-white/30 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <a href="{{ route('admin.inspections.create') }}"
                   class="inline-flex items-center gap-2 bg-white text-sky-700 hover:bg-sky-50 font-bold px-4 py-2.5 rounded-xl shadow-md text-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    New
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left (2/3) --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Details card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-sky-50 to-blue-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-sky-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Inspection Details</h3>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Inspector</p>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-indigo-700 font-black text-xs">{{ strtoupper(substr($inspection->inspector_name,0,1)) }}</span>
                            </div>
                            <p class="text-sm font-semibold text-gray-800">{{ $inspection->inspector_name }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Type</p>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $tc[2] }}">
                            {{ $tc[0] }} {{ ucwords(str_replace('_',' ',$inspection->type)) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Scheduled Date</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $inspection->scheduled_date->format('M d, Y') }}</p>
                        <p class="text-xs text-gray-400">{{ $inspection->scheduled_date->format('l') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Completed Date</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $inspection->completed_date?->format('M d, Y') ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Status</p>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $sc[0] }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $sc[1] }}"></span>
                            {{ ucwords(str_replace('_',' ',$inspection->status ?? 'scheduled')) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Created By</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $inspection->creator->name ?? '—' }}</p>
                        <p class="text-xs text-gray-400">{{ $inspection->created_at->format('M d, Y g:i A') }}</p>
                    </div>
                </div>
            </div>

            {{-- Notes --}}
            @if($inspection->notes)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-amber-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Notes</h3>
                </div>
                <div class="p-6"><p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $inspection->notes }}</p></div>
            </div>
            @endif

            {{-- Images --}}
            @if($inspection->images && count($inspection->images) > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-purple-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Photos ({{ count($inspection->images) }})</h3>
                </div>
                <div class="p-6 grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($inspection->images as $img)
                        <div class="aspect-video rounded-xl overflow-hidden border border-gray-100 shadow-sm">
                            <img src="{{ asset('storage/'.$img) }}" alt="Inspection photo" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Right (1/3) --}}
        <div class="space-y-6">

            {{-- Property --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-blue-50 to-cyan-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Property</h3>
                </div>
                <div class="p-5 space-y-3">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Name</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $inspection->property->name }}</p>
                    </div>
                    @if($inspection->property->address)
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Address</p>
                        <p class="text-sm text-gray-600">{{ $inspection->property->address }}</p>
                    </div>
                    @endif
                    @if($inspection->unit)
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Unit</p>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-mono font-bold">{{ $inspection->unit->unit_number }}</span>
                    </div>
                    @endif
                    <a href="{{ route('admin.properties.show', $inspection->property) }}"
                       class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-blue-50 text-blue-700 hover:bg-blue-100 transition-colors">
                        View Property →
                    </a>
                </div>
            </div>

            {{-- Tenant --}}
            @if($inspection->tenant)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-3 px-6 py-4 bg-gradient-to-r from-violet-50 to-purple-50 border-b border-gray-100">
                    <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800">Tenant</h3>
                </div>
                <div class="p-5">
                    <div class="flex items-center gap-3 mb-3 p-3 bg-violet-50 rounded-xl">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-200 to-indigo-300 flex items-center justify-center flex-shrink-0">
                            <span class="text-violet-700 font-black text-sm">{{ strtoupper(substr($inspection->tenant->first_name,0,1)) }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-800">{{ $inspection->tenant->full_name }}</p>
                            <p class="text-xs text-gray-500">{{ $inspection->tenant->phone ?? '—' }}</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.tenants.show', $inspection->tenant) }}"
                       class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-violet-50 text-violet-700 hover:bg-violet-100 transition-colors">
                        View Tenant →
                    </a>
                </div>
            </div>
            @endif

            {{-- Actions --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Actions</p>
                <div class="space-y-2">
                    <a href="{{ route('admin.inspections.edit', $inspection) }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit Inspection
                    </a>
                    <form action="{{ route('admin.inspections.destroy', $inspection) }}" method="POST"
                          onsubmit="return confirm('Delete this inspection?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-sm font-semibold transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Delete Inspection
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-admin-layout>
