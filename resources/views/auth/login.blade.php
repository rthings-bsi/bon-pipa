{{-- Enhanced Modern Login Layout --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .glass-morphism {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .soft-shadow {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="font-inter antialiased min-h-screen bg-gradient-to-br from-slate-50 via-neutral-50 to-stone-50">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <!-- Main gradient orbs -->
        <div class="absolute top-1/4 -left-16 w-72 h-72 bg-gradient-to-r from-amber-200/30 via-rose-200/20 to-pink-200/30 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-1/4 -right-16 w-80 h-80 bg-gradient-to-l from-violet-200/25 via-indigo-200/20 to-blue-200/25 rounded-full blur-3xl animate-pulse delay-1000"></div>

        <!-- Floating particles -->
        <div class="absolute top-1/3 left-1/4 w-2 h-2 bg-rose-300/60 rounded-full animate-bounce delay-300"></div>
        <div class="absolute top-2/3 right-1/3 w-1 h-1 bg-amber-400/70 rounded-full animate-bounce delay-700"></div>
        <div class="absolute bottom-1/3 left-2/3 w-1.5 h-1.5 bg-violet-300/60 rounded-full animate-bounce delay-500"></div>
    </div>

    <!-- Header -->
    <header class="relative z-20 px-8 py-6">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-3">

                <div>
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-16 h-16 rounded-lg shadow-md">
                    {{-- <p class="text-xs text-slate-500 font-light">Luxury Experience</p> --}}
                </div>
            </div>

            <div class="hidden md:flex items-center space-x-1 text-sm text-slate-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <a href="/admin" class="hover:text-slate-800 transition-colors">Login Admin</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="relative z-10 flex-1 flex items-center justify-center px-6">
        <div class="w-full max-w-lg">
            <!-- Welcome Section -->
            <div class="text-center mb-8">
                <h2 class="text-3xl font-light text-slate-800 mb-2">Welcome Back</h2>
                <p class="text-slate-500 font-light">Sign in to your account to continue</p>
            </div>

            <!-- Login Card -->
            <div class="glass-morphism rounded-3xl soft-shadow p-8 border border-white/30">
                <!-- Decorative header -->
                <div class="flex justify-center mb-6">
                    <div class="w-16 h-1 bg-gradient-to-r from-rose-300 via-pink-300 to-violet-300 rounded-full"></div>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="mt-4">
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me -->
                    <div class="block mt-4">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                            <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif

                        <x-primary-button class="ms-3">
                            {{ __('Log in') }}
                        </x-primary-button>
                    </div>
                </form>

                <!-- Decorative footer -->
                <div class="mt-8 pt-6 border-t border-slate-200/50">
                    <div class="flex items-center justify-center space-x-2 text-xs text-slate-400">
                        <div class="w-2 h-2 bg-emerald-400 rounded-full animate-ping"></div>
                        <span>Protected by advanced security</span>
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="mt-6 text-center">
                <p class="text-sm text-slate-400 font-light">
                    By continuing, you agree to our
                    <a href="#" class="text-rose-400 hover:text-rose-500 transition-colors">Terms of Service</a>
                </p>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 px-6 py-6">
        <div class="max-w-7xl mx-auto flex items-center justify-between text-sm text-slate-400">
            <div class="flex items-center space-x-4">
                <span>&copy; {{ date('Y') }} {{ config('app.name', 'Reservasi') }}</span>
                <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                <span>All rights reserved</span>
            </div>

            <div class="hidden md:flex items-center space-x-4">
                <a href="#" class="hover:text-slate-600 transition-colors">Privacy</a>
                <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                <a href="#" class="hover:text-slate-600 transition-colors">Support</a>
            </div>
        </div>
    </footer>
</body>
</html>