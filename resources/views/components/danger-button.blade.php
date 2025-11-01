@props(['type' => 'submit', 'variant' => 'soft'])

@php
$baseClasses = 'group relative inline-flex items-center justify-center gap-3 px-8 py-4 rounded-2xl font-medium text-sm tracking-wide transition-all duration-300 ease-out focus:outline-none focus:ring-4 active:scale-[0.97] backdrop-blur-sm';

$variants = [
    'soft' => 'bg-gradient-to-br from-rose-50 via-pink-50 to-red-50 text-rose-800 border border-rose-200/60 hover:from-rose-100 hover:via-pink-100 hover:to-red-100 hover:border-rose-300/80 hover:shadow-xl hover:shadow-rose-200/20 focus:ring-rose-200/50',
    'elegant' => 'bg-white/80 backdrop-blur-xl border border-rose-200/30 text-rose-700 hover:bg-white/90 hover:border-rose-300/50 hover:shadow-2xl hover:shadow-rose-500/15 focus:ring-rose-200/40',
    'luxury' => 'bg-gradient-to-br from-red-50 via-rose-50 to-pink-50 text-red-800 border border-red-200/60 hover:from-red-100 hover:via-rose-100 hover:to-pink-100 hover:border-red-300/80 hover:shadow-xl hover:shadow-red-200/20 focus:ring-red-200/50'
];

$classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['soft']);
@endphp

<button {{ $attributes->merge([
    'type' => $type,
    'class' => $classes
]) }}>
    <div class="absolute inset-0 rounded-2xl bg-gradient-to-br from-white/40 via-transparent to-white/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

    <span class="relative z-10 font-light tracking-wider flex items-center gap-2">
        <svg class="w-4 h-4 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.664-.833-2.464 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
        </svg>
        {{ $slot }}
    </span>

    <div class="absolute inset-0 rounded-2xl bg-gradient-to-r from-transparent via-white/10 to-transparent opacity-0 group-hover:opacity-100 group-hover:animate-pulse transition-opacity duration-500"></div>
</button>
