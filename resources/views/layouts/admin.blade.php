<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Admin</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 flex">
            <!-- Sidebar -->
            <aside class="w-64 bg-slate-900 text-white min-h-screen fixed lg:static inset-y-0 left-0 z-50 overflow-y-auto transition-transform transform -translate-x-full lg:translate-x-0" id="sidebar">
                <div class="p-6 flex items-center space-x-4 border-b border-slate-800">
                    <img src="{{ asset('images/stmm_logo.png') }}" alt="STMM Logo" class="h-10 w-auto bg-white rounded p-0.5">
                    <div>
                        <h1 class="text-xl font-bold tracking-wider">MMTC Aset</h1>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">Admin Panel</p>
                    </div>
                </div>
                
                <nav class="mt-6">
                    <div class="px-4 py-2 text-xs text-gray-500 uppercase font-bold tracking-wider">Menu Utama</div>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-6 py-3 hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 border-l-4 border-blue-500 text-white' : 'text-gray-300' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 px-6 py-3 hover:bg-slate-800 {{ request()->routeIs('admin.users.*') ? 'bg-slate-800 border-l-4 border-blue-500 text-white' : 'text-gray-300' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span>Kelola User</span>
                    </a>
                    
                    <div class="px-4 py-2 mt-4 text-xs text-gray-500 uppercase font-bold tracking-wider">Manajemen Aset</div>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-3 px-6 py-3 hover:bg-slate-800 {{ request()->routeIs('admin.categories.*') ? 'bg-slate-800 border-l-4 border-blue-500 text-white' : 'text-gray-300' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        <span>Kategori Aset</span>
                    </a>
                    <a href="{{ route('admin.locations.index') }}" class="flex items-center space-x-3 px-6 py-3 hover:bg-slate-800 {{ request()->routeIs('admin.locations.*') ? 'bg-slate-800 border-l-4 border-blue-500 text-white' : 'text-gray-300' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>Lokasi Aset</span>
                    </a>
                    <a href="{{ route('admin.assets.index') }}" class="flex items-center justify-between px-6 py-3 hover:bg-slate-800 {{ request()->routeIs('admin.assets.*') ? 'bg-slate-800 border-l-4 border-blue-500 text-white' : 'text-gray-300' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            <span>Kelola Aset</span>
                        </div>
                        @if($maintenanceAssetsCount > 0)
                        <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $maintenanceAssetsCount }}</span>
                        @endif
                    </a>
                    
                    <div class="px-4 py-2 mt-4 text-xs text-gray-500 uppercase font-bold tracking-wider">Validasi</div>
                    <a href="{{ route('admin.lending.index') }}" class="flex items-center justify-between px-6 py-3 hover:bg-slate-800 {{ request()->routeIs('admin.lending.*') ? 'bg-slate-800 border-l-4 border-blue-500 text-white' : 'text-gray-300' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Validasi Pinjaman</span>
                        </div>
                        @if($pendingLoansCount > 0)
                        <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $pendingLoansCount }}</span>
                        @endif
                    </a>
                    
                    <div class="px-4 py-2 mt-4 text-xs text-gray-500 uppercase font-bold tracking-wider">Laporan</div>
                    <a href="{{ route('admin.reports.index') }}" class="flex items-center space-x-3 px-6 py-3 hover:bg-slate-800 {{ request()->routeIs('admin.reports.*') ? 'bg-slate-800 border-l-4 border-blue-500 text-white' : 'text-gray-300' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span>Laporan Peminjaman</span>
                    </a>
                    
                    <div class="px-4 py-2 mt-4 text-xs text-gray-500 uppercase font-bold tracking-wider">Pengaturan</div>
                    <form method="POST" action="{{ route('logout') }}" class="block">
                        @csrf
                        <button type="submit" class="w-full flex items-center space-x-3 px-6 py-3 hover:bg-slate-800 text-gray-300 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            <span>Log out</span>
                        </button>
                    </form>
                </nav>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
                <!-- Top Header -->
                <header class="bg-white shadow px-6 py-4 flex justify-between items-center relative z-10">
                    <div class="flex items-center">
                        <button class="lg:hidden mr-4 text-gray-500 focus:outline-none" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                            @yield('header')
                        </h2>
                    </div>
                    <div class="flex items-center">
                        <span class="text-sm text-gray-600 mr-2">{{ Auth::user()->name }}</span>
                        <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </header>

                <!-- Content Body -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                    @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif
                    
                    @if($errors->any())
                         <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
