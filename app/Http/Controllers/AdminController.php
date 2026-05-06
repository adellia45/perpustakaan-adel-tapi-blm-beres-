<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBuku = Book::count();
        $totalAnggota = User::where('role', 'user')->count();
        $totalDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $totalTerlambat = Peminjaman::where('status', 'terlambat')->count();
        $totalDikembalikan = Peminjaman::where('status', 'dikembalikan')->count();

        $peminjamanTerbaru = Peminjaman::with(['user', 'book'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBuku', 'totalAnggota', 'totalDipinjam',
            'totalTerlambat', 'totalDikembalikan', 'peminjamanTerbaru'
        ));
    }
}