<x-admin-layout>
    <x-slot name="title">Property Categories</x-slot>

    {{-- ── Hero Header ──────────────────────────────────────────────────── --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-blue-600 to-cyan-500 p-8 mb-8 shadow-lg">
        {{-- Decorative circles --}}
        <div class="absolute -top-8 -right-8 w-48 h-48 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-10 -left-6 w-36 h-36 rounded-full bg-white/5"></div>
        <div class="absolute top-4 right-32 w-16 h-16 rounded-full bg-white/10"></div>

        <div class="relative flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full backdrop-blur-sm">Admin Panel</span>
                </div>
                <h1 class="text-3xl font-extrabold text-white tracking-tight">Property Categories</h1>
                <p class="text-blue-100 mt-1 text-sm">Manage and organise your property classifications</p>

                <div class="flex items-center gap-6 mt-5">
                    <div class="text-center">
                        <p class="text-3xl font-bold text-white">{{ $categories->total() }}</p>
                        <p class="text-xs text-blue-200 mt-0.5">Total Categories</p>
                    </div>
                    <div class="w-px h-10 bg-white/30"></div>
                    <div class="text-center">
                        <p class="text-3xl font-bold text-white">{{ $categories->sum(fn($c) => $c->properties_count ?? 0) }}</p>
                        <p class="text-xs text-blue-200 mt-0.5">Linked Properties</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.property-categories.create') }}"
               class="inline-flex items-center gap-2 bg-white text-blue-700 hover:bg-blue-50 font-bold px-5 py-3 rounded-2xl shadow-lg hover:shadow-xl transition-all text-sm flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                New Category
            </a>
        </div>
    </div>


    {{-- Flash messages --}}
    @if (session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3.5 rounded-2xl mb-6 shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-5 py-3.5 rounded-2xl mb-6 shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <span class="text-sm font-semibold">{{ session('error') }}</span>
        </div>
    @endif

    @php
        // Cycle through rich gradient palettes for each card
        $palettes = [
            ['from-violet-500 to-purple-600',  'bg-violet-100 text-violet-700',  'text-violet-600'],
            ['from-blue-500 to-indigo-600',     'bg-blue-100 text-blue-700',      'text-blue-600'],
            ['from-emerald-500 to-teal-600',    'bg-emerald-100 text-emerald-700','text-emerald-600'],
            ['from-orange-500 to-amber-500',    'bg-orange-100 text-orange-700',  'text-orange-600'],
            ['from-rose-500 to-pink-600',       'bg-rose-100 text-rose-700',      'text-rose-600'],
            ['from-cyan-500 to-sky-600',        'bg-cyan-100 text-cyan-700',      'text-cyan-600'],
            ['from-fuchsia-500 to-purple-600',  'bg-fuchsia-100 text-fuchsia-700','text-fuchsia-600'],
            ['from-lime-500 to-green-600',      'bg-lime-100 text-lime-700',      'text-lime-600'],
        ];
    @endphp


    @if ($categories->isEmpty())
        {{-- Empty State --}}
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-blue-100 to-indigo-200 flex items-center justify-center mb-5 shadow-md">
                <svg class="w-10 h-10 text-indigo-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6a1.125 1.125 0 01-1.125-1.125v-3.75zM14.25 8.625c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v8.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 01-1.125-1.125v-8.25zM3.75 16.125c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 01-1.125-1.125v-2.25z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-700">No categories yet</h3>
            <p class="text-sm text-gray-400 mt-2 max-w-xs">Create your first property category to start organising your properties.</p>
            <a href="{{ route('admin.property-categories.create') }}"
               class="mt-6 inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-3 rounded-2xl text-sm font-bold shadow-lg hover:shadow-xl transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Create First Category
            </a>
        </div>

    @else
        {{-- ── Category Cards Grid ───────────────────────────────────────── --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
            @foreach ($categories as $index => $category)
                @php
                    $palette = $palettes[$index % count($palettes)];
                    $propCount = $category->properties_count ?? $category->properties->count();
                @endphp
                <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden transition-all duration-300 hover:-translate-y-1 flex flex-col">

                    {{-- Card top gradient banner --}}
                    <div class="relative h-24 bg-gradient-to-br {{ $palette[0] }} flex items-center px-5">
                        {{-- Decorative circle --}}
                        <div class="absolute -bottom-6 -right-4 w-24 h-24 rounded-full bg-white/10"></div>
                        <div class="absolute top-2 right-3 w-10 h-10 rounded-full bg-white/10"></div>

                        {{-- Avatar or image --}}
                        @if ($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}"
                                 alt="{{ $category->name }}"
                                 class="w-14 h-14 rounded-2xl object-cover border-2 border-white/80 shadow-lg flex-shrink-0">
                        @else
                            <div class="w-14 h-14 rounded-2xl bg-white/25 backdrop-blur-sm flex items-center justify-center border-2 border-white/40 shadow-lg flex-shrink-0">
                                <span class="text-white font-black text-2xl">{{ strtoupper(substr($category->name, 0, 1)) }}</span>
                            </div>
                        @endif

                        {{-- Property count badge --}}
                        <div class="ml-auto relative z-10">
                            <span class="inline-flex items-center gap-1 bg-white/25 backdrop-blur-sm border border-white/30 text-white text-xs font-bold px-2.5 py-1.5 rounded-xl">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                                {{ $propCount }} {{ Str::plural('property', $propCount) }}
                            </span>
                        </div>
                    </div>

                    {{-- Card body --}}
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <h3 class="text-base font-bold text-gray-800 group-hover:text-indigo-700 transition-colors leading-tight">
                                {{ $category->name }}
                            </h3>
                            <span class="inline-block px-2 py-0.5 rounded-lg {{ $palette[1] }} text-xs font-mono flex-shrink-0">
                                {{ $category->slug }}
                            </span>
                        </div>

                        @if ($category->description)
                            <p class="text-xs text-gray-500 leading-relaxed flex-1">{{ Str::limit($category->description, 80) }}</p>
                        @else
                            <p class="text-xs text-gray-300 italic flex-1">No description provided.</p>
                        @endif

                        {{-- Card footer actions --}}
                        <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                            <div class="flex items-center gap-1">
                                <a href="{{ route('admin.property-categories.show', $category) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    View
                                </a>
                                <a href="{{ route('admin.property-categories.edit', $category) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Edit
                                </a>
                            </div>
                            <form action="{{ route('admin.property-categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Delete \'{{ addslashes($category->name) }}\'? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-2">
            {{ $categories->links() }}
        </div>
    @endif

</x-admin-layout>
