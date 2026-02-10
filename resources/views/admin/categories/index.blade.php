@extends('layouts.admin')

@section('header', 'Kelola Kategori')

@section('content')
<div class="bg-white rounded-lg shadow mb-8">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">Daftar Kategori Aset</h3>
        <a href="{{ route('admin.categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">+ Tambah Kategori</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm uppercase">
                    <th class="p-4 border-b">Nama Kategori</th>
                    <th class="p-4 border-b">Keterangan</th>
                    <th class="p-4 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @forelse($categories as $category)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 border-b font-medium">{{ $category->nama_kategori }}</td>
                    <td class="p-4 border-b text-gray-500">{{ $category->keterangan ?? '-' }}</td>
                    <td class="p-4 border-b">
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-blue-600 hover:text-blue-800 text-xs">Edit</a> | 
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini? Aset terkait mungkin akan kehilangan referensi kategori.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="p-4 text-center text-gray-500">Belum ada kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
