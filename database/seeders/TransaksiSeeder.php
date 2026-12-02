<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    /**
     * Membuat transaksi uji beserta rincian barangnya.
     * Butuh data barang dan pelanggan (jalankan BarangSeeder dan PelangganSeeder dulu).
     */
    public function run(): void
    {
        if (Transaksi::count() > 0) {
            $this->command?->warn('Tabel transaksi sudah berisi data, seeder dilewati.');
            return;
        }

        $barang = Barang::all();
        $pelanggan = Pelanggan::all();

        if ($barang->isEmpty() || $pelanggan->isEmpty()) {
            $this->command?->warn('Data barang atau pelanggan kosong, jalankan BarangSeeder dan PelangganSeeder dulu.');
            return;
        }

        $sekarang = now('Asia/Jakarta');

        for ($i = 0; $i < 30; $i++) {
            // 6 transaksi pertama terjadi hari ini, sisanya 1-14 hari ke belakang
            $tanggal = $i < 6
                ? $sekarang->copy()
                : $sekarang->copy()->subDays(fake()->numberBetween(1, 14));

            $jam = $i < 6
                ? fake()->numberBetween(7, max(7, $sekarang->hour))
                : fake()->numberBetween(8, 20);

            $transaksi = Transaksi::factory()->create([
                'pelanggan_id' => $pelanggan->random()->id,
                'tanggal' => $tanggal->toDateString(),
                'waktu' => sprintf('%02d:%02d:00', $jam, fake()->numberBetween(0, 59)),
            ]);

            $total = 0;

            foreach ($barang->random(min($barang->count(), fake()->numberBetween(1, 3))) as $item) {
                $jumlah = fake()->numberBetween(1, 4);

                $transaksi->detail()->create([
                    'barang_id' => $item->id,
                    'nama_barang' => $item->nama_barang,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $item->harga,
                ]);

                $total += $jumlah * $item->harga;
            }

            $transaksi->update([
                'total' => $total,
                'no_faktur' => 'TRK-' . $tanggal->format('Ymd') . '-' . str_pad($transaksi->id, 3, '0', STR_PAD_LEFT),
            ]);
        }
    }
}
