@extends('layouts.admin')

@section('header', 'Laporan Peminjaman')

@section('content')
<div class="bg-white rounded-lg shadow mb-8 p-6">
    <form action="{{ route('admin.reports.index') }}" method="GET" class="mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" {{ $status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Dipinjam" {{ $status == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Dikembalikan" {{ $status == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="Ditolak" {{ $status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="flex space-x-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 w-full">Filter</button>
                <a href="{{ route('admin.reports.export', ['start_date' => $startDate, 'end_date' => $endDate, 'status' => $status]) }}" target="_blank" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 w-full text-center flex items-center justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Export PDF
                </a>
            </div>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm uppercase">
                    <th class="p-4 border-b">Kode</th>
                    <th class="p-4 border-b">Peminjam</th>
                    <th class="p-4 border-b">Aset</th>
                    <th class="p-4 border-b">Tgl Pinjam</th>
                    <th class="p-4 border-b">Tgl Kembali</th>
                    <th class="p-4 border-b">Status</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @forelse($loans as $loan)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 border-b font-mono text-xs">{{ $loan->kode_peminjaman }}</td>
                    <td class="p-4 border-b">{{ $loan->user->name }}</td>
                    <td class="p-4 border-b">{{ $loan->asset->nama_aset ?? 'Deleted' }}</td>
                    <td class="p-4 border-b">
                        {{ $loan->tanggal_pinjam }} <br>
                        <span class="text-xs text-gray-500">{{ $loan->jam_pinjam }}</span>
                    </td>
                    <td class="p-4 border-b">
                        {{ $loan->tanggal_kembali ?? '-' }} <br>
                        @if($loan->tanggal_kembali)
                        <span class="text-xs text-gray-500">{{ $loan->jam_kembali ?? '' }}</span>
                        @endif
                    </td>
                    <td class="p-4 border-b">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            {{ $loan->status == 'Menunggu' ? 'bg-yellow-100 text-yellow-800' :
                               ($loan->status == 'Dipinjam' ? 'bg-blue-100 text-blue-800' :
                               ($loan->status == 'Dikembalikan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800')) }}">
                            {{ $loan->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500">Tidak ada data untuk periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
