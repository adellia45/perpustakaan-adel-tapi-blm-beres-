<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Book;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    // ===== ADMIN =====
    public function adminIndex(Request $request)
    {
        $query = Peminjaman::with(['user', 'book']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', '%' . $request->search . '%'))
                  ->orWhereHas('book', fn($b) => $b->where('judul', 'like', '%' . $request->search . '%'));
            });
        }

        $peminjaman = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function adminCreate()
    {
        $users = \App\Models\User::where('role', 'user')->orderBy('name')->get();
        $books = Book::where('stok', '>', 0)->orderBy('judul')->get();
        return view('admin.peminjaman.create', compact('users', 'books'));
    }

    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'catatan' => 'nullable|string',
        ]);

        // Cek stok
        $book = Book::find($validated['book_id']);
        if ($book->stok <= 0) {
            return back()->with('error', 'Stok buku habis.')->withInput();
        }

        // Cek apakah user sudah pinjam buku yang sama dan belum dikembalikan
        $sudahPinjam = Peminjaman::where('user_id', $validated['user_id'])
            ->where('book_id', $validated['book_id'])
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'User sudah meminjam buku ini dan belum mengembalikan.')->withInput();
        }

        $validated['status'] = 'dipinjam';
        Peminjaman::create($validated);

        // Kurangi stok
        $book->decrement('stok');

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function adminShow(Peminjaman $peminjaman)
    {
        $peminjaman->load(['user', 'book']);
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        $peminjaman->update([
            'tanggal_dikembalikan' => Carbon::now()->toDateString(),
            'status' => 'dikembalikan',
        ]);

        // Tambah stok
        $peminjaman->book->increment('stok');

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Buku berhasil dicatat sebagai dikembalikan.');
    }

    // ===== USER =====
    public function userIndex()
    {
        $peminjaman = Peminjaman::with('book')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.riwayat', compact('peminjaman'));
    }

    public function userPinjam(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'tanggal_kembali' => 'required|date|after:today',
        ]);

        $book = Book::find($validated['book_id']);

        if ($book->stok <= 0) {
            return back()->with('error', 'Maaf, stok buku habis.');
        }

        // Cek sudah pinjam buku yang sama
        $sudahPinjam = Peminjaman::where('user_id', auth()->id())
            ->where('book_id', $validated['book_id'])
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Anda sudah meminjam buku ini. Silakan kembalikan terlebih dahulu.');
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'book_id' => $validated['book_id'],
            'tanggal_pinjam' => Carbon::now()->toDateString(),
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'status' => 'dipinjam',
        ]);

        $book->decrement('stok');

        return redirect()->route('user.riwayat')
            ->with('success', 'Peminjaman berhasil. Silakan ambil buku di perpustakaan.');
    }
}