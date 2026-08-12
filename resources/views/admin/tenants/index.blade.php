<x-admin-layout>
    <x-slot name="title">Tenants</x-slot>

    @php
        $total    = \App\Models\Tenant::count();
        $active   = \App\Models\Tenant::where('is_active', true)->count();
        $inactive = $total - $active;
    @endphp

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-violet-600 via-indigo-600 to-blue-700 px-8 py-7 mb-8 shadow-xl">
        <div class="absolute -top-10 -right-10 w-56 h-56 rounded-full bg-white/10"></div>
        <div class="absolute top-4 right-44 w-14 h-14 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-8 -left-6 w-40 h-40 rounded-full bg-white/5"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full backdrop-blur-sm mb-2 inline-block">People</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Tenants</h1>
                <p class="text-indigo-100 text-sm mt-1">Manage all registered tenants in your properties</p>
                <div class="flex items-center gap-6 mt-4">
                    <div><p class="text-3xl font-black text-white">{{ $total }}</p><p class="text-xs text-indigo-200 mt-0.5">Total</p></div>
                    <div class="w-px h-10 bg-white/30"></div>
                    <div><p class="text-3xl font-black text-white">{{ $active }}</p><p class="text-xs text-indigo-200 mt-0.5">Active</p></div>
                    <div class="w-px h-10 bg-white/30"></div>
                    <div><p class="text-3xl font-black text-white">{{ $inactive }}</p><p class="text-xs text-indigo-200 mt-0.5">Inactive</p></div>
                </div>
            </div>
            <a href="{{ route('admin.tenants.create') }}"
               class="inline-flex items-center gap-2 bg-white text-violet-700 hover:bg-violet-50 font-bold px-5 py-3 rounded-2xl shadow-lg hover:shadow-xl transition-all text-sm flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                Add Tenant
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
                <div class="w-7 h-7 rounded-lg bg-violet-600 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <span class="text-sm font-bold text-gray-700">All Tenants</span>
            </div>
            <span class="text-xs text-gray-400 font-medium">{{ $tenants->total() }} total</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tenant</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Unit</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Occupation</th>
                        <th class="px-4 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($tenants as $tenant)
                        @php
                            $colors = [
                                'from-violet-100 to-purple-200 text-violet-700',
                                'from-blue-100 to-indigo-200 text-blue-700',
                                'from-emerald-100 to-teal-200 text-emerald-700',
                                'from-rose-100 to-pink-200 text-rose-700',
                                'from-amber-100 to-orange-200 text-amber-700',
                                'from-cyan-100 to-sky-200 text-cyan-700',
                            ];
                            $c = $colors[$loop->index % count($colors)];
                        @endphp
                        <tr class="hover:bg-violet-50/30 transition-colors group">

                            {{-- Tenant --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($tenant->photo)
                                        <img src="{{ asset('storage/'.$tenant->photo) }}" alt="{{ $tenant->full_name }}"
                                             class="w-10 h-10 rounded-2xl object-cover border-2 border-white shadow-sm flex-shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br {{ $c }} flex items-center justify-center flex-shrink-0 shadow-sm">
                                            <span class="font-black text-sm">{{ strtoupper(substr($tenant->first_name,0,1).substr($tenant->last_name,0,1)) }}</span>
                                        </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('admin.tenants.show', $tenant) }}"
                                           class="text-sm font-bold text-gray-800 hover:text-violet-700 transition-colors">
                                            {{ $tenant->full_name }}
                                        </a>
                                        <p class="text-xs text-gray-400">Joined {{ $tenant->created_at->format('M Y') }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Contact --}}
                            <td class="px-4 py-4">
                                <p class="text-sm text-gray-700 font-medium">{{ $tenant->email }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $tenant->phone ?? '—' }}</p>
                            </td>

                            {{-- ID --}}
                            <td class="px-4 py-4">
                                @if($tenant->id_number)
                                    <p class="text-xs font-mono font-bold text-gray-700">{{ $tenant->id_number }}</p>
                                    <p class="text-xs text-gray-400">{{ ucwords(str_replace('_',' ',$tenant->id_type ?? '—')) }}</p>
                                @else
                                    <span class="text-gray-400 text-sm">—</span>
                                @endif
                            </td>

                            {{-- Unit --}}
                            <td class="px-4 py-4">
                                @if($tenant->activeLease?->unit)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-teal-50 text-teal-700 text-xs font-mono font-bold">
                                        {{ $tenant->activeLease->unit->unit_number }}
                                    </span>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $tenant->activeLease->unit->property->name ?? '' }}</p>
                                @else
                                    <span class="inline-flex items-center gap-1 text-xs text-gray-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>Unassigned
                                    </span>
                                @endif
                            </td>

                            {{-- Occupation --}}
                            <td class="px-4 py-4">
                                <p class="text-sm text-gray-600">{{ $tenant->occupation ?? '—' }}</p>
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold
                                    {{ $tenant->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-600' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $tenant->is_active ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                    {{ $tenant->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-1 opacity-60 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.tenants.show', $tenant) }}"
                                       class="p-1.5 rounded-lg text-gray-500 hover:text-violet-600 hover:bg-violet-50 transition-colors" title="View">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.tenants.edit', $tenant) }}"
                                       class="p-1.5 rounded-lg text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.tenants.destroy', $tenant) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete {{ addslashes($tenant->full_name) }}? This will also remove their user account.')">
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
                                        <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                    <p class="text-sm font-semibold text-gray-500">No tenants found</p>
                                    <a href="{{ route('admin.tenants.create') }}" class="text-xs font-bold text-violet-600 hover:text-violet-800">+ Add first tenant</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $tenants->links() }}</div>

</x-admin-layout>
