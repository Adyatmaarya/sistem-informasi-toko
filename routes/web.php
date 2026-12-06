<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\User\BerandaController;
use App\Http\Controllers\User\BarangController as UserBarangController;
use App\Http\Controllers\User\KeranjangController;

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

// ROUTE UNTUK SEMUA PENGGUNA YANG SUDAH LOGIN
Route::middleware(['auth'])->group(function () {

    // Menandai notifikasi sebagai sudah dibaca
    Route::post('/notifications/{id}/read', function ($id) {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return back();
    })->name('notifications.read');

});

// ROUTE KHUSUS USER
Route::middleware(['auth', 'user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        Route::get('/beranda', [BerandaController::class, 'index'])
            ->name('beranda');

        Route::get('/barang', [UserBarangController::class, 'index'])
            ->name('barang');

        // KERANJANG
        Route::get('/keranjang', [KeranjangController::class, 'index'])
            ->name('keranjang');

        Route::post('/keranjang/tambah/{id}', [KeranjangController::class, 'tambah'])
            ->whereNumber('id')
            ->name('keranjang.tambah');

        Route::post('/keranjang/ubah/{id}', [KeranjangController::class, 'ubah'])
            ->whereNumber('id')
            ->name('keranjang.ubah');

        Route::delete('/keranjang/hapus/{id}', [KeranjangController::class, 'hapus'])
            ->whereNumber('id')
            ->name('keranjang.hapus');

    });

// ROUTE KHUSUS ADMIN
Route::middleware(['auth', 'admin'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // BARANG
    Route::get('/barang', [BarangController::class, 'index'])
        ->name('barang.index');

    Route::get('/barang/search', [BarangController::class, 'search'])
        ->name('barang.search');

    Route::get('/barang/create', [BarangController::class, 'create'])
        ->name('barang.create');

    Route::post('/barang', [BarangController::class, 'store'])
        ->name('barang.store');

    Route::get('/barang/edit/{id}', [BarangController::class, 'edit'])
        ->name('barang.edit');

    Route::post('/barang/update/{id}', [BarangController::class, 'update'])
        ->name('barang.update');

    Route::delete('/barang/delete/{id}', [BarangController::class, 'destroy'])
        ->name('barang.destroy');

    // KATEGORI
    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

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

    // PELANGGAN
    Route::get('/pelanggan', [PelangganController::class, 'index'])
        ->name('pelanggan.index');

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

    // TRANSAKSI
    Route::get('/transaksi', [TransaksiController::class, 'index'])
        ->name('transaksi.index');

    // STRUK TRANSAKSI
    Route::get('/transaksi/{id}/struk', [TransaksiController::class, 'show'])
        ->whereNumber('id')
        ->name('transaksi.struk');

});