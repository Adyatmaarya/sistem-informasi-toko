<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    // Barang dengan stok sampai batas ini dianggap menipis
    private const BATAS_STOK_MENIPIS = 5;

    public function index()
    {
        // STATISTIK UTAMA
        $total_barang = Barang::count();
        $total_kategori = Kategori::count();
        $total_pelanggan = Pelanggan::count();
        $total_transaksi = Transaksi::selesai()->count();
        $nilai_transaksi = Transaksi::selesai()->sum('total');

        $barang_bulan_ini = Barang::where('created_at', '>=', now()->startOfMonth())->count();
        $pelanggan_minggu_ini = Pelanggan::where('created_at', '>=', now()->startOfWeek())->count();

        // BARANG PALING SERING DIBELI (berdasarkan jumlah unit terjual)
        $barang_terlaris = DetailTransaksi::whereHas('transaksi', function ($query) {
                $query->selesai();
            })
            ->selectRaw('nama_barang, SUM(jumlah) as total_terjual')
            ->groupBy('nama_barang')
            ->orderByDesc('total_terjual')
            ->orderBy('nama_barang')
            ->limit(5)
            ->get();

        $aktivitas = $this->aktivitasTerbaru();

        return view('dashboard', compact(
            'total_barang',
            'total_kategori',
            'total_pelanggan',
            'total_transaksi',
            'nilai_transaksi',
            'barang_bulan_ini',
            'pelanggan_minggu_ini',
            'barang_terlaris',
            'aktivitas'
        ));
    }

    /**
     * Menggabungkan transaksi berhasil, stok menipis, dan pelanggan baru
     * menjadi satu daftar yang diurutkan dari yang paling baru.
     */
    private function aktivitasTerbaru()
    {
        $transaksi = Transaksi::selesai()
            ->with('pelanggan')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(5)
            ->get()
            ->map(fn ($trx) => [
                'tipe' => 'INV',
                'judul' => 'Transaksi Berhasil: ' . $trx->no_faktur,
                'deskripsi' => ($trx->pelanggan->nama_pelanggan ?? '-')
                    . ' • Rp ' . number_format($trx->total, 0, ',', '.'),
                'waktu' => $trx->waktu_lengkap,
                'badge' => null,
            ]);

        $stok = Barang::where('stok', '<=', self::BATAS_STOK_MENIPIS)
            ->orderBy('stok')
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get()
            ->map(fn ($barang) => [
                'tipe' => '!',
                'judul' => $barang->stok > 0 ? 'Peringatan Stok Menipis' : 'Stok Habis',
                'deskripsi' => $barang->nama_barang . ' tersisa ' . $barang->stok . ' unit',
                'waktu' => $barang->updated_at,
                'badge' => 'Cek Stok',
            ]);

        $pelanggan = Pelanggan::latest()
            ->limit(5)
            ->get()
            ->map(fn ($item) => [
                'tipe' => 'USR',
                'judul' => 'Pelanggan Baru Terdaftar',
                'deskripsi' => $item->nama_pelanggan,
                'waktu' => $item->created_at,
                'badge' => null,
            ]);

        return $transaksi
            ->concat($stok)
            ->concat($pelanggan)
            ->filter(fn ($item) => $item['waktu'] !== null)
            ->sortByDesc('waktu')
            ->take(8)
            ->values();
    }
}
