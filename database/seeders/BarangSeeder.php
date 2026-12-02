<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for($i=0; $i < 20; $i++){
            Barang::create([
                'nama_barang' => fake()->randomElement([
                    'Mouse',
                    'Keyboard',
                    'Monitor',
                    'Flashdisk',
                    'Harddisk',
                    'SSD',
                    'Webcam',
                    'Headset',
                    'Speaker',
                    'Printer',
                ]),
                'kategori' => fake()->randomElement([
                    'Aksesoris',
                    'Elektronik',
                    'Penyimpanan',
                    'Komponen',
                ]),
                'harga' => fake()->numberBetween(50000, 2000000),

                'stok' => fake()->numberBetween(1, 100),

            ]);
        }
    }
}
