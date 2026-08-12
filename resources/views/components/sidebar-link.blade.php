@props(['route', 'match', 'color' => 'indigo', 'label'])

@php
    $active = request()->routeIs($match);

    // Map color names to Tailwind classes (active bg, icon bg, hover icon bg)
    $colorMap = [
        'blue'    => ['bg-blue-600',    'bg-blue-500/40',   'group-hover:bg-blue-500/20'],
        'violet'  => ['bg-violet-600',  'bg-violet-500/40', 'group-hover:bg-violet-500/20'],
        'cyan'    => ['bg-cyan-600',    'bg-cyan-500/40',   'group-hover:bg-cyan-500/20'],
        'amber'   => ['bg-amber-600',   'bg-amber-500/40',  'group-hover:bg-amber-500/20'],
        'emerald' => ['bg-emerald-600', 'bg-emerald-500/40','group-hover:bg-emerald-500/20'],
        'purple'  => ['bg-purple-600',  'bg-purple-500/40', 'group-hover:bg-purple-500/20'],
        'teal'    => ['bg-teal-600',    'bg-teal-500/40',   'group-hover:bg-teal-500/20'],
        'red'     => ['bg-red-600',     'bg-red-500/40',    'group-hover:bg-red-500/20'],
        'sky'     => ['bg-sky-600',     'bg-sky-500/40',    'group-hover:bg-sky-500/20'],
        'green'   => ['bg-green-600',   'bg-green-500/40',  'group-hover:bg-green-500/20'],
        'orange'  => ['bg-orange-600',  'bg-orange-500/40', 'group-hover:bg-orange-500/20'],
        'pink'    => ['bg-pink-600',    'bg-pink-500/40',   'group-hover:bg-pink-500/20'],
        'yellow'  => ['bg-yellow-600',  'bg-yellow-500/40', 'group-hover:bg-yellow-500/20'],
        'slate'   => ['bg-slate-600',   'bg-slate-500/40',  'group-hover:bg-slate-500/20'],
        'indigo'  => ['bg-indigo-600',  'bg-indigo-500/40', 'group-hover:bg-indigo-500/20'],
    ];

    $c = $colorMap[$color] ?? $colorMap['indigo'];
@endphp

<a href="{{ route($route) }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-150 group relative
       {{ $active
           ? $c[0] . ' text-white shadow-lg'
           : 'text-slate-400 hover:text-white' }}">

    {{-- Active left indicator bar --}}
    @if ($active)
        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-white/60"></span>
    @endif

    {{-- Icon tile --}}
    <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 transition-all
        {{ $active ? $c[1] : 'bg-white/5 ' . $c[2] }}">
        {{ $slot }}
    </span>

    {{-- Label --}}
    <span class="truncate">{{ $label }}</span>
</a>
