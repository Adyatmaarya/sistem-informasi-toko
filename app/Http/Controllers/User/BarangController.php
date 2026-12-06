<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $kata_kunci = trim((string) $request->search);
        $kategori_dipilih = $request->kategori;

        $barang = Barang::query()
            ->when($kata_kunci !== '', function ($query) use ($kata_kunci) {
                $query->where('nama_barang', 'like', '%' . $kata_kunci . '%');
            })
            ->when($kategori_dipilih, function ($query) use ($kategori_dipilih) {
                $query->where('kategori', $kategori_dipilih);
            })
            ->orderByRaw('stok = 0')   
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $kategori = Kategori::withCount('barang')->orderBy('nama_kategori')->get();

        return view('user.barang', compact('barang', 'kategori', 'kata_kunci', 'kategori_dipilih'));
    }
}