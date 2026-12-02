<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        // Hanya mengisi jika tabel masih kosong agar data asli tidak tercampur
        if (Pelanggan::count() > 0) {
            return;
        }

        Pelanggan::factory()->count(12)->create();
    }
}
