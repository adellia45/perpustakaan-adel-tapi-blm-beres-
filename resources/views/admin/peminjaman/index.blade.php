@extends('admin.layout')
@section('title', 'Data Peminjaman - Perpustakaan')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Data Peminjaman</h2>
        <p class="text-gray-500 mt-1">Kelola semua peminjaman buku</p>
    </div>
    <a href="{{ route('admin.peminjaman.create') }}" class="inline-flex items-center gap-2 bg-primary-600 text-white px-5 py-2.5 rounded-lg hover:bg-primary-700 transition font-medium text-sm">
        <i class="fas fa-plus"></i> Tambah Peminjaman
    </a>
</div>

<form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-6">
    <div class="flex flex-wrap gap-3">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama peminjam atau judul buku..." class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
        </div>
        <div class="min-w-[160px]">
            <select name="status" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none bg-white">
                <option value="">Semua Status</option>
                <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
            </select>
        </div>
        <button type="submit" class="px-5 py-2.5 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition text-sm font-medium">
            <i class="fas fa-search mr-1"></i> Cari
        </button>
        <a href="{{ route('admin.peminjaman.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition text-sm">Reset</a>
    </div>
</form>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Peminjam</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Buku</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Jatuh Tempo</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($peminjaman as $i => $p)
                <tr class="table-row">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $i + 1 }}</td>
                    <td class="px-6 py-4 text-sm font-medium">{{ $p->user->name }}</td>
                    <td class="px-6 py-4 text-sm">{{ $p->book->judul }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $p->tanggal_kembali->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        @php
                            $badge = match($p->status) {
                                'dipinjam' => 'bg-amber-100 text-amber-700',
                                'dikembalikan' => 'bg-emerald-100 text-emerald-700',
                                'terlambat' => 'bg-red-100 text-red-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $badge }}">{{ ucfirst($p->status) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.peminjaman.show', $p) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Detail">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            @if($p->status !== 'dikembalikan')
                            <form method="POST" action="{{ route('admin.peminjaman.kembalikan', $p) }}" onsubmit="return confirm('Catat buku ini sebagai dikembalikan?')">
                                @csrf
                                <button class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="Kembalikan">
                                    <i class="fas fa-undo text-sm"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
        <p class="text-sm text-gray-500">Menampilkan {{ $peminjaman->firstItem() ?? 0 }}-{{ $peminjaman->lastItem() ?? 0 }} dari {{ $peminjaman->total() }}</p>
        {{ $peminjaman->links() }}
    </div>
</div>
@endsection
