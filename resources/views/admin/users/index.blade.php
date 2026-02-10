@extends('layouts.admin')

@section('header', 'Kelola User')

@section('content')
<div class="bg-white rounded-lg shadow mb-8">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">Daftar Pengguna</h3>
        <a href="{{ route('admin.users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">+ Tambah User</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm uppercase">
                    <th class="p-4 border-b">Nama</th>
                    <th class="p-4 border-b">Email</th>
                    <th class="p-4 border-b">Role</th>
                    <th class="p-4 border-b">Bergabung</th>
                    <th class="p-4 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 border-b font-medium">{{ $user->name }}</td>
                    <td class="p-4 border-b">{{ $user->email }}</td>
                    <td class="p-4 border-b">
                        <span class="px-2 py-1 rounded text-xs font-semibold {{ $user->role == 'ADMIN' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="p-4 border-b text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="p-4 border-b">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="text-blue-600 hover:text-blue-800 text-xs">Edit</a> | 
                        @if(auth()->id() !== $user->id)
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-xs">Hapus</button>
                        </form>
                        @else
                        <span class="text-gray-400 text-xs">Akun Sendiri</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">Belum ada user.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
