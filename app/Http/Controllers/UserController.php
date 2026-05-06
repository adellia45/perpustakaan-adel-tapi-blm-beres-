<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('nim', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load('peminjaman.book');
        return view('admin.users.show', compact('user'));
    }

    public function destroy(User $user)
    {
        $dipinjam = $user->peminjaman()->where('status', 'dipinjam')->count();
        if ($dipinjam > 0) {
            return back()->with('error', 'User masih memiliki buku yang dipinjam dan tidak bisa dihapus.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }
}