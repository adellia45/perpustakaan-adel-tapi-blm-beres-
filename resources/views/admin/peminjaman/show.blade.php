@extends('admin.layout')
@section('title', 'Detail Peminjaman - Perpustakaan')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.peminjaman.index') }}" class="text-sm text-gray-500 hover:text-gray-700 inline-flex items-center gap-1 mb-3">
        <i class="fas fa-arrow-left text-xs"></i> Kembali ke Data Peminjaman
    </a>
    <h2 class="text-2xl font-bold text-gray-900">Detail Peminjaman</h2>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 max-w-2xl">
    <div class="grid grid-cols-2 gap-y-5 gap-x-8">
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Peminjam</p>
            <p class="text-sm font-semibold">{{ $peminjaman->user->name }}</p>
            <p class="text-xs text-gray-500">{{ $peminjaman->user->email }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Buku</p>
            <p class="text-sm font-semibold">{{ $peminjaman->book->judul }}</p>
            <p class="text-xs text-gray-500">{{ $peminjaman->book->penulis }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Tanggal Pinjam</p>
            <p class="text-sm font-medium">{{ $peminjaman->tanggal_pinjam->format('d F Y') }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Jatuh Tempo</p>
            <p class="text-sm font-medium">{{ $peminjaman->tanggal_kembali->format('d F Y') }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Tanggal Dikembalikan</p>
            <p class="text-sm font-medium">{{ $peminjaman->tanggal_dikembalikan ? $peminjaman->tanggal_dikembalikan->format('d F Y') : '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Status</p>
            @php
                $badge = match($peminjaman->status) {
                    'dipinjam' => 'bg-amber-100 text-amber-700',
                    'dikembalikan' => 'bg-emerald-100 text-emerald-700',
                    'terlambat' => 'bg-red-100 text-red-700',
                    default => 'bg-gray-100 text-gray-700',
                };
            @endphp
            <span class="px-3 py-1 text-xs font-medium rounded-full {{ $badge }}">{{ ucfirst($peminjaman->status) }}</span>
        </div>
        @if($peminjaman->catatan)
        <div class="col-span-2">
            <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Catatan</p>
            <p class="text-sm text-gray-700">{{ $peminjaman->catatan }}</p>
        </div>
        @endif
    </div>

    @if($peminjaman->status !== 'dikembalikan')
    <div class="mt-6 pt-6 border-t border-gray-100">
        <form method="POST" action="{{ route('admin.peminjaman.kembalikan', $peminjaman) }}" onsubmit="return confirm('Catat buku ini sebagai dikembalikan?')">
            @csrf
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition text-sm font-medium">
                <i class="fas fa-undo mr-2"></i> Catat Pengembalian
            </button>
        </form>
    </div>
    @endif
</div>
@endsection
