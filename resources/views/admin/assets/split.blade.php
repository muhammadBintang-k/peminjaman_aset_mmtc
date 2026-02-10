@extends('layouts.admin')

@section('header', 'Pisahkan Aset')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h2 class="text-lg font-medium text-gray-900">Nama Aset: {{ $inventory->nama_aset }}</h2>
        <p class="text-sm text-gray-500">Tersedia: {{ $inventory->jumlah }} {{ $inventory->satuan }}</p>
    </div>

    <form action="{{ route('admin.assets.storeSplit', $inventory->id) }}" method="POST">
        @csrf
        
        <div class="space-y-6">
            @for ($i = 0; $i < $inventory->jumlah; $i++)
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                <h3 class="font-bold text-gray-800 mb-4">Aset {{ $i + 1 }}</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Lokasi <span class="text-red-500">*</span></label>
                        <select name="items[{{ $i }}][lokasi_id]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}">{{ $location->nama_lokasi }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jadwal Pemeliharaan (hari)</label>
                        <input type="number" name="items[{{ $i }}][jadwal_pemeliharaan]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Contoh: 30">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Keterangan / Deskripsi</label>
                        <textarea name="items[{{ $i }}][keterangan]" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Tuliskan deskripsi spesifik aset ini...">{{ $inventory->keterangan }}</textarea>
                    </div>
                </div>
            </div>
            @endfor
        </div>
        
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.assets.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-blue-700">Pisahkan & Simpan</button>
        </div>
    </form>
</div>
@endsection
