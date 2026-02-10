<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">
        <div class="min-h-screen w-full flex">
            
            <!-- Left Side: Branding & Info -->
            <div class="hidden lg:flex w-1/2 bg-[#0f172a] text-white flex-col justify-between p-12 relative overflow-hidden">
                <!-- Background decorative elements (optional) -->
                <div class="absolute top-0 right-0 -mt-20 -mr-20 w-80 h-80 rounded-full bg-blue-500 opacity-20 filter blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 rounded-full bg-indigo-600 opacity-20 filter blur-3xl"></div>

                <!-- Brand -->
                <div class="flex items-center gap-3 relative z-10">
                    <img src="{{ asset('images/stmm_logo.png') }}" alt="Logo" class="h-12 w-auto bg-white rounded-lg p-1">
                    <div>
                        <h1 class="text-xl font-bold leading-none">MMTC Asset</h1>
                        <p class="text-xs text-gray-400">Lending Management</p>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="relative z-10 max-w-lg">
                    <h2 class="text-4xl font-bold mb-6">Selamat Datang Kembali</h2>
                    <p class="text-gray-400 text-lg mb-8 leading-relaxed">
                        Sistem peminjaman aset STMM yang terintegrasi dan efisien. Kelola kebutuhan operasional akademik Anda dengan mudah.
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <svg class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold">Pencarian Cepat</h4>
                                <p class="text-gray-400 text-sm">Temukan dan cek ketersediaan aset dalam hitungan detik.</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <svg class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold">Real-time Monitoring</h4>
                                <p class="text-gray-400 text-sm">Pantau status peminjaman dan pengembalian secara langsung.</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <svg class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold">Laporan Terintegrasi</h4>
                                <p class="text-gray-400 text-sm">Riwayat peminjaman tercatat rapi untuk akuntabilitas.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="relative z-10 text-xs text-gray-500">
                    &copy; {{ date('Y') }} MMTC Asset Lending. All rights reserved.
                </div>
            </div>

            <!-- Right Side: Login Form -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-gray-50">
                <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-10">
                    <div class="mb-8">
                        <h2 class="text-3xl font-bold text-gray-900">Login</h2>
                        <p class="text-gray-500 mt-2">Silakan masuk dengan akun Anda</p>
                    </div>

                    <!-- Session Status -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="mb-6">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-400 sm:text-sm">@</span>
                                </div>
                                <input type="email" name="email" id="email" 
                                    class="block w-full pl-10 pr-3 py-3 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                                    placeholder="nama@example.com" value="{{ old('email') }}" required autofocus autocomplete="username">
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div class="mb-6">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <input type="password" name="password" id="password" 
                                class="block w-full px-4 py-3 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                                placeholder="••••••••" required autocomplete="current-password">
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Forgot Password & Remember Me -->
                        <div class="flex items-center justify-between mb-8">
                            <label for="remember_me" class="inline-flex items-center">
                                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                            </label>

                            <!-- Hidden Forgot Password if not needed, but keeping it creates good UX -->
                            <!-- Removing explicitly if user strictly wanted "like image" but usually forgot password is standard -->
                        </div>

                        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            Login
                        </button>
                    </form>
                    
                    {{-- Removed Registration Link as requested --}}
                </div>
            </div>
        </div>
    </body>
</html>
