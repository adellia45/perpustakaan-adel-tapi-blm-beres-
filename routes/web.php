<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PasswordController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Redirect berdasarkan role setelah login
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('beranda');
    }
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (dari Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    // Profil (dipakai admin & user)
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.show');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    // TAMBAHKAN INI — Ubah password dari Breeze
    Route::put('/password', [App\Http\Controllers\PasswordController::class, 'update'])
        ->name('password.update');

    // Verifikasi email dari Breeze
    Route::post('/email/verification-notification', [App\Http\Controllers\Auth\EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD Buku
    Route::resource('books', BookController::class);

    // Peminjaman
    Route::get('/peminjaman', [PeminjamanController::class, 'adminIndex'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [PeminjamanController::class, 'adminCreate'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'adminStore'])->name('peminjaman.store');
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'adminShow'])->name('peminjaman.show');
    Route::post('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');

    // Data Anggota (Read + Delete)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {
    // Beranda - katalog buku
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');
    Route::get('/buku/{book}', [BerandaController::class, 'showBook'])->name('buku.detail');

    // Pinjam buku
    Route::post('/pinjam', [PeminjamanController::class, 'userPinjam'])->name('user.pinjam');

    // Riwayat peminjaman
    Route::get('/riwayat', [PeminjamanController::class, 'userIndex'])->name('user.riwayat');
});