@extends('admin.layout')
@section('title', 'Edit Buku - Perpustakaan')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-900">Edit Buku</h2>
    <p class="text-gray-500 mt-1">Perbarui data buku: {{ $book->judul }}</p>
</div>

<form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 max-w-3xl">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Buku <span class="text-red-500">*</span></label>
            <input type="text" name="judul" value="{{ old('judul', $book->judul) }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
            @error('judul') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Penulis <span class="text-red-500">*</span></label>
            <input type="text" name="penulis" value="{{ old('penulis', $book->penulis) }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
            @error('penulis') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">ISBN</label>
            <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
            @error('isbn') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Penerbit</label>
            <input type="text" name="penerbit" value="{{ old('penerbit', $book->penerbit) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Tahun Terbit</label>
            <input type="number" name="tahun" value="{{ old('tahun', $book->tahun) }}" min="1900" max="{{ date('Y') + 1 }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
            @error('tahun') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori</label>
            <input type="text" name="kategori" value="{{ old('kategori', $book->kategori) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok <span class="text-red-500">*</span></label>
            <input type="number" name="stok" value="{{ old('stok', $book->stok) }}" min="0" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
            @error('stok') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Cover Buku</label>
            @if($book->cover)
                <img src="{{ Storage::url($book->cover) }}" class="w-20 h-28 object-cover rounded mb-2" alt="">
            @endif
            <input type="file" name="cover" accept="image/*" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm file:mr-4 file:py-1.5 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
            <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah cover</p>
            @error('cover') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Sinopsis</label>
            <textarea name="sinopsis" rows="4" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none resize-none">{{ old('sinopsis', $book->sinopsis) }}</textarea>
        </div>
    </div>

    <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
        <button type="submit" class="px-6 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-medium text-sm">
            <i class="fas fa-save mr-2"></i> Perbarui Buku
        </button>
        <a href="{{ route('admin.books.index') }}" class="px-6 py-2.5 border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition text-sm">
            Batal
        </a>
    </div>
</form>
@endsection
