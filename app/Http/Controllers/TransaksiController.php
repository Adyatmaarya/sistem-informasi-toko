<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $kata_kunci = trim((string) $request->search);
        $metode = $request->metode;

        if (! array_key_exists((string) $metode, Transaksi::METODE)) {
            $metode = null;
        }

        $query = Transaksi::with('pelanggan')
            ->orderByDesc('tanggal')
            ->orderByDesc('waktu')
            ->orderByDesc('id');

        if ($kata_kunci !== '') {
            $query->where(function ($q) use ($kata_kunci) {
                $q->where('no_faktur', 'like', '%' . $kata_kunci . '%')
                    ->orWhere('kasir', 'like', '%' . $kata_kunci . '%')
                    ->orWhereHas('pelanggan', function ($p) use ($kata_kunci) {
                        $p->where('nama_pelanggan', 'like', '%' . $kata_kunci . '%');
                    });
            });
        }

        if ($metode) {
            $query->where('metode_pembayaran', $metode);
        }

        $data_transaksi = $query->paginate(10)->withQueryString();
        $no = 10 * ($data_transaksi->currentPage() - 1) + 1;
        $total_transaksi = Transaksi::count();

        // STATISTIK PENJUALAN HARI INI (hanya transaksi selesai, zona waktu WIB)
        $hari_ini = Transaksi::selesai()->whereDate('tanggal', now('Asia/Jakarta')->toDateString());

        $jumlah_hari_ini = (clone $hari_ini)->count();
        $penjualan_hari_ini = (clone $hari_ini)->sum('total');

        $per_metode = (clone $hari_ini)
            ->selectRaw('metode_pembayaran, COUNT(*) as jumlah, SUM(total) as total')
            ->groupBy('metode_pembayaran')
            ->get()
            ->keyBy('metode_pembayaran');

        return view('transaksi', compact(
            'data_transaksi',
            'no',
            'total_transaksi',
            'kata_kunci',
            'metode',
            'jumlah_hari_ini',
            'penjualan_hari_ini',
            'per_metode'
        ));
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'detail'])->findOrFail($id);

        return view('transaksiStruk', compact('transaksi'));
    }
}
