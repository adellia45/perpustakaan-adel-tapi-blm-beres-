@extends('admin.layout')

@section('title', 'Dashboard - Perpustakaan')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-900">Dashboard</h2>
    <p class="text-gray-500 mt-1">Ringkasan data perpustakaan hari ini</p>
</div>

<!-- Stat Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-5 mb-10">
    <div class="stat-card bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-blue-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-book text-blue-600 text-lg"></i>
            </div>
            <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded-full">Total</span>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ $totalBuku }}</p>
        <p class="text-sm text-gray-500 mt-1">Koleksi Buku</p>
    </div>

    <div class="stat-card bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-emerald-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-users text-emerald-600 text-lg"></i>
            </div>
            <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">Terdaftar</span>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ $totalAnggota }}</p>
        <p class="text-sm text-gray-500 mt-1">Anggota</p>
    </div>

    <div class="stat-card bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-amber-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-hand-holding text-amber-600 text-lg"></i>
            </div>
            <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-1 rounded-full">Aktif</span>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ $totalDipinjam }}</p>
        <p class="text-sm text-gray-500 mt-1">Sedang Dipinjam</p>
    </div>

    <div class="stat-card bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-red-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-red-600 text-lg"></i>
            </div>
            <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-1 rounded-full">Perhatian</span>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ $totalTerlambat }}</p>
        <p class="text-sm text-gray-500 mt-1">Terlambat Kembali</p>
    </div>

    <div class="stat-card bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-purple-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-check-circle text-purple-600 text-lg"></i>
            </div>
            <span class="text-xs font-medium text-purple-600 bg-purple-50 px-2 py-1 rounded-full">Selesai</span>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ $totalDikembalikan }}</p>
        <p class="text-sm text-gray-500 mt-1">Dikembalikan</p>
    </div>
</div>

<!-- Peminjaman Terbaru -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-900">Peminjaman Terbaru</h3>
        <a href="{{ route('admin.peminjaman.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
            Lihat Semua <i class="fas fa-arrow-right ml-1 text-xs"></i>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Peminjam</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Buku</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tgl Pinjam</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($peminjamanTerbaru as $p)
                <tr class="table-row">
                    <td class="px-6 py-4 text-sm">{{ $p->user->name }}</td>
                    <td class="px-6 py-4 text-sm font-medium">{{ $p->book->judul }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        @php
                            $badge = match($p->status) {
                                'dipinjam' => 'bg-amber-100 text-amber-700',
                                'dikembalikan' => 'bg-emerald-100 text-emerald-700',
                                'terlambat' => 'bg-red-100 text-red-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $badge }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                        <i class="fas fa-inbox text-3xl mb-3 block"></i>
                        Belum ada data peminjaman
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
