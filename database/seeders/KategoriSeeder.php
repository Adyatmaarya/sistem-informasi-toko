<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Mengisi tabel kategori dari nama kategori yang sudah dipakai di tabel barang.
     * Aman dijalankan berulang kali (firstOrCreate).
     */
    public function run(): void
    {
        $nama = Barang::whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->pluck('kategori');

        foreach ($nama as $item) {
            Kategori::firstOrCreate(['nama_kategori' => $item]);
        }
    }
}
