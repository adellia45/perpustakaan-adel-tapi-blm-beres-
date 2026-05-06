<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::where('stok', '>', 0);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('penulis', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $books = $query->orderBy('created_at', 'desc')->paginate(12);
        $kategoriList = Book::distinct()->pluck('kategori')->filter()->sort();

        return view('user.beranda', compact('books', 'kategoriList'));
    }

    public function showBook(Book $book)
    {
        $book->load('peminjaman');
        $sudahPinjam = auth()->check()
            ? $book->peminjaman()
                ->where('user_id', auth()->id())
                ->where('status', 'dipinjam')
                ->exists()
            : false;

        return view('user.detail-buku', compact('book', 'sudahPinjam'));
    }
}