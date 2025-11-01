@props([
    'type' => 'submit',
    'icon' => false,
    'variant' => 'primary'
])

@php
$baseClasses = 'group relative inline-flex items-center justify-center gap-3 px-8 py-4 rounded-2xl font-medium text-sm tracking-wide transition-all duration-300 ease-out focus:outline-none focus:ring-4 active:scale-[0.97] backdrop-blur-sm';

$variants = [
    'primary' => 'bg-gradient-to-br from-stone-50 via-neutral-50 to-stone-100 text-stone-800 border border-stone-200/60 hover:from-stone-100 hover:via-neutral-100 hover:to-stone-200 hover:border-stone-300/80 hover:shadow-xl hover:shadow-stone-200/20 focus:ring-stone-200/50',
    'luxury' => 'bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50 text-amber-900 border border-amber-200/60 hover:from-amber-100 hover:via-orange-100 hover:to-yellow-100 hover:border-amber-300/80 hover:shadow-xl hover:shadow-amber-200/20 focus:ring-amber-200/50',
    'elegant' => 'bg-gradient-to-br from-slate-50 via-gray-50 to-neutral-50 text-slate-800 border border-slate-200/60 hover:from-slate-100 hover:via-gray-100 hover:to-neutral-100 hover:border-slate-300/80 hover:shadow-xl hover:shadow-slate-200/20 focus:ring-slate-200/50'
];

$classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

<button {{ $attributes->merge([
    'type' => $type,
    'class' => $classes
]) }}>
    <div class="absolute inset-0 rounded-2xl bg-gradient-to-br from-white/40 via-transparent to-white/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
    
    @if ($icon)
        <svg class="relative z-10 w-4 h-4 text-current group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    @endif
    
    <span class="relative z-10 font-light tracking-wider">{{ $slot }}</span>
    
    <div class="absolute inset-0 rounded-2xl bg-gradient-to-r from-transparent via-white/10 to-transparent opacity-0 group-hover:opacity-100 group-hover:animate-pulse transition-opacity duration-500"></div>
</button>
