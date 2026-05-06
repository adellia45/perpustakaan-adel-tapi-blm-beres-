@extends('user.layout')
@section('title', $book->judul . ' - Perpustakaan')

@section('content')
<a href="{{ route('beranda') }}" class="text-sm text-gray-500 hover:text-gray-700 inline-flex items-center gap-1 mb-6">
    <i class="fas fa-arrow-left text-xs"></i> Kembali ke Beranda
</a>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="md:flex">
        @if($book->cover)
        <div class="md:w-80 flex-shrink-0">
            <img src="{{ Storage::url($book->cover) }}" class="w-full h-full object-cover" alt="{{ $book->judul }}">
        </div>
        @endif
        <div class="p-8 flex-1">
            <div class="flex items-start justify-between mb-1">
                <span class="text-xs font-medium text-primary-600 bg-primary-50 px-2.5 py-1 rounded-full">{{ $book->kategori ?? 'Umum' }}</span>
                <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $book->stok > 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-500' }}">
                    Stok: {{ $book->stok }}
                </span>
            </div>

            <h1 class="text-2xl font-bold text-gray-900 mt-3 mb-1">{{ $book->judul }}</h1>
            <p class="text-gray-500 mb-6">oleh {{ $book->penulis }}</p>

            <div class="grid grid-cols-2 gap-y-3 gap-x-8 mb-6 text-sm">
                <div>
                    <span class="text-gray-400">ISBN</span>
                    <p class="font-medium">{{ $book->isbn ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-gray-400">Penerbit</span>
                    <p class="font-medium">{{ $book->penerbit ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-gray-400">Tahun</span>
                    <p class="font-medium">{{ $book->tahun ?? '-' }}</p>
                </div>
            </div>

            @if($book->sinopsis)
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Sinopsis</h3>
                <p class="text-sm text-gray-600 leading-relaxed">{{ $book->sinopsis }}</p>
            </div>
            @endif

            @if($book->stok > 0 && !$sudahPinjam)
            <form method="POST" action="{{ route('user.pinjam') }}" class="inline">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">
                <div class="flex flex-wrap items-end gap-3">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali" required min="{{ now()->addDays(1)->format('Y-m-d') }}" value="{{ now()->addDays(7)->format('Y-m-d') }}" class="px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                    </div>
                    <button type="submit" onclick="return confirm('Pinjam buku ini?')" class="px-6 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-medium text-sm">
                        <i class="fas fa-hand-holding mr-2"></i> Pinjam Buku
                    </button>
                </div>
            </form>
            @elseif($sudahPinjam)
            <div class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-50 text-amber-700 rounded-lg text-sm font-medium">
                <i class="fas fa-clock"></i> Anda sedang meminjam buku ini
            </div>
            @else
            <div class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-50 text-red-600 rounded-lg text-sm font-medium">
                <i class="fas fa-ban"></i> Stok habis
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
