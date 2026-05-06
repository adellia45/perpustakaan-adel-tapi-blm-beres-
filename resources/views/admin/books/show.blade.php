@extends('admin.layout')
@section('title', 'Detail Buku - Perpustakaan')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.books.index') }}" class="text-sm text-gray-500 hover:text-gray-700 inline-flex items-center gap-1 mb-3">
        <i class="fas fa-arrow-left text-xs"></i> Kembali ke Data Buku
    </a>
    <div class="flex items-start justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $book->judul }}</h2>
            <p class="text-gray-500 mt-1">oleh {{ $book->penulis }}</p>
        </div>
        <a href="{{ route('admin.books.edit', $book) }}" class="inline-flex items-center gap-2 bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 transition text-sm font-medium">
            <i class="fas fa-edit"></i> Edit
        </a>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden max-w-3xl">
    <div class="md:flex">
        @if($book->cover)
            <div class="md:w-64 flex-shrink-0">
                <img src="{{ Storage::url($book->cover) }}" class="w-full h-full object-cover" alt="{{ $book->judul }}">
            </div>
        @endif
        <div class="p-6 flex-1">
            <div class="grid grid-cols-2 gap-y-4 gap-x-8">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">ISBN</p>
                    <p class="text-sm font-medium">{{ $book->isbn ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Penerbit</p>
                    <p class="text-sm font-medium">{{ $book->penerbit ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Tahun</p>
                    <p class="text-sm font-medium">{{ $book->tahun ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Kategori</p>
                    <p class="text-sm font-medium">{{ $book->kategori ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Stok</p>
                    <p class="text-sm font-bold {{ $book->stok > 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ $book->stok }} eksemplar</p>
                </div>
            </div>

            @if($book->sinopsis)
            <div class="mt-6 pt-6 border-t border-gray-100">
                <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Sinopsis</p>
                <p class="text-sm text-gray-700 leading-relaxed">{{ $book->sinopsis }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
