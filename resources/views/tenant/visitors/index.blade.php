<x-tenant-layout>
    <x-slot name="title">Visitor Management</x-slot>

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Visitor Management</h2>
            <p class="text-sm text-slate-500 mt-0.5">Track and manage all registered visitors to your unit</p>
        </div>
        <a href="{{ route('tenant.visitors.create') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-sm hover:shadow-md transition-all"
            style="background: linear-gradient(135deg, #059669, #0f766e);">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Register Visitor
        </a>
    </div>

    @php
        $total    = $visitors->count();
        $pending  = $visitors->where('status', 'pending')->count();
        $approved = $visitors->where('status', 'approved')->count();
        $checkedIn= $visitors->where('status', 'checked_in')->count();
    @endphp

    {{-- Stats row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                style="background: linear-gradient(135deg, #dbeafe, #ede9fe);">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </span>
            <div>
                <p class="text-2xl font-bold text-slate-800">{{ $total }}</p>
                <p class="text-xs text-slate-400 font-medium">Total Visitors</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-amber-50">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
            <div>
                <p class="text-2xl font-bold text-slate-800">{{ $pending }}</p>
                <p class="text-xs text-slate-400 font-medium">Pending</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-emerald-50">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
            <div>
                <p class="text-2xl font-bold text-slate-800">{{ $approved }}</p>
                <p class="text-xs text-slate-400 font-medium">Approved</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-sky-50">
                <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
            </span>
            <div>
                <p class="text-2xl font-bold text-slate-800">{{ $checkedIn }}</p>
                <p class="text-xs text-slate-400 font-medium">Checked In</p>
            </div>
        </div>
    </div>

    {{-- Visitors list --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">All Visitors</h3>
            <span class="text-xs text-slate-400 font-medium">{{ $total }} {{ Str::plural('record', $total) }}</span>
        </div>

        @forelse($visitors as $visitor)
            @php
                $statusMap = [
                    'pending'     => ['bg' => 'bg-amber-100',   'text' => 'text-amber-700',   'dot' => 'bg-amber-400',   'label' => 'Pending'],
                    'approved'    => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'dot' => 'bg-emerald-400', 'label' => 'Approved'],
                    'checked_in'  => ['bg' => 'bg-sky-100',     'text' => 'text-sky-700',     'dot' => 'bg-sky-400',     'label' => 'Checked In'],
                    'checked_out' => ['bg' => 'bg-slate-100',   'text' => 'text-slate-600',   'dot' => 'bg-slate-400',   'label' => 'Checked Out'],
                    'rejected'    => ['bg' => 'bg-rose-100',    'text' => 'text-rose-700',    'dot' => 'bg-rose-400',    'label' => 'Rejected'],
                ];
                $s = $statusMap[$visitor->status] ?? $statusMap['pending'];

                $visitDate = \Carbon\Carbon::parse($visitor->visit_date);
                $isToday   = $visitDate->isToday();
                $isPast    = $visitDate->isPast() && !$isToday;
                $isFuture  = $visitDate->isFuture();
            @endphp

            <div class="flex flex-col sm:flex-row sm:items-center gap-4 px-6 py-4 border-b border-slate-50 hover:bg-slate-50/70 transition-colors last:border-0">

                {{-- Avatar + Name --}}
                <div class="flex items-center gap-4 flex-1 min-w-0">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center text-white text-sm font-bold flex-shrink-0"
                        style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                        {{ strtoupper(substr($visitor->visitor_name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800 truncate">{{ $visitor->visitor_name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ $visitor->phone }}</p>
                    </div>
                </div>

                {{-- Visit date + time --}}
                <div class="flex items-center gap-2 sm:w-40 flex-shrink-0">
                    <span class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0
                        {{ $isToday ? 'bg-emerald-100' : ($isPast ? 'bg-slate-100' : 'bg-indigo-50') }}">
                        <svg class="w-3.5 h-3.5 {{ $isToday ? 'text-emerald-500' : ($isPast ? 'text-slate-400' : 'text-indigo-400') }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-semibold {{ $isToday ? 'text-emerald-600' : 'text-slate-700' }}">
                            {{ $isToday ? 'Today' : $visitDate->format('d M Y') }}
                        </p>
                        <p class="text-xs text-slate-400">
                            @if($visitor->visit_time)
                                {{ \Carbon\Carbon::parse($visitor->visit_time)->format('g:i A') }}
                            @else
                                —
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Purpose --}}
                <div class="hidden lg:block flex-1 min-w-0 px-2">
                    <p class="text-xs text-slate-500 truncate">{{ $visitor->purpose }}</p>
                </div>

                {{-- Pass code --}}
                <div class="flex-shrink-0">
                    @if($visitor->pass_code)
                        <span class="inline-flex items-center gap-1.5 font-mono text-xs font-bold tracking-widest px-3 py-1.5 rounded-lg bg-slate-800 text-emerald-400">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                            {{ $visitor->pass_code }}
                        </span>
                    @else
                        <span class="text-xs text-slate-300">No pass</span>
                    @endif
                </div>

                {{-- Status badge --}}
                <div class="flex-shrink-0">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $s['bg'] }} {{ $s['text'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $s['dot'] }}"></span>
                        {{ $s['label'] }}
                    </span>
                </div>
            </div>

        @empty
            <div class="flex flex-col items-center justify-center py-20 px-6 text-center">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-4"
                    style="background: linear-gradient(135deg, #f1f5f9, #e2e8f0);">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-slate-600">No visitors registered yet</p>
                <p class="text-xs text-slate-400 mt-1 mb-5">Register a visitor to generate a secure pass code.</p>
                <a href="{{ route('tenant.visitors.create') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white"
                    style="background: linear-gradient(135deg, #059669, #0f766e);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Register First Visitor
                </a>
            </div>
        @endforelse
    </div>

</x-tenant-layout>
