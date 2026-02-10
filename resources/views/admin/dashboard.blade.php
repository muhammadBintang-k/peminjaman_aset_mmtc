@extends('layouts.admin')

@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Stat Cards -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">Total Aset</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $stats['total_assets'] }}</h3>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
        </div>
        <div class="mt-4 text-xs text-gray-500">
            <span class="text-green-600 font-semibold">{{ $stats['available_assets'] }} Tersedia</span> | 
            <span class="text-yellow-600 font-semibold">{{ $stats['borrowed_assets'] }} Dipinjam</span>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">Menunggu Validasi</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $stats['pending_loans'] }}</h3>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        <div class="mt-4 text-xs text-gray-500">
            Permintaan peminjaman baru
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">Sedang Dipinjam</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $stats['active_loans'] }}</h3>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
        </div>
        <div class="mt-4 text-xs text-gray-500">
            Total peminjaman aktif saat ini
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">Total Peminjam</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $stats['total_users'] }}</h3>
            </div>
            <div class="p-3 bg-purple-100 rounded-full">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>
        <div class="mt-4 text-xs text-gray-500">
            User terdaftar sebagai peminjam
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Activities -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Aktivitas Terakhir</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recent_activities as $activity)
            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold mr-3">
                        {{ substr($activity->user->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $activity->user->name }}</p>
                        <p class="text-xs text-gray-500">
                            {{ $activity->status == 'Menunggu' ? 'Mengajukan pinjaman' : 
                               ($activity->status == 'Dipinjam' ? 'Meminjam' : 
                               ($activity->status == 'Dikembalikan' ? 'Mengembalikan' : 'Ditolak')) }}
                            <span class="font-medium text-gray-700">{{ $activity->asset->nama_aset ?? 'Unknown Asset' }}</span>
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                        {{ $activity->status == 'Menunggu' ? 'bg-yellow-100 text-yellow-800' :
                           ($activity->status == 'Dipinjam' ? 'bg-blue-100 text-blue-800' :
                           ($activity->status == 'Dikembalikan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800')) }}">
                        {{ $activity->status }}
                    </span>
                    <p class="text-[10px] text-gray-400 mt-1">{{ $activity->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-gray-500 text-sm">
                Belum ada aktivitas.
            </div>
            @endforelse
        </div>
        <div class="bg-gray-50 px-6 py-3 border-t border-gray-200 text-right">
            <a href="{{ route('admin.lending.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">Lihat Semua →</a>
        </div>
    </div>

    <!-- Quick Actions or Other Stats -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-2 gap-4">
            <a href="{{ route('admin.lending.index') }}" class="flex flex-col items-center justify-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-blue-300 transition group">
                <div class="h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center mb-2 group-hover:bg-blue-200 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="text-sm font-medium text-gray-700">Validasi Pinjaman</span>
            </a>
            <a href="{{ route('admin.assets.create') }}" class="flex flex-col items-center justify-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-green-300 transition group">
                <div class="h-10 w-10 bg-green-100 rounded-full flex items-center justify-center mb-2 group-hover:bg-green-200 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </div>
                <span class="text-sm font-medium text-gray-700">Tambah Aset</span>
            </a>
            <a href="{{ route('admin.users.create') }}" class="flex flex-col items-center justify-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-purple-300 transition group">
                <div class="h-10 w-10 bg-purple-100 rounded-full flex items-center justify-center mb-2 group-hover:bg-purple-200 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                </div>
                <span class="text-sm font-medium text-gray-700">Tambah User</span>
            </a>
            <a href="{{ route('admin.reports.index') }}" class="flex flex-col items-center justify-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-red-300 transition group">
                <div class="h-10 w-10 bg-red-100 rounded-full flex items-center justify-center mb-2 group-hover:bg-red-200 text-red-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <span class="text-sm font-medium text-gray-700">Laporan</span>
            </a>
        </div>

        <h3 class="text-lg font-semibold text-gray-800 mt-6 mb-4">Status Pemeliharaan</h3>
        @if($stats['maintenance_assets'] > 0)
        <div class="bg-red-50 border border-red-200 rounded-md p-4 flex items-start">
            <svg class="w-5 h-5 text-red-600 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div>
                <h4 class="text-sm font-bold text-red-800">Perhatian Diperlukan</h4>
                <p class="text-sm text-red-700 mt-1">
                    Ada <b>{{ $stats['maintenance_assets'] }}</b> aset yang ditandai rusak atau perlu pemeliharaan. Cek menu Kelola Aset.
                </p>
            </div>
        </div>
        @else
        <div class="bg-green-50 border border-green-200 rounded-md p-4 flex items-center">
            <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span class="text-sm text-green-700 font-medium">Semua aset dalam kondisi baik.</span>
        </div>
        @endif
    </div>
</div>
@endsection
