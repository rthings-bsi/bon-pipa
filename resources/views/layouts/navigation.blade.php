<nav
    x-data="{ open: false, scrolled: false }"
    @scroll.window="scrolled = window.scrollY > 10"
    :class="{
        'shadow-2xl backdrop-blur-xl bg-white/95 border-neutral-200/30': scrolled,
        'bg-white/80 border-neutral-100/20': !scrolled
    }"
    class="fixed top-0 w-full z-50 border-b transition-all duration-500 ease-out"
>
    <!-- Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 sm:h-20">
            <!-- Left side -->
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0">
                    <a href="{{ route('dashboard') }}" class="flex items-center group">
                        <div class="relative">
                            <div class="p-2 sm:p-3 bg-gradient-to-br from-neutral-50 via-white to-neutral-100 rounded-xl sm:rounded-2xl shadow-lg border border-neutral-200/50 group-hover:shadow-xl transition-all duration-300">
                                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-9 w-9 sm:h-12 sm:w-12 object-contain">
                            </div>
                            <div class="absolute -inset-1 bg-gradient-to-br from-neutral-200/20 to-neutral-300/20 rounded-xl sm:rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        <div class="ml-3 sm:ml-4 hidden xs:block">
                            <span class="text-lg sm:text-xl font-bold text-neutral-800 tracking-tight">Bon Pipa</span>
                            <div class="text-xs text-neutral-500 uppercase tracking-widest font-medium hidden sm:block">Management</div>
                        </div>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex lg:ml-8 xl:ml-12 lg:space-x-1 xl:space-x-2">
                    @php
                        $navItems = [
                            ['route' => 'dashboard', 'active' => 'dashboard', 'label' => 'Dashboard', 'icon' => '<rect x="3" y="3" width="7" height="9" rx="1"></rect><rect x="14" y="3" width="7" height="5" rx="1"></rect><rect x="14" y="12" width="7" height="9" rx="1"></rect><rect x="3" y="16" width="7" height="5" rx="1"></rect>'],
                            ['route' => 'bon-pipa.index', 'active' => 'bon-pipa.*', 'label' => 'Bon Pipa', 'icon' => '<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line>'],
                            ['route' => 'validasi-wh.index', 'active' => 'validasi-wh.*', 'label' => 'Validasi WH', 'icon' => '<path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2z"></path><path d="m9 12 2 2 4-4"></path>'],
                        ];
                    @endphp

                    @foreach($navItems as $item)
                        <x-nav-link :href="route($item['route'])"
                                    :active="request()->routeIs($item['active'])"
                                    class="relative flex items-center px-3 xl:px-5 py-2.5 xl:py-3 text-sm font-semibold rounded-xl transition-all duration-300 group
                                           {{ request()->routeIs($item['active'])
                                                ? 'bg-gradient-to-r from-neutral-100 to-neutral-50 text-neutral-900 shadow-lg border border-neutral-200/50'
                                                : 'text-neutral-600 hover:text-neutral-900 hover:bg-neutral-50/80' }}">
                            @if(request()->routeIs($item['active']))
                                <div class="absolute inset-0 bg-gradient-to-r from-neutral-200/30 to-neutral-100/30 rounded-xl blur-sm"></div>
                            @endif
                            <svg xmlns="http://www.w3.org/2000/svg" class="relative h-4 w-4 mr-2 xl:mr-3 {{ request()->routeIs($item['active']) ? 'text-neutral-700' : 'text-neutral-500 group-hover:text-neutral-700' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                {!! $item['icon'] !!}
                            </svg>
                            <span class="relative hidden xl:inline">{{ $item['label'] }}</span>
                            <span class="relative xl:hidden">{{ explode(' ', $item['label'])[0] }}</span>
                        </x-nav-link>
                    @endforeach
                </div>
            </div>

            <!-- Right side - User dropdown -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="flex items-center px-3 sm:px-4 py-2.5 sm:py-3 text-sm font-semibold text-neutral-700 hover:text-neutral-900 hover:bg-neutral-50/80 rounded-xl transition-all duration-300 group">
                            <div class="relative">
                                <div class="h-8 w-8 sm:h-9 sm:w-9 bg-gradient-to-br from-neutral-300 to-neutral-400 rounded-lg sm:rounded-xl flex items-center justify-center text-white text-sm font-bold mr-2 sm:mr-3 shadow-lg group-hover:shadow-xl transition-all duration-300">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                                <div class="absolute -inset-0.5 bg-gradient-to-br from-neutral-200/30 to-neutral-300/30 rounded-lg sm:rounded-xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>
                            <span class="hidden md:block font-medium truncate max-w-32 lg:max-w-40">{{ Auth::user()->name }}</span>
                            <svg class="ml-1 sm:ml-2 h-4 w-4 transition-transform duration-300 group-hover:rotate-180" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- Profile + Logout -->
                        <div class="py-2 bg-white/95 backdrop-blur-xl border border-neutral-200/50 shadow-2xl rounded-2xl">
                            <div class="px-4 sm:px-5 py-3 sm:py-4 border-b border-neutral-100/80">
                                <div class="text-sm font-bold text-neutral-900 truncate">{{ Auth::user()->name }}</div>
                                <div class="text-xs sm:text-sm text-neutral-500 mt-0.5 truncate">{{ Auth::user()->email }}</div>
                            </div>

                            <div class="py-2">
                                <x-dropdown-link :href="route('profile.edit')" class="flex items-center px-4 sm:px-5 py-2.5 sm:py-3 text-sm font-medium text-neutral-700 hover:text-neutral-900 hover:bg-neutral-50/80 transition-all duration-200 mx-2 rounded-xl">
                                    <svg class="h-4 w-4 mr-3 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                                     onclick="event.preventDefault(); this.closest('form').submit();"
                                                     class="flex items-center px-4 sm:px-5 py-2.5 sm:py-3 text-sm font-medium text-red-600 hover:text-red-700 hover:bg-red-50/80 transition-all duration-200 mx-2 rounded-xl">
                                        <svg class="h-4 w-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013 3v1"></path>
                                        </svg>
                                        {{ __('Sign Out') }}
                                    </x-dropdown-link>
                                </form>
                            </div>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open"
                        class="p-2.5 rounded-xl text-neutral-600 hover:text-neutral-900 hover:bg-neutral-50/80 transition-all duration-300 group">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                        <path :class="{'hidden': open, 'inline-flex': !open }" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="open" x-cloak x-transition class="sm:hidden bg-white/95 backdrop-blur-xl border-t border-neutral-200/50 shadow-xl">
        <!-- mobile nav items -->
        <div class="px-4 py-4 space-y-1">
            @foreach($navItems as $item)
                <x-responsive-nav-link :href="route($item['route'])"
                                       :active="request()->routeIs($item['active'])"
                                       class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-300
                                              {{ request()->routeIs($item['active'])
                                                  ? 'bg-gradient-to-r from-neutral-100 to-neutral-50 text-neutral-900 shadow-lg border border-neutral-200/50'
                                                  : 'text-neutral-600 hover:text-neutral-900 hover:bg-neutral-50/80' }}">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5 mr-4 {{ request()->routeIs($item['active']) ? 'text-neutral-700' : 'text-neutral-500' }}"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        {!! $item['icon'] !!}
                    </svg>
                    {{ $item['label'] }}
                </x-responsive-nav-link>
            @endforeach
        </div>

        <!-- mobile user profile -->
        <div class="pt-3 pb-5 border-t border-neutral-200/50">
            <div class="px-4 mb-4 flex items-center">
                <div class="h-11 w-11 bg-gradient-to-br from-neutral-300 to-neutral-400 rounded-xl flex items-center justify-center text-white font-bold mr-4 shadow-lg">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-bold text-neutral-900 truncate">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-neutral-500 mt-0.5 truncate">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="px-4 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600 hover:text-red-700">
                        {{ __('Sign Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
