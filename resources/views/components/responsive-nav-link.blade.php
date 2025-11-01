@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full pl-6 pr-5 py-4 border-l-4 border-rose-400 text-left text-base font-medium text-slate-700 bg-gradient-to-r from-rose-50/80 to-pink-50/60 backdrop-blur-sm focus:outline-none focus:bg-gradient-to-r focus:from-rose-100/90 focus:to-pink-100/70 focus:border-rose-500 transition-all duration-300 ease-out shadow-sm'
            : 'block w-full pl-6 pr-5 py-4 border-l-4 border-transparent text-left text-base font-medium text-slate-500 hover:text-slate-700 hover:bg-gradient-to-r hover:from-slate-50/60 hover:to-stone-50/40 hover:border-slate-300 hover:backdrop-blur-sm focus:outline-none focus:text-slate-700 focus:bg-gradient-to-r focus:from-slate-100/70 focus:to-stone-100/50 focus:border-slate-400 transition-all duration-300 ease-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>