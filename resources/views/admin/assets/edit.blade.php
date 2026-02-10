@extends('layouts.admin')

@section('header', 'Edit Aset')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-4xl mx-auto">
    <div class="mb-6 flex justify-between items-center border-b pb-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">{{ $asset->nama_aset }}</h2>
            <p class="text-sm text-gray-500 font-mono">{{ $asset->kode_aset }}</p>
        </div>
        <div>
            <span class="px-3 py-1 rounded text-sm font-semibold {{ $asset->status_peminjaman == 'tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                {{ ucfirst($asset->status_peminjaman) }}
            </span>
        </div>
    </div>

    <form action="{{ route('admin.assets.update', $asset->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Aset</label>
                <input type="text" name="nama_aset" value="{{ old('nama_aset', $asset->nama_aset) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="kategori_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $asset->kategori_id == $category->id ? 'selected' : '' }}>{{ $category->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                <select name="lokasi_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}" {{ $asset->lokasi_id == $location->id ? 'selected' : '' }}>{{ $location->nama_lokasi }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                 <label class="block text-sm font-medium text-gray-700">Jadwal Pemeliharaan (hari)</label>
                 <input type="number" name="jadwal_pemeliharaan" value="{{ old('jadwal_pemeliharaan', $asset->jadwal_pemeliharaan) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Status Kondisi</label>
                <select name="status_pemeliharaan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="baik" {{ $asset->status_pemeliharaan == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak" {{ $asset->status_pemeliharaan == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    <option value="maintenance" {{ $asset->status_pemeliharaan == 'maintenance' ? 'selected' : '' }}>Dalam Perbaikan (Maintenance)</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Status Peminjaman (Manual Override)</label>
                <select name="status_peminjaman" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="tersedia" {{ $asset->status_peminjaman == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam" {{ $asset->status_peminjaman == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="tidak aktif" {{ $asset->status_peminjaman == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif / Hilang</option>
                </select>
                <p class="text-xs text-red-500 mt-1">*Hati-hati mengubah ini secara manual jika sedang ada peminjaman aktif.</p>
            </div>

            <!-- Date of last maintenance could be auto-updated or manual -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Pemeliharaan Terakhir</label>
                <input type="date" name="pemeliharaan_terakhir" value="{{ old('pemeliharaan_terakhir', $asset->pemeliharaan_terakhir) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                <textarea name="keterangan" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('keterangan', $asset->keterangan) }}</textarea>
            </div>
        </div>
        
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.assets.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-blue-700">Update Aset</button>
        </div>
    </form>
</div>
@endsection
