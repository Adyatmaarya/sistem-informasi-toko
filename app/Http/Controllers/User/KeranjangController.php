<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    private const KUNCI = 'keranjang';

    public function index()
    {
        $peringatan = [];
        $keranjang = session(self::KUNCI, []);
        $barang = Barang::whereIn('id', array_keys($keranjang))->get()->keyBy('id');
        $item = collect();

        foreach ($keranjang as $id => $jumlah) {
            $produk = $barang->get($id);

            // Barang sudah dihapus admin atau stoknya habis
            if (!$produk || $produk->stok < 1) {
                unset($keranjang[$id]);
                $peringatan[] = ($produk->nama_barang ?? 'Sebuah barang') . ' tidak tersedia lagi dan dikeluarkan dari keranjang.';
                continue;
            }

            // Stok berkurang setelah barang dimasukkan ke keranjang
            if ($jumlah > $produk->stok) {
                $jumlah = $keranjang[$id] = $produk->stok;
                $peringatan[] = 'Jumlah ' . $produk->nama_barang . ' disesuaikan dengan stok tersedia (' . $produk->stok . ').';
            }

            $item->push([
                'barang' => $produk,
                'jumlah' => $jumlah,
                'subtotal' => $produk->harga * $jumlah,
            ]);
        }

        session([self::KUNCI => $keranjang]);

        $total = $item->sum('subtotal');
        $total_unit = $item->sum('jumlah');

        return view('user.keranjang', compact('item', 'total', 'total_unit', 'peringatan'));
    }

    public function tambah(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->stok < 1) {
            return back()->with('galat', $barang->nama_barang . ' sedang habis.');
        }

        $keranjang = session(self::KUNCI, []);
        $jumlah_baru = ($keranjang[$barang->id] ?? 0) + 1;

        if ($jumlah_baru > $barang->stok) {
            return back()->with('galat', 'Jumlah ' . $barang->nama_barang . ' di keranjang sudah mencapai stok tersedia (' . $barang->stok . ').');
        }

        $keranjang[$barang->id] = $jumlah_baru;
        session([self::KUNCI => $keranjang]);

        return back()->with('pesan', $barang->nama_barang . ' ditambahkan ke keranjang.');
    }

    public function ubah(Request $request, $id)
    {
        $request->validate(
            ['jumlah' => 'required|integer|min:1'],
            [
                'jumlah.required' => 'Jumlah wajib diisi.',
                'jumlah.integer' => 'Jumlah harus berupa angka.',
                'jumlah.min' => 'Jumlah minimal 1.',
            ]
        );

        $keranjang = session(self::KUNCI, []);

        if (!isset($keranjang[$id])) {
            return redirect()->route('user.keranjang');
        }

        $barang = Barang::findOrFail($id);

        if ($request->jumlah > $barang->stok) {
            return redirect()->route('user.keranjang')
                ->with('galat', 'Jumlah ' . $barang->nama_barang . ' melebihi stok tersedia (' . $barang->stok . ').');
        }

        $keranjang[$id] = (int) $request->jumlah;
        session([self::KUNCI => $keranjang]);

        return redirect()->route('user.keranjang')->with('pesan', 'Jumlah barang diperbarui.');
    }

    public function hapus($id)
    {
        $keranjang = session(self::KUNCI, []);
        unset($keranjang[$id]);
        session([self::KUNCI => $keranjang]);

        return redirect()->route('user.keranjang')->with('pesan', 'Barang dihapus dari keranjang.');
    }
}