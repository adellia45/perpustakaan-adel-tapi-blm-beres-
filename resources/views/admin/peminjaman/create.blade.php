@extends('admin.layout')
@section('title', 'Tambah Peminjaman - Perpustakaan')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-900">Tambah Peminjaman</h2>
    <p class="text-gray-500 mt-1">Catat peminjaman buku baru</p>
</div>

<form method="POST" action="{{ route('admin.peminjaman.store') }}" class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 max-w-2xl">
    @csrf
    <div class="space-y-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Anggota <span class="text-red-500">*</span></label>
            <select name="user_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none bg-white">
                <option value="">-- Pilih Anggota --</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->nim ?? $u->email }})</option>
                @endforeach
            </select>
            @error('user_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Buku <span class="text-red-500">*</span></label>
            <select name="book_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none bg-white">
                <option value="">-- Pilih Buku (Stok > 0) --</option>
                @foreach($books as $b)
                    <option value="{{ $b->id }}" {{ old('book_id') == $b->id ? 'selected' : '' }}>{{ $b->judul }} (Stok: {{ $b->stok }})</option>
                @endforeach
            </select>
            @error('book_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Pinjam <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', now()->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                @error('tanggal_pinjam') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Kembali <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                @error('tanggal_kembali') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Catatan</label>
            <textarea name="catatan" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none resize-none">{{ old('catatan') }}</textarea>
        </div>
    </div>

    <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
        <button type="submit" class="px-6 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-medium text-sm">
            <i class="fas fa-save mr-2"></i> Simpan Peminjaman
        </button>
        <a href="{{ route('admin.peminjaman.index') }}" class="px-6 py-2.5 border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition text-sm">Batal</a>
    </div>
</form>
@endsection
