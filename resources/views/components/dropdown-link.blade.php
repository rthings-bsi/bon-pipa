<a {{ $attributes->merge(['class' => 'dropdown-link']) }}>{{ $slot }}</a>

<style>
    .dropdown-link {
        @apply relative block w-full px-4 py-3 text-left text-sm font-medium text-slate-700
               bg-white border-b border-slate-100 last:border-b-0
               hover:bg-gradient-to-r hover:from-rose-50 hover:to-amber-50
               hover:text-slate-900 hover:pl-6
               focus:outline-none focus:ring-2 focus:ring-inset focus:ring-rose-200
               transition-all duration-200 ease-out
               overflow-hidden;
    }

    .dropdown-link:before {
        content: '';
        @apply absolute left-0 top-0 w-1 h-full bg-gradient-to-b from-rose-400 to-amber-400
               transform -translate-x-full transition-transform duration-200;
    }

    .dropdown-link:hover:before {
        @apply transform translate-x-0;
    }

    /* Ensure parent dropdown container has proper styling */
    .dropdown-menu {
        @apply absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg
               border border-slate-200 py-1 z-50 max-h-64 overflow-y-auto;
    }
</style>