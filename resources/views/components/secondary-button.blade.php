<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-8 py-3.5 bg-gradient-to-r from-slate-100 to-stone-100 border border-slate-200/60 rounded-2xl font-medium text-sm text-slate-600 tracking-wide shadow-md hover:shadow-xl hover:from-slate-200 hover:to-stone-200 hover:border-slate-300/70 hover:scale-105 focus:outline-none focus:ring-4 focus:ring-slate-300/30 focus:shadow-2xl active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 ease-out backdrop-blur-sm']) }}>
    {{ $slot }}
</button>
