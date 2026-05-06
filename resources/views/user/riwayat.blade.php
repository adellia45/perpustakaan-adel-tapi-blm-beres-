@extends('user.layout')
@section('title', 'Riwayat Peminjaman - Perpustakaan')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-900">Riwayat Peminjaman</h2>
    <p class="text-gray-500 mt-1">Semua riwayat peminjaman buku kamu</p>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-amber-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-hand-holding text-amber-600"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Peminjaman::where('user_id', auth()->id())->where('status', 'dipinjam')->count() }}</p>
                <p class="text-xs text-gray-500">Sedang Dipinjam</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-emerald-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-check-circle text-emerald-600"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Peminjaman::where('user_id', auth()->id())->where('status', 'dikembalikan')->count() }}</p>
                <p class="text-xs text-gray-500">Dikembalikan</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-layer-group text-blue-600"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Peminjaman::where('user_id', auth()->id())->count() }}</p>
                <p class="text-xs text-gray-500">Total Peminjaman</p>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Buku</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Jatuh Tempo</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Dikembalikan</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($peminjaman as $i => $p)
                <tr class="table-row">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $i + 1 }}</td>
                    <td class="px-6 py-4 text-sm font-medium">{{ $p->book->judul }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $p->tanggal_kembali->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $p->tanggal_dikembalikan ? $p->tanggal_dikembalikan->format('d M Y') : '-' }}</td>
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
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                        <i class="fas fa-inbox text-3xl mb-3 block"></i>
                        Belum ada riwayat peminjaman
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($peminjaman->count() > 0)
    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
        <p class="text-sm text-gray-500">Menampilkan {{ $peminjaman->firstItem() }}-{{ $peminjaman->lastItem() }} dari {{ $peminjaman->total() }}</p>
        {{ $peminjaman->links() }}
    </div>
    @endif
</div>
@endsection
