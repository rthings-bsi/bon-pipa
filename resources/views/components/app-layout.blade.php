<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Bon Pipa System') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="icon" type="image/x-icon" href="/images/favicon.ico">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        :root {
            --primary-50: #fefefe;
            --primary-100: #f8f9fa;
            --primary-200: #f1f3f4;
            --primary-300: #e8eaed;
            --primary-400: #dadce0;
            --primary-500: #9aa0a6;
            --primary-600: #5f6368;
            --primary-700: #3c4043;
            --primary-800: #202124;
            --primary-900: #171717;

            --accent-50: #faf7f0;
            --accent-100: #f4ede1;
            --accent-200: #e8d7c1;
            --accent-300: #dcc1a1;
            --accent-400: #c9a876;
            --accent-500: #b69354;
            --accent-600: #a17c47;
            --accent-700: #85653a;
            --accent-800: #6b4f2d;
            --accent-900: #573f23;

            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(255, 255, 255, 0.2);
            --shadow-light: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-medium: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-large: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, var(--primary-50) 0%, var(--primary-100) 100%);
            color: var(--primary-800);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .modern-bg {
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 20% 80%, rgba(182, 147, 84, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(161, 124, 71, 0.03) 0%, transparent 50%),
                linear-gradient(135deg, var(--primary-50) 0%, var(--accent-50) 100%);
            z-index: -2;
        }

        .grain-texture {
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 400 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.02'/%3E%3C/svg%3E");
            z-index: -1;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-large);
            border-radius: 24px;
        }

        .minimal-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--primary-200);
            box-shadow: var(--shadow-light);
        }

        .content-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            box-shadow: var(--shadow-medium);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .content-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-large);
            border-color: var(--accent-200);
        }

        .accent-line {
            height: 2px;
            background: linear-gradient(90deg, var(--accent-400), var(--accent-300), transparent);
            border-radius: 2px;
        }

        .floating-element {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-10px) scale(1.02); }
        }

        .fade-up {
            animation: fadeUp 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modern-button {
            background: linear-gradient(135deg, var(--accent-400), var(--accent-500));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-medium);
        }

        .modern-button:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-large);
            background: linear-gradient(135deg, var(--accent-500), var(--accent-600));
        }

        .minimal-decorative {
            position: fixed;
            pointer-events: none;
            z-index: -1;
        }

        .scroll-smooth {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--primary-100);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--accent-300);
            border-radius: 6px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-400);
        }
    </style>
</head>
<body class="scroll-smooth">
    <!-- Modern Background -->
    <div class="modern-bg"></div>
    <div class="grain-texture"></div>

    <!-- Minimal Decorative Elements -->
    <div class="minimal-decorative top-20 right-12 w-16 h-16 rounded-full floating-element"
         style="background: radial-gradient(circle, var(--accent-100) 0%, transparent 70%); animation-delay: -2s;"></div>

    <div class="minimal-decorative bottom-24 left-16 w-20 h-20 rounded-full floating-element"
         style="background: radial-gradient(circle, var(--accent-50) 0%, transparent 70%); animation-delay: -4s;"></div>

    <div class="relative min-h-screen">
        <!-- Navigation -->
        <div class="relative z-50">
            @include('layouts.navigation')
        </div>

        <!-- Page Header -->
        @if (isset($header))
            <header class="minimal-header sticky top-0 z-40 fade-up">
                <div class="max-w-7xl mx-auto px-6 lg:px-8 py-6">
                    <div class="flex items-center space-x-4">
                        <!-- Modern Accent -->
                        <div class="w-1 h-8 bg-gradient-to-b from-transparent via-amber-400 to-transparent rounded-full"></div>

                        <!-- Header Content -->
                        <div>
                            <h1 class="text-2xl font-light tracking-tight text-gray-900">
                                {{ $header }}
                            </h1>
                            <div class="accent-line w-12 mt-2"></div>
                        </div>
                    </div>
                </div>
            </header>
        @endif

        <!-- Main Content -->
        <main class="relative z-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-24">
                <div class="content-card fade-up" style="animation-delay: 0.2s;">
                    <!-- Content Accent -->
                    <div class="p- border-b border-gray-100/50">
                        {{-- <div class="accent-line w-12"></div> --}}
                    </div>

                    <!-- Main Content Area -->
                    <div class="p-6">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </main>
    </div>

    @livewireScripts

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Modern SweetAlert styling
        const modernSwal = Swal.mixin({
            customClass: {
                popup: 'rounded-2xl shadow-2xl border-0',
                title: 'font-medium tracking-tight text-gray-900 text-xl',
                content: 'text-gray-600 font-normal text-base leading-relaxed',
                confirmButton: 'modern-button mr-3',
                cancelButton: 'bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 hover:border-gray-400 font-medium py-3 px-6 rounded-xl transition-all duration-200'
            },
            buttonsStyling: false,
            background: 'linear-gradient(145deg, rgba(255, 255, 255, 0.98), rgba(248, 249, 250, 0.95))',
            backdrop: 'rgba(32, 33, 36, 0.4)',
            showClass: {
                popup: 'animate__animated animate__fadeInUp animate__faster'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutDown animate__faster'
            }
        });

        // Toast styling
        const toastSwal = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            customClass: {
                popup: 'rounded-xl shadow-lg border-0 backdrop-blur-sm',
                title: 'font-medium text-sm text-gray-900',
                content: 'text-xs text-gray-600'
            },
            background: 'rgba(255, 255, 255, 0.95)',
            backdrop: false,
            width: '350px'
        });

        window.addEventListener('show-message', event => {
            toastSwal.fire({
                icon: event.detail.type,
                title: event.detail.title,
                text: event.detail.text
            });
        });

        window.addEventListener('show-confirm-dialog', event => {
            modernSwal.fire({
                title: event.detail.title,
                text: event.detail.text,
                icon: event.detail.type,
                showCancelButton: true,
                confirmButtonText: event.detail.confirmText,
                cancelButtonText: 'Batal',
                reverseButtons: true,
                width: '420px'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.emit(event.detail.eventName, event.detail.id);
                }
            });
        });

        // Smooth scroll enhancement
        document.documentElement.style.scrollBehavior = 'smooth';

        // Add loading state to buttons
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.modern-button');
            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-up').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>
