<x-admin-layout>
    <x-slot name="title">Inspections</x-slot>

    @php
        $typeCfg = [
            'move_in'   => ['bg-emerald-100 text-emerald-700','bg-emerald-500','🏠'],
            'move_out'  => ['bg-red-100 text-red-700',        'bg-red-500',    '🚪'],
            'routine'   => ['bg-blue-100 text-blue-700',      'bg-blue-500',   '🔁'],
            'emergency' => ['bg-orange-100 text-orange-700',  'bg-orange-500', '⚡'],
            'other'     => ['bg-gray-100 text-gray-600',      'bg-gray-400',   '📋'],
        ];
        $statusCfg = [
            'scheduled'   => ['bg-amber-100 text-amber-700',   'bg-amber-500'],
            'in_progress' => ['bg-blue-100 text-blue-700',     'bg-blue-500'],
            'completed'   => ['bg-emerald-100 text-emerald-700','bg-emerald-500'],
            'cancelled'   => ['bg-red-100 text-red-700',       'bg-red-500'],
        ];
        $counts = [
            'total'       => $inspections->total(),
            'scheduled'   => \App\Models\Inspection::where('status','scheduled')->count(),
            'completed'   => \App\Models\Inspection::where('status','completed')->count(),
            'in_progress' => \App\Models\Inspection::where('status','in_progress')->count(),
        ];
    @endphp

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-sky-600 via-blue-600 to-indigo-700 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-10 -right-10 w-56 h-56 rounded-full bg-white/10"></div>
        <div class="absolute top-4 right-44 w-14 h-14 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-8 -left-6 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full backdrop-blur-sm mb-2 inline-block">Property Management</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Inspections</h1>
                <p class="text-sky-100 text-sm mt-1">Schedule and track all property inspections</p>
                <div class="flex items-center gap-6 mt-4">
                    <div><p class="text-3xl font-black text-white">{{ $counts['total'] }}</p><p class="text-xs text-sky-200 mt-0.5">Total</p></div>
                    <div class="w-px h-10 bg-white/30"></div>
                    <div><p class="text-3xl font-black text-white">{{ $counts['scheduled'] }}</p><p class="text-xs text-sky-200 mt-0.5">Scheduled</p></div>
                    <div class="w-px h-10 bg-white/30"></div>
                    <div><p class="text-3xl font-black text-white">{{ $counts['in_progress'] }}</p><p class="text-xs text-sky-200 mt-0.5">In Progress</p></div>
                    <div class="w-px h-10 bg-white/30"></div>
                    <div><p class="text-3xl font-black text-white">{{ $counts['completed'] }}</p><p class="text-xs text-sky-200 mt-0.5">Completed</p></div>
                </div>
            </div>
            <a href="{{ route('admin.inspections.create') }}"
               class="inline-flex items-center gap-2 bg-white text-sky-700 hover:bg-sky-50 font-bold px-5 py-3 rounded-2xl shadow-lg hover:shadow-xl transition-all text-sm flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                New Inspection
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

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/60">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-sky-600 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <span class="text-sm font-bold text-gray-700">All Inspections</span>
            </div>
            <span class="text-xs text-gray-400 font-medium">{{ $inspections->total() }} total</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Property / Unit</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Inspector</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tenant</th>
                        <th class="px-4 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Scheduled</th>
                        <th class="px-4 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($inspections as $inspection)
                        @php
                            $tc   = $typeCfg[$inspection->type]   ?? ['bg-gray-100 text-gray-600','bg-gray-400','📋'];
                            $sc   = $statusCfg[$inspection->status ?? 'scheduled'] ?? ['bg-gray-100 text-gray-600','bg-gray-400'];
                            $isOverdue = ($inspection->status !== 'completed' && $inspection->status !== 'cancelled') && $inspection->scheduled_date->isPast();
                        @endphp
                        <tr class="hover:bg-sky-50/30 transition-colors group">
                            {{-- Property / Unit --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-100 to-blue-200 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-sky-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-800 group-hover:text-sky-700 transition-colors">{{ $inspection->property->name }}</p>
                                        @if($inspection->unit)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-gray-100 text-gray-600 text-xs font-mono">{{ $inspection->unit->unit_number }}</span>
                                        @else
                                            <p class="text-xs text-gray-400">No unit</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            {{-- Inspector --}}
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-indigo-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-indigo-700 font-black text-xs">{{ strtoupper(substr($inspection->inspector_name,0,1)) }}</span>
                                    </div>
                                    <p class="text-sm font-semibold text-gray-700">{{ $inspection->inspector_name }}</p>
                                </div>
                            </td>
                            {{-- Tenant --}}
                            <td class="px-4 py-4">
                                @if($inspection->tenant)
                                    <p class="text-sm text-gray-700 font-medium">{{ $inspection->tenant->full_name }}</p>
                                @else
                                    <span class="text-xs text-gray-400">—</span>
                                @endif
                            </td>
                            {{-- Type --}}
                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $tc[0] }}">
                                    <span>{{ $tc[2] }}</span>
                                    {{ ucwords(str_replace('_',' ',$inspection->type)) }}
                                </span>
                            </td>
                            {{-- Date --}}
                            <td class="px-4 py-4">
                                <p class="text-sm font-semibold text-gray-700">{{ $inspection->scheduled_date->format('M d, Y') }}</p>
                                @if($isOverdue)
                                    <span class="text-xs font-bold text-red-600">⚠ Overdue</span>
                                @else
                                    <p class="text-xs text-gray-400">{{ $inspection->scheduled_date->diffForHumans() }}</p>
                                @endif
                            </td>
                            {{-- Status --}}
                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $sc[0] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $sc[1] }}"></span>
                                    {{ ucwords(str_replace('_',' ',$inspection->status ?? 'scheduled')) }}
                                </span>
                            </td>
                            {{-- Actions --}}
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-1 opacity-60 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.inspections.show', $inspection) }}"
                                       class="p-1.5 rounded-lg text-gray-500 hover:text-sky-600 hover:bg-sky-50 transition-colors" title="View">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.inspections.edit', $inspection) }}"
                                       class="p-1.5 rounded-lg text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.inspections.destroy', $inspection) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete this inspection?')">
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
                                        <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                    </div>
                                    <p class="text-sm font-semibold text-gray-500">No inspections yet</p>
                                    <a href="{{ route('admin.inspections.create') }}" class="text-xs font-bold text-sky-600 hover:text-sky-800">+ Schedule first inspection</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $inspections->links() }}</div>

</x-admin-layout>
