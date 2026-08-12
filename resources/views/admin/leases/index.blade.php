<x-admin-layout>
    <x-slot name="title">Leases</x-slot>

    @php
        $filter = $filter ?? 'all';
        $counts = [
            'all'        => \App\Models\Lease::count(),
            'active'     => \App\Models\Lease::where('status','active')->count(),
            'expired'    => \App\Models\Lease::where('status','expired')->count(),
            'terminated' => \App\Models\Lease::where('status','terminated')->count(),
        ];
    @endphp

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-teal-600 via-cyan-600 to-blue-700 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-10 -right-10 w-56 h-56 rounded-full bg-white/10"></div>
        <div class="absolute top-4 right-44 w-14 h-14 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-8 -left-6 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full backdrop-blur-sm mb-2 inline-block">Tenants & Leases</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Lease Agreements</h1>
                <p class="text-cyan-100 text-sm mt-1">Manage all rental lease contracts</p>
                <div class="flex items-center gap-6 mt-4">
                    <div><p class="text-3xl font-black text-white">{{ $counts['all'] }}</p><p class="text-xs text-cyan-200 mt-0.5">Total Leases</p></div>
                    <div class="w-px h-10 bg-white/30"></div>
                    <div><p class="text-3xl font-black text-white">{{ $counts['active'] }}</p><p class="text-xs text-cyan-200 mt-0.5">Active</p></div>
                    <div class="w-px h-10 bg-white/30"></div>
                    <div><p class="text-3xl font-black text-white">{{ $counts['expired'] }}</p><p class="text-xs text-cyan-200 mt-0.5">Expired</p></div>
                </div>
            </div>
            <a href="{{ route('admin.leases.create') }}"
               class="inline-flex items-center gap-2 bg-white text-teal-700 hover:bg-teal-50 font-bold px-5 py-3 rounded-2xl shadow-lg hover:shadow-xl transition-all text-sm flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                New Lease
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

    {{-- Filter tabs --}}
    <div class="flex items-center gap-2 mb-6 flex-wrap">
        @php
            $tabs = [
                'all'        => ['All Leases',  route('admin.leases.index'),   'teal'],
                'active'     => ['Active',       route('admin.leases.active'),  'emerald'],
                'expired'    => ['Expired',      route('admin.leases.expired'), 'gray'],
            ];
            $activeStyle  = ['teal'=>'bg-teal-600 text-white shadow-md','emerald'=>'bg-emerald-500 text-white shadow-md','gray'=>'bg-gray-600 text-white shadow-md'];
            $idleStyle    = ['teal'=>'bg-white text-teal-700 border border-teal-200 hover:bg-teal-50','emerald'=>'bg-white text-emerald-700 border border-emerald-200 hover:bg-emerald-50','gray'=>'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'];
        @endphp
        @foreach($tabs as $key => [$label, $url, $color])
            <a href="{{ $url }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold transition-all
                   {{ $filter === $key ? $activeStyle[$color] : $idleStyle[$color] }}">
                {{ $label }}
                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full text-xs font-black
                    {{ $filter === $key ? 'bg-white/25' : 'bg-gray-100' }}">{{ $counts[$key] }}</span>
            </a>
        @endforeach
        @if($counts['terminated'] > 0)
            <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-red-50 text-red-600 border border-red-200">
                <span class="w-2 h-2 rounded-full bg-red-500"></span>{{ $counts['terminated'] }} terminated
            </span>
        @endif
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/60">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-teal-600 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <span class="text-sm font-bold text-gray-700">{{ $filter === 'all' ? 'All Leases' : ucfirst($filter).' Leases' }}</span>
            </div>
            <span class="text-xs text-gray-400 font-medium">{{ $leases->total() }} total</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tenant</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Unit / Property</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Period</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Rent</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Deposit</th>
                        <th class="px-4 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($leases as $lease)
                        @php
                            $sCfg = match($lease->status) {
                                'active'     => ['bg-emerald-100 text-emerald-700','bg-emerald-500'],
                                'expired'    => ['bg-gray-100 text-gray-600',      'bg-gray-400'],
                                'terminated' => ['bg-red-100 text-red-700',        'bg-red-500'],
                                default      => ['bg-gray-100 text-gray-600',      'bg-gray-400'],
                            };
                            $daysLeft = now()->diffInDays($lease->end_date, false);
                            $expiringSoon = $lease->status === 'active' && $daysLeft >= 0 && $daysLeft <= 30;
                        @endphp
                        <tr class="hover:bg-teal-50/30 transition-colors group">
                            {{-- Tenant --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-100 to-indigo-200 flex items-center justify-center flex-shrink-0">
                                        <span class="text-violet-700 font-black text-xs">{{ strtoupper(substr($lease->tenant->first_name ?? 'T',0,1)) }}</span>
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.tenants.show', $lease->tenant) }}"
                                           class="text-sm font-bold text-gray-800 hover:text-teal-700 transition-colors">
                                            {{ $lease->tenant->full_name ?? '—' }}
                                        </a>
                                        <p class="text-xs text-gray-400">{{ $lease->tenant->phone ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            {{-- Unit --}}
                            <td class="px-4 py-4">
                                <p class="text-sm font-bold text-gray-800">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-mono mr-1">{{ $lease->unit->unit_number }}</span>
                                </p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $lease->unit->property->name }}</p>
                            </td>
                            {{-- Period --}}
                            <td class="px-4 py-4">
                                <p class="text-xs font-semibold text-gray-700">{{ $lease->start_date->format('M d, Y') }}</p>
                                <p class="text-xs text-gray-400">→ {{ $lease->end_date->format('M d, Y') }}</p>
                                @if($expiringSoon)
                                    <span class="inline-flex items-center gap-1 mt-1 text-xs font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">
                                        ⚠ {{ $daysLeft }}d left
                                    </span>
                                @endif
                            </td>
                            {{-- Rent --}}
                            <td class="px-4 py-4">
                                <p class="text-sm font-black text-gray-800">KSH {{ number_format($lease->rent_amount) }}</p>
                                <p class="text-xs text-gray-400">/month</p>
                            </td>
                            {{-- Deposit --}}
                            <td class="px-4 py-4">
                                <p class="text-sm font-semibold text-gray-700">KSH {{ number_format($lease->deposit_amount) }}</p>
                                <span class="inline-flex items-center gap-1 text-xs font-bold mt-0.5 {{ $lease->deposit_paid ? 'text-emerald-600' : 'text-amber-600' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $lease->deposit_paid ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                    {{ $lease->deposit_paid ? 'Paid' : 'Unpaid' }}
                                </span>
                            </td>
                            {{-- Status --}}
                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $sCfg[0] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $sCfg[1] }}"></span>
                                    {{ ucfirst($lease->status) }}
                                </span>
                            </td>
                            {{-- Actions --}}
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-1 opacity-60 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.leases.show', $lease) }}"
                                       class="p-1.5 rounded-lg text-gray-500 hover:text-teal-600 hover:bg-teal-50 transition-colors" title="View">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.leases.edit', $lease) }}"
                                       class="p-1.5 rounded-lg text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.leases.destroy', $lease) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete this lease? The unit will be set back to vacant.')">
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
                                        <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <p class="text-sm font-semibold text-gray-500">No leases found</p>
                                    <a href="{{ route('admin.leases.create') }}" class="text-xs font-bold text-teal-600 hover:text-teal-800">+ Create first lease</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $leases->links() }}</div>

</x-admin-layout>
