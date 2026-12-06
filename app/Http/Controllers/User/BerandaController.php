<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;

class BerandaController extends Controller
{
    public function index()
    {
        // Hanya barang yang stoknya masih ada
        $produk_terbaru = Barang::where('stok', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        // Jumlah produk per kategori hanya menghitung barang yang stoknya masih ada
        $kategori = Kategori::withCount(['barang' => function ($query) {
                $query->where('stok', '>', 0);
            }])
            ->orderBy('nama_kategori')
            ->get();

        return view('user.beranda', compact('produk_terbaru', 'kategori'));
    }
}