@extends('admin.layout')
@section('title', 'Detail Anggota - Perpustakaan')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:text-gray-700 inline-flex items-center gap-1 mb-3">
        <i class="fas fa-arrow-left text-xs"></i> Kembali ke Data Anggota
    </a>
    <h2 class="text-2xl font-bold text-gray-900">Profil Anggota</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Info Anggota -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="text-center mb-5">
            <div class="w-20 h-20 bg-primary-100 text-primary-700 rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-3">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <h3 class="text-lg font-bold text-gray-900">{{ $user->name }}</h3>
            <p class="text-sm text-gray-500">{{ $user->email }}</p>
        </div>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between py-2 border-b border-gray-50">
                <span class="text-gray-400">NIM</span>
                <span class="font-medium">{{ $user->nim ?? '-' }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-50">
                <span class="text-gray-400">Telepon</span>
                <span class="font-medium">{{ $user->phone ?? '-' }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-50">
                <span class="text-gray-400">Terdaftar</span>
                <span class="font-medium">{{ $user->created_at->format('d M Y') }}</span>
            </div>
            <div class="flex justify-between py-2">
                <span class="text-gray-400">Total Pinjaman</span>
                <span class="font-bold text-primary-600">{{ $user->peminjaman->count() }}</span>
            </div>
        </div>
    </div>

    <!-- Riwayat Peminjaman -->
    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-900">Riwayat Peminjaman</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Buku</th>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Jatuh Tempo</th>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($user->peminjaman as $p)
                    <tr class="table-row">
                        <td class="px-6 py-4 text-sm font-medium">{{ $p->book->judul }}</td>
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
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
