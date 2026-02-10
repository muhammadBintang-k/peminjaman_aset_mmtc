@extends('layouts.admin')

@section('header', 'Kelola Aset')

@section('content')
<div class="bg-white rounded-lg shadow mb-8">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">Inventori Aset (Belum Dipisah)</h3>
        {{-- <button class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">+ Tambah Inventori</button> --}}
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm uppercase">
                    <th class="p-4 border-b">Nama Aset</th>
                    <th class="p-4 border-b">Jumlah</th>
                    <th class="p-4 border-b">Kategori</th>
                    <th class="p-4 border-b">Satuan</th>
                    <th class="p-4 border-b">Keterangan</th>
                    <th class="p-4 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @forelse($inventory as $item)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 border-b font-medium">{{ $item->nama_aset }}</td>
                    <td class="p-4 border-b">{{ $item->jumlah }}</td>
                    <td class="p-4 border-b">{{ $item->category->nama_kategori ?? '-' }}</td>
                    <td class="p-4 border-b">{{ $item->satuan }}</td>
                    <td class="p-4 border-b text-gray-500">{{ Str::limit($item->keterangan, 50) }}</td>
                    <td class="p-4 border-b">
                        @if($item->jumlah > 0)
                        <a href="{{ route('admin.assets.split', $item->id) }}" class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700">Pisahkan</a>
                        @else
                        <span class="text-gray-400 text-xs">Habis</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500">Tidak ada data inventori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">Aset Detail (Sudah Terpisah)</h3>
        <a href="{{ route('admin.assets.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">+ Tambah Aset Manual</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm uppercase">
                    <th class="p-4 border-b">Kode</th>
                    <th class="p-4 border-b">Nama Aset</th>
                    <th class="p-4 border-b">Kategori</th>
                    <th class="p-4 border-b">Lokasi</th>
                    <th class="p-4 border-b">Status</th>
                    <th class="p-4 border-b">Kondisi</th>
                    <th class="p-4 border-b">Jadwal</th>
                    <th class="p-4 border-b">QR</th>
                    <th class="p-4 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @forelse($assets as $asset)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 border-b font-mono text-xs">{{ $asset->kode_aset }}</td>
                    <td class="p-4 border-b font-medium">{{ $asset->nama_aset }}</td>
                    <td class="p-4 border-b">{{ $asset->category->nama_kategori ?? '-' }}</td>
                    <td class="p-4 border-b">{{ $asset->location->nama_lokasi ?? '-' }}</td>
                    <td class="p-4 border-b">
                        <span class="px-2 py-1 rounded text-xs font-semibold 
                            {{ $asset->status_peminjaman == 'tersedia' ? 'bg-green-100 text-green-800' : 
                               ($asset->status_peminjaman == 'dipinjam' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($asset->status_peminjaman) }}
                        </span>
                    </td>
                    <td class="p-4 border-b">
                        {{ ucfirst($asset->status_pemeliharaan) }}
                    </td>
                    <td class="p-4 border-b">
                        {{ $asset->jadwal_pemeliharaan ? $asset->jadwal_pemeliharaan . ' Hari' : '-' }}
                    </td>
                    <td class="p-4 border-b">
                        <div class="visible-print text-center">
                            @php
                                // Using fallback just in case package fails or if we prefer simple API
                            @endphp
                            {{-- We can use the simple-qrcode package if available --}}
                            {!! QrCode::size(50)->generate($asset->kode_aset) !!}
                            <div class="text-[10px] mt-1">{{ $asset->kode_aset }}</div>
                            <a href="{{ route('admin.assets.download_qr', $asset->id) }}" class="text-[10px] text-blue-600 hover:underline block mt-1">Download</a>
                        </div>
                    </td>
                    <td class="p-4 border-b">
                        <a href="{{ route('admin.assets.edit', $asset->id) }}" class="text-blue-600 hover:text-blue-800 text-xs">Edit</a> | 
                        <form action="{{ route('admin.assets.destroy', $asset->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus aset ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="p-4 text-center text-gray-500">Belum ada aset terpisah.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
