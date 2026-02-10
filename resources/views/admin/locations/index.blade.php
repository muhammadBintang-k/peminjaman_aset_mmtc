@extends('layouts.admin')

@section('header', 'Kelola Lokasi')

@section('content')
<div class="bg-white rounded-lg shadow mb-8">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">Daftar Lokasi Aset</h3>
        <a href="{{ route('admin.locations.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">+ Tambah Lokasi</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm uppercase">
                    <th class="p-4 border-b">Nama Lokasi</th>
                    <th class="p-4 border-b">Keterangan</th>
                    <th class="p-4 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @forelse($locations as $location)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 border-b font-medium">{{ $location->nama_lokasi }}</td>
                    <td class="p-4 border-b text-gray-500">{{ $location->keterangan ?? '-' }}</td>
                    <td class="p-4 border-b">
                        <a href="{{ route('admin.locations.edit', $location->id) }}" class="text-blue-600 hover:text-blue-800 text-xs">Edit</a> | 
                        <form action="{{ route('admin.locations.destroy', $location->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus lokasi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="p-4 text-center text-gray-500">Belum ada lokasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
