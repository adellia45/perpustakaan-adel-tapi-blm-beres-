@extends('user.layout')
@section('title', 'Beranda - Perpustakaan')

@section('content')
<!-- Hero -->
<div class="bg-gradient-to-br from-primary-700 via-primary-600 to-primary-800 rounded-2xl p-8 md:p-12 mb-8 text-white relative overflow-hidden">
    <div class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute right-20 bottom-0 w-40 h-40 bg-white/5 rounded-full translate-y-1/2"></div>
    <div class="relative z-10 max-w-xl">
        <h1 class="text-3xl md:text-4xl font-bold mb-3">Selamat Datang, {{ auth()->user()->name }}</h1>
        <p class="text-primary-100 text-lg">Temukan dan pinjam buku yang kamu butuhkan dari koleksi perpustakaan kami.</p>
    </div>
</div>

<!-- Search -->
<form method="GET" class="mb-8">
    <div class="flex flex-wrap gap-3">
        <div class="flex-1 min-w-[250px]">
            <div class="relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau penulis buku..." class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none bg-white shadow-sm">
            </div>
        </div>
        <div class="min-w-[180px]">
            <select name="kategori" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none bg-white shadow-sm">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $k)
                    <option value="{{ $k }}" {{ request('kategori') == $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        @if(request()->filled('search') || request()->filled('kategori'))
        <a href="{{ route('beranda') }}" class="px-5 py-3 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition text-sm bg-white shadow-sm">
            <i class="fas fa-times mr-1"></i> Reset
        </a>
        @endif
    </div>
</form>

<!-- Book Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
    @foreach($books as $book)
    <a href="{{ route('buku.detail', $book) }}" class="group bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md hover:-translate-y-1 transition-all duration-300">
        <div class="aspect-[3/4] bg-gray-100 overflow-hidden">
            @if($book->cover)
                <img src="{{ Storage::url($book->cover) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $book->judul }}">
            @else
                <div class="w-full h-full flex flex-col items-center justify-center text-gray-300">
                    <i class="fas fa-book text-5xl mb-2"></i>
                    <span class="text-xs">Tidak ada cover</span>
                </div>
            @endif
        </div>
        <div class="p-4">
            <h3 class="text-sm font-semibold text-gray-900 line-clamp-2 mb-1 group-hover:text-primary-600 transition">{{ $book->judul }}</h3>
            <p class="text-xs text-gray-500 mb-2">{{ $book->penulis }}</p>
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-400">{{ $book->kategori ?? '-' }}</span>
                <span class="text-xs font-medium px-2 py-0.5 rounded-full {{ $book->stok > 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-500' }}">
                    Stok: {{ $book->stok }}
                </span>
            </div>
        </div>
    </a>
    @endforeach
</div>

<div class="mt-8">
    {{ $books->links() }}
</div>
@endsection
