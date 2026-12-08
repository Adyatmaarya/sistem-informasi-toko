<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sitoko.com'],
            [
                'name' => 'Admin SITOKO',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'level' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@sitoko.com'],
            [
                'name' => 'Pelanggan SITOKO',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'level' => 'user',
            ]
        );

        $this->call([
            BarangSeeder::class,
            KategoriSeeder::class,
            PelangganSeeder::class,
            TransaksiSeeder::class,
        ]);

        $svgSample = '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300">'
            . '<rect width="400" height="300" fill="#eef2ff"/>'
            . '<text x="200" y="155" font-family="Arial, sans-serif" font-size="22" fill="#3730a3" text-anchor="middle">Foto Produk SITOKO</text>'
            . '</svg>';

        Storage::disk('public')->put('gambar-barang/produk-contoh.svg', $svgSample);

        Barang::orderByDesc('id')
            ->limit(4)
            ->update(['gambar' => 'gambar-barang/produk-contoh.svg']);
    }
}
