@extends('admin.layout')
@section('title', 'Data Anggota - Perpustakaan')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-900">Data Anggota</h2>
    <p class="text-gray-500 mt-1">Daftar semua anggota perpustakaan</p>
</div>

<form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-6">
    <div class="flex flex-wrap gap-3">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau NIM..." class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
        </div>
        <button type="submit" class="px-5 py-2.5 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition text-sm font-medium">
            <i class="fas fa-search mr-1"></i> Cari
        </button>
        <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition text-sm">Reset</a>
    </div>
</form>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">NIM</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Telepon</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Pinjaman Aktif</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($users as $i => $u)
                <tr class="table-row">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ ($users->currentPage() - 1) * $users->perPage() + $i + 1 }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 text-primary-700 rounded-full flex items-center justify-center text-sm font-bold">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <span class="text-sm font-medium">{{ $u->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $u->nim ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $u->email }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $u->phone ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $u->peminjaman()->where('status', 'dipinjam')->count() > 0 ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $u->peminjaman()->where('status', 'dipinjam')->count() }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.users.show', $u) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Detail">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Yakin hapus anggota ini?')">
                                @csrf @method('DELETE')
                                <button class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
        <p class="text-sm text-gray-500">Menampilkan {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }}</p>
        {{ $users->links() }}
    </div>
</div>
@endsection
