@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-6 flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Peminjaman Saya') }}
            </h2>

        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Tabs -->
        <div class="mb-6 border-b border-gray-200">
            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500">
                <li class="mr-2">
                    <a href="{{ route('user.lending.history', ['tab' => 'all']) }}" 
                       class="inline-block p-4 rounded-t-lg border-b-2 {{ $tab == 'all' ? 'text-indigo-600 border-indigo-600 active' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                        Semua
                    </a>
                </li>
                <li class="mr-2">
                    <a href="{{ route('user.lending.history', ['tab' => 'active']) }}" 
                       class="inline-block p-4 rounded-t-lg border-b-2 {{ $tab == 'active' ? 'text-indigo-600 border-indigo-600 active' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                        Sedang Dipinjam
                    </a>
                </li>
                <li class="mr-2">
                    <a href="{{ route('user.lending.history', ['tab' => 'completed']) }}" 
                       class="inline-block p-4 rounded-t-lg border-b-2 {{ $tab == 'completed' ? 'text-indigo-600 border-indigo-600 active' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                        Selesai
                    </a>
                </li>
            </ul>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                
                <!-- Mobile View (Cards) -->
                <div class="block md:hidden space-y-4">
                    @forelse($loans as $loan)
                        <div class="bg-white border text-left border-gray-200 rounded-lg p-4 shadow-sm">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <span class="text-xs font-bold text-gray-500">{{ $loan->kode_peminjaman }}</span>
                                    <h3 class="text-lg font-bold text-gray-900">{{ $loan->asset->nama_aset ?? 'Aset dihapus' }}</h3>
                                    <p class="text-xs text-gray-600">{{ $loan->asset->kode_aset ?? '-' }}</p>
                                </div>
                                @php
                                    $colors = [
                                        'Menunggu' => 'bg-yellow-100 text-yellow-800',
                                        'Dipinjam' => 'bg-blue-100 text-blue-800',
                                        'Dikembalikan' => 'bg-green-100 text-green-800',
                                        'Ditolak' => 'bg-red-100 text-red-800',
                                        'Menunggu Pengembalian' => 'bg-orange-100 text-orange-800',
                                    ];
                                    $color = $colors[$loan->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $color }}">
                                    {{ $loan->status }}
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-2 text-sm text-gray-600 mb-3 border-t border-b border-gray-50 py-2 my-2">
                                <div>
                                    <p class="text-xs text-gray-400">Jadwal Pinjam</p>
                                    <p>{{ $loan->tanggal_pinjam }}</p>
                                    <p class="text-xs">{{ $loan->jam_pinjam }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Jadwal Kembali</p>
                                    <p>{{ $loan->tanggal_kembali }}</p>
                                    <p class="text-xs">{{ $loan->jam_kembali }}</p>
                                </div>
                            </div>
                            
                            @if($loan->keterangan)
                                <div class="text-sm text-gray-500 mb-3 italic">
                                    "{{ Str::limit($loan->keterangan, 50) }}"
                                </div>
                            @endif


                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500 bg-gray-50 rounded-lg">
                            Tidak ada riwayat peminjaman di tab ini.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop View (Table) -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Pinjam</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aset</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jadwal Pinjam</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jadwal Kembali</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>

                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($loans as $loan)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $loan->kode_peminjaman }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <div class="text-sm font-medium text-gray-900">{{ $loan->asset->nama_aset ?? 'Aset dihapus' }}</div>
                                        <div class="text-xs text-gray-500">{{ $loan->asset->kode_aset ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $loan->tanggal_pinjam }} <br>
                                        <span class="text-xs">{{ $loan->jam_pinjam }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $loan->tanggal_kembali }} <br>
                                        <span class="text-xs">{{ $loan->jam_kembali }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $colors = [
                                                'Menunggu' => 'bg-yellow-100 text-yellow-800',
                                                'Dipinjam' => 'bg-blue-100 text-blue-800',
                                                'Dikembalikan' => 'bg-green-100 text-green-800',
                                                'Ditolak' => 'bg-red-100 text-red-800',
                                                'Menunggu Pengembalian' => 'bg-orange-100 text-orange-800',
                                            ];
                                            $color = $colors[$loan->status] ?? 'bg-gray-100 text-gray-800';
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                                            {{ $loan->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                                        {{ $loan->keterangan ?? '-' }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                        Tidak ada riwayat peminjaman di tab ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $loans->appends(['tab' => $tab])->links() }}
                </div>

            </div>
        </div>
    </div>
</div>


@endsection
