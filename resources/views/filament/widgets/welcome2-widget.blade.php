<x-filament-widgets::widget>
    <x-filament::section>
        <div class="filament-widget-card flex flex-col sm:flex-row items-center gap-6 p-6 rounded-xl shadow-lg dark:bg-gray-800/80 transition-all duration-300 hover:shadow-xl hover:-translate-y-0.5">
            <!-- Icon -->
            <div class="rounded-full bg-primary-100 dark:bg-primary-900/30 p-4 text-primary-600 dark:text-primary-400 transition-all duration-300 hover:bg-primary-600 hover:text-white transform group-hover:scale-110">
                <x-heroicon-o-calendar class="h-7 w-7" />
            </div>

            <!-- Text Content -->
            <div class="flex-1 space-y-2.5 text-center sm:text-left">
                <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">
                    Welcome to Reservasi System
                </h2>

                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    This is your central dashboard to manage all your reservations, users, and application settings with ease.
                </p>

                <!-- CTA Button -->
                <div class="pt-3">
                    <x-filament::button
                        size="md"
                        icon="heroicon-o-arrow-right"
                        tag="a"
                        href="/user/validasi-whs"
                        class="inline-flex items-center transition-all duration-300 hover:scale-105">
                        Cek Reservation
                    </x-filament::button>
                </div>
            </div>
        </div>
    </x-filament::section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const widget = document.querySelector('.filament-widget-card');

                // Fade-in animation
                if (widget) {
                    widget.classList.add('opacity-0', 'translate-y-4');
                    setTimeout(() => {
                        widget.classList.remove('opacity-0', 'translate-y-4');
                        widget.classList.add('opacity-100', 'translate-y-0');
                    }, 150);
                }

                // Pulse effect for icon
                const iconContainer = document.querySelector('.filament-widget-card div:first-child');
                if (iconContainer) {
                    setInterval(() => {
                        iconContainer.classList.add('animate-pulse-custom');
                        setTimeout(() => {
                            iconContainer.classList.remove('animate-pulse-custom');
                        }, 1000);
                    }, 4000);
                }
            });
        </script>
    @endpush

    @push('styles')
        <style>
            .filament-widget-card {
                @apply transition-all duration-300 ease-in-out;
            }

            .animate-pulse-custom {
                animation: pulse-custom 1s cubic-bezier(0.4, 0, 0.6, 1);
            }

            @keyframes pulse-custom {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.08); }
            }

            .opacity-0 {
                opacity: 0;
            }

            .opacity-100 {
                opacity: 1;
            }

            .translate-y-4 {
                transform: translateY(16px);
            }

            .translate-y-0 {
                transform: translateY(0);
            }
        </style>
    @endpush
</x-filament-widgets::widget>