<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleController;

// Halaman utama
Route::get('/', function () {
    return redirect('/login');
});

// ROUTE GOOGLE SSO
// Hanya bisa diakses oleh pengguna yang belum login
Route::middleware(['guest'])->group(function () {

    // Mengarahkan pengguna ke halaman login Google
    Route::get('/auth/google', [GoogleController::class, 'redirect'])
        ->name('google.redirect');

    // Menerima callback dari Google
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
        ->name('google.callback');

});

// Route untuk admin dan user yang sudah login
Route::middleware(['auth'])->group(function () {

    // Menandai notifikasi sebagai sudah dibaca
    Route::post('/notifications/{id}/read', function ($id) {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return back();
    })->name('notifications.read');


    // BARANG
    Route::get('/barang', [BarangController::class, 'index'])
        ->name('barang.index');

    Route::get('/barang/search', [BarangController::class, 'search'])
        ->name('barang.search');

    // KATEGORI
    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

    // PELANGGAN
    Route::get('/pelanggan', [PelangganController::class, 'index'])
        ->name('pelanggan.index');

    // TRANSAKSI
    Route::get('/transaksi', [TransaksiController::class, 'index'])
        ->name('transaksi.index');

    // STRUK TRANSAKSI
    Route::get('/transaksi/{id}/struk', [TransaksiController::class, 'show'])
        ->whereNumber('id')
        ->name('transaksi.struk');

});

// Route khusus admin
Route::middleware(['auth', 'admin'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // TAMBAH BARANG
    Route::get('/barang/create', [BarangController::class, 'create'])
        ->name('barang.create');

    Route::post('/barang', [BarangController::class, 'store'])
        ->name('barang.store');

    // EDIT BARANG
    Route::get('/barang/edit/{id}', [BarangController::class, 'edit'])
        ->name('barang.edit');

    Route::post('/barang/update/{id}', [BarangController::class, 'update'])
        ->name('barang.update');

    // HAPUS BARANG
    Route::delete('/barang/delete/{id}', [BarangController::class, 'destroy'])
        ->name('barang.destroy');

    // KATEGORI (hanya admin)
    Route::get('/kategori/create', [KategoriController::class, 'create'])
        ->name('kategori.create');

    Route::post('/kategori', [KategoriController::class, 'store'])
        ->name('kategori.store');

    Route::get('/kategori/edit/{id}', [KategoriController::class, 'edit'])
        ->name('kategori.edit');

    Route::post('/kategori/update/{id}', [KategoriController::class, 'update'])
        ->name('kategori.update');

    Route::delete('/kategori/delete/{id}', [KategoriController::class, 'destroy'])
        ->name('kategori.destroy');

    // PELANGGAN (hanya admin)
    Route::get('/pelanggan/create', [PelangganController::class, 'create'])
        ->name('pelanggan.create');

    Route::post('/pelanggan', [PelangganController::class, 'store'])
        ->name('pelanggan.store');

    Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit'])
        ->name('pelanggan.edit');

    Route::post('/pelanggan/update/{id}', [PelangganController::class, 'update'])
        ->name('pelanggan.update');

    Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'destroy'])
        ->name('pelanggan.destroy');

});
