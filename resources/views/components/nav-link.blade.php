@props(['active'])

@php
$classes = ($active ?? false)
    ? 'group relative inline-flex items-center px-6 py-3 rounded-full text-sm font-medium text-stone-800 bg-gradient-to-r from-stone-100 via-neutral-100 to-stone-100 border border-stone-200/60 shadow-sm backdrop-blur-sm transition-all duration-300 ease-out'
    : 'group relative inline-flex items-center px-6 py-3 rounded-full text-sm font-medium text-stone-600 hover:text-stone-800 hover:bg-gradient-to-r hover:from-stone-50 hover:via-neutral-50 hover:to-stone-50 hover:border hover:border-stone-200/40 hover:shadow-sm hover:backdrop-blur-sm transition-all duration-300 ease-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    @if ($active ?? false)
        <div class="absolute inset-0 rounded-full bg-gradient-to-r from-amber-100/20 via-orange-100/20 to-yellow-100/20 opacity-50"></div>
        <div class="absolute left-2 top-1/2 w-1 h-4 bg-gradient-to-b from-amber-400 to-orange-400 rounded-full transform -translate-y-1/2"></div>
    @endif
    
    <span class="relative z-10 tracking-wide font-light">{{ $slot }}</span>
    
    <div class="absolute inset-0 rounded-full bg-gradient-to-r from-transparent via-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
</a>
