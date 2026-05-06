@extends('admin.layout')
@section('title', 'Data Buku - Perpustakaan')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Data Buku</h2>
        <p class="text-gray-500 mt-1">Kelola koleksi buku perpustakaan</p>
    </div>
    <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-2 bg-primary-600 text-white px-5 py-2.5 rounded-lg hover:bg-primary-700 transition font-medium text-sm">
        <i class="fas fa-plus"></i> Tambah Buku
    </a>
</div>

<!-- Search & Filter -->
<form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-6">
    <div class="flex flex-wrap gap-3">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, ISBN..." class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
        </div>
        <div class="min-w-[180px]">
            <select name="kategori" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none bg-white">
                <option value="">Semua Kategori</option>
                @foreach(\App\Models\Book::distinct()->pluck('kategori')->filter()->sort() as $k)
                    <option value="{{ $k }}" {{ request('kategori') == $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-5 py-2.5 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition text-sm font-medium">
            <i class="fas fa-search mr-1"></i> Cari
        </button>
        <a href="{{ route('admin.books.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition text-sm">
            Reset
        </a>
    </div>
</form>

<!-- Table -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Buku</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Stok</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($books as $i => $book)
                <tr class="table-row">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ ($books->currentPage() - 1) * $books->perPage() + $i + 1 }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($book->cover)
                                <img src="{{ Storage::url($book->cover) }}" class="w-10 h-14 object-cover rounded" alt="">
                            @else
                                <div class="w-10 h-14 bg-gray-100 rounded flex items-center justify-center">
                                    <i class="fas fa-book text-gray-300"></i>
                                </div>
                            @endif
                            <div>
                                <p class="text-sm font-medium text-gray-900 line-clamp-1">{{ $book->judul }}</p>
                                <p class="text-xs text-gray-500">{{ $book->penulis }} &middot; {{ $book->tahun ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm">{{ $book->kategori ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $book->stok > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $book->stok }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.books.show', $book) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Detail">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <a href="{{ route('admin.books.edit', $book) }}" class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Edit">
                                <i class="fas fa-edit text-sm"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Yakin hapus buku ini?')" class="inline">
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
        <p class="text-sm text-gray-500">Menampilkan {{ $books->firstItem() ?? 0 }}-{{ $books->lastItem() ?? 0 }} dari {{ $books->total() }}</p>
        {{ $books->links() }}
    </div>
</div>
@endsection
