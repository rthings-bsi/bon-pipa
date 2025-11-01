@if ($status)
    <div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-50 via-teal-50 to-green-50 border border-emerald-200/60 p-6 shadow-lg shadow-emerald-100/20 backdrop-blur-sm mb-6']) }}>
        <div class="flex items-start space-x-4">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-100 to-teal-100 rounded-xl flex items-center justify-center border border-emerald-200/30">
                    <svg class="h-5 w-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </div>
            <div class="flex-1">
                <h4 class="text-sm font-medium text-emerald-800 mb-1">Success</h4>
                <p class="text-sm text-emerald-700 font-light leading-relaxed">
                    {{ $status }}
                </p>
            </div>
        </div>

        <!-- Decorative elements -->
        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-emerald-100/30 to-teal-100/30 rounded-full -translate-y-12 translate-x-12"></div>
        <div class="absolute bottom-0 left-0 w-16 h-16 bg-gradient-to-tr from-teal-100/20 to-emerald-100/20 rounded-full translate-y-8 -translate-x-8"></div>
        <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-emerald-300 to-transparent"></div>
    </div>
@endif
{{-- Modern Soft Luxury UI Components --}}
@if (isset($showHeader) && $showHeader)
    <div class="bg-gradient-to-br from-slate-50 via-white to-stone-50 min-h-screen">
        {{-- Navigation Header --}}
        <nav class="backdrop-blur-md bg-white/80 border-b border-stone-200/50 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 sm:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center space-x-8">
                        <h1 class="text-xl font-light text-stone-800 tracking-wide">Reservasi</h1>
                        <div class="hidden md:flex space-x-6">
                            <a href="#" class="text-stone-600 hover:text-stone-900 text-sm font-medium transition-colors">Dashboard</a>
                            <a href="#" class="text-stone-600 hover:text-stone-900 text-sm font-medium transition-colors">Bookings</a>
                            <a href="#" class="text-stone-600 hover:text-stone-900 text-sm font-medium transition-colors">Calendar</a>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button class="p-2 rounded-full hover:bg-stone-100 transition-colors">
                            <svg class="w-5 h-5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5z"/>
                            </svg>
                        </button>
                        <div class="w-8 h-8 bg-gradient-to-br from-stone-400 to-stone-600 rounded-full"></div>
                    </div>
                </div>
            </div>
        </nav>

        {{-- Main Content Area --}}
        <main class="max-w-7xl mx-auto px-6 sm:px-8 py-12">
            {{-- Hero Section --}}
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-light text-stone-900 mb-6 tracking-tight">
                    Elegant <span class="text-stone-600">Reservations</span>
                </h2>
                <p class="text-lg text-stone-600 max-w-2xl mx-auto leading-relaxed">
                    Experience seamless booking with our refined interface designed for modern hospitality.
                </p>
            </div>

            {{-- Feature Cards --}}
            <div class="grid md:grid-cols-3 gap-8 mb-16">
                <div class="group bg-white/60 backdrop-blur-sm rounded-2xl p-8 border border-stone-200/50 hover:shadow-xl hover:shadow-stone-200/20 transition-all duration-500">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-100 to-amber-200 rounded-xl mb-6 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-medium text-stone-900 mb-3">Smart Scheduling</h3>
                    <p class="text-stone-600 leading-relaxed">Intelligent booking system that adapts to your preferences and availability.</p>
                </div>

                <div class="group bg-white/60 backdrop-blur-sm rounded-2xl p-8 border border-stone-200/50 hover:shadow-xl hover:shadow-stone-200/20 transition-all duration-500">
                    <div class="w-12 h-12 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-xl mb-6 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-medium text-stone-900 mb-3">Instant Confirmation</h3>
                    <p class="text-stone-600 leading-relaxed">Real-time booking confirmation with automated guest communication.</p>
                </div>

                <div class="group bg-white/60 backdrop-blur-sm rounded-2xl p-8 border border-stone-200/50 hover:shadow-xl hover:shadow-stone-200/20 transition-all duration-500">
                    <div class="w-12 h-12 bg-gradient-to-br from-violet-100 to-violet-200 rounded-xl mb-6 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-violet-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-medium text-stone-900 mb-3">Analytics Dashboard</h3>
                    <p class="text-stone-600 leading-relaxed">Comprehensive insights and reporting for better business decisions.</p>
                </div>
            </div>

            {{-- CTA Section --}}
            <div class="bg-gradient-to-br from-stone-900 via-stone-800 to-stone-900 rounded-3xl p-12 text-center text-white relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-3xl font-light mb-4 tracking-wide">Ready to Transform Your Business?</h3>
                    <p class="text-stone-300 mb-8 max-w-md mx-auto">Join thousands of businesses using our elegant reservation system.</p>
                    <button class="bg-white text-stone-900 px-8 py-3 rounded-full font-medium hover:bg-stone-100 transition-colors shadow-lg">
                        Get Started Today
                    </button>
                </div>
                <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-white/5 to-transparent rounded-full -translate-y-32 translate-x-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-gradient-to-tr from-white/5 to-transparent rounded-full translate-y-24 -translate-x-24"></div>
            </div>
        </main>
    </div>
@endif