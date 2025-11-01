<x-filament-widgets::widget>
    <x-filament::section>
        <div class="filament-widget-card flex flex-col sm:flex-row items-center gap-4 p-4 transition-all rounded-xl shadow dark:bg-gray-800">
            <!-- Icon -->
            <div class="rounded-full bg-primary-500/10 p-4 text-primary-500 icon-container">
                <x-heroicon-o-calendar class="h-6 w-6" />
            </div>

            <!-- Text Content -->
            <div class="flex-1 space-y-2 text-center sm:text-left">
                <h2 class="text-lg font-bold tracking-tight text-gray-950 dark:text-white">
                    Welcome to Reservasi System
                </h2>

                <p class="text-sm text-gray-500 dark:text-gray-400">
                    This is your central dashboard to manage all your reservations, users, and application settings with ease.
                </p>

                <!-- CTA Button -->
                <div class="pt-2 flex justify-center sm:justify-start">
                    <x-filament::button size="sm" icon="heroicon-o-plus" tag="a" href="/user/bon-pipas">
                        New Reservation
                    </x-filament::button>
                </div>
            </div>
        </div>
    </x-filament::section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Perlahan munculkan widget
                const widget = document.querySelector('.filament-widget-card');
                if (widget) {
                    widget.style.opacity = '0';
                    widget.style.transform = 'translateY(10px)';
                    setTimeout(() => {
                        widget.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
                        widget.style.opacity = '1';
                        widget.style.transform = 'translateY(0)';
                    }, 100);
                }

                // Animasi icon
                const iconContainer = document.querySelector('.icon-container');
                if (iconContainer) {
                    setInterval(() => {
                        iconContainer.classList.add('pulse-animation');
                        setTimeout(() => {
                            iconContainer.classList.remove('pulse-animation');
                        }, 1000);
                    }, 3000);
                }
            });
        </script>
    @endpush

    @push('styles')
        <style>
            .filament-widget-card {
                transition: all 0.3s ease;
            }

            .filament-widget-card:hover {
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                transform: translateY(-2px);
            }

            .icon-container {
                transition: all 0.3s ease;
            }

            .filament-widget-card:hover .icon-container {
                transform: scale(1.1);
                background-color: var(--primary-500);
                color: white;
            }

            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.05); }
                100% { transform: scale(1); }
            }

            .pulse-animation {
                animation: pulse 1s ease;
            }
        </style>
    @endpush
</x-filament-widgets::widget>