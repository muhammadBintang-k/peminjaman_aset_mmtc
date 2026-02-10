@extends('layouts.admin')

@section('header', 'Validasi Peminjaman')

@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm uppercase">
                    <th class="p-4 border-b">Kode</th>
                    <th class="p-4 border-b">Peminjam</th>
                    <th class="p-4 border-b">Keperluan</th>
                    <th class="p-4 border-b">Aset</th>
                    <th class="p-4 border-b">Status</th>
                    <th class="p-4 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @forelse($loans as $loan)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 border-b font-mono text-xs">{{ $loan->kode_peminjaman }}</td>
                    <td class="p-4 border-b">
                        <div class="font-medium text-gray-900">{{ $loan->user->name }}</div>
                        <div class="text-gray-500 text-xs">{{ $loan->user->email }}</div>
                    </td>
                    <td class="p-4 border-b">
                        <div class="text-xs text-gray-700 italic max-w-xs">{{ $loan->keterangan }}</div>
                    </td>
                    <td class="p-4 border-b">
                        <div class="font-medium">{{ $loan->asset->nama_aset ?? 'Unknown' }}</div>
                        <div class="text-xs text-gray-500">{{ $loan->asset->kode_aset ?? '-' }}</div>
                    </td>
                    <td class="p-4 border-b">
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
                        <span class="px-2 py-1 rounded text-xs font-semibold {{ $color }}">
                            {{ $loan->status }}
                        </span>
                    </td>
                    <td class="p-4 border-b">
                        @if($loan->status == 'Menunggu')
                        <div class="flex space-x-2">
                            <form action="{{ route('admin.lending.validate', $loan->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Dipinjam">
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs">Setujui</button>
                            </form>
                            <form action="{{ route('admin.lending.validate', $loan->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Ditolak">
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">Tolak</button>
                            </form>
                        </div>
                        @elseif($loan->status == 'Dipinjam' || $loan->status == 'Menunggu Pengembalian')
                            <button onclick="openReturnModal({{ $loan->id }}, '{{ $loan->asset->nama_aset ?? '' }}')" 
                                    class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 py-1 rounded text-xs">
                                Validasi Pengembalian
                            </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500">Belum ada data peminjaman.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Return Validation Modal -->
<div id="returnModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" onclick="closeReturnModal()"></div>
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full relative z-10 p-6">
            <h3 class="text-lg font-bold mb-4">Validasi Pengembalian</h3>
            <p class="mb-4 text-sm text-gray-600">Konfirmasi pengembalian untuk aset: <span id="modalAssetName" class="font-semibold"></span></p>
            
            <form id="returnForm" method="POST">
                @csrf
                <input type="hidden" name="status" value="Dikembalikan">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi Aset Saat Kembali</label>
                    <select name="status_pemeliharaan" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="baik">Baik</option>
                        <option value="rusak ringan">Rusak Ringan</option>
                        <option value="rusak berat">Rusak Berat</option>
                        <option value="hilang">Hilang</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeReturnModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openReturnModal(id, assetName) {
        document.getElementById('returnModal').classList.remove('hidden');
        document.getElementById('modalAssetName').innerText = assetName;
        // Construct the route dynamically
        let url = "{{ route('admin.lending.validate', ':id') }}";
        url = url.replace(':id', id);
        document.getElementById('returnForm').action = url;
    }

    function closeReturnModal() {
        document.getElementById('returnModal').classList.add('hidden');
    }
</script>
@endsection
