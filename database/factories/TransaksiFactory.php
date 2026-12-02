<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Total diisi 0 lebih dulu; TransaksiSeeder menghitung total dari detail barang.
 *
 * @extends Factory<Transaksi>
 */
class TransaksiFactory extends Factory
{
    protected $model = Transaksi::class;

    public function definition(): array
    {
        return [
            'pelanggan_id' => Pelanggan::factory(),
            'tanggal' => now('Asia/Jakarta')->toDateString(),
            'waktu' => fake()->time('H:i:s'),
            'total' => 0,
            'kasir' => fake()->randomElement(['Admin Toko', 'Kasir 01', 'Kasir 02']),
            'metode_pembayaran' => fake()->randomElement(array_keys(Transaksi::METODE)),
            'status' => 'selesai',
        ];
    }
}
