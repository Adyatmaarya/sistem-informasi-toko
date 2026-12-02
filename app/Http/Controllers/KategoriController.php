<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $kata_kunci = $request->search;

        $data_kategori = Kategori::withCount('barang')
            ->when($kata_kunci, function ($query) use ($kata_kunci) {
                $query->where('nama_kategori', 'like', '%' . $kata_kunci . '%');
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        // STATISTIK
        $total_kategori = Kategori::count();
        $kategori_aktif = Kategori::has('barang')->count();

        $total_barang_terhubung = Barang::whereIn(
            'kategori',
            Kategori::select('nama_kategori')
        )->count();

        $rata_rata = $total_kategori > 0
            ? round($total_barang_terhubung / $total_kategori)
            : 0;

        // Kategori terlaris = kategori dengan unit terjual terbanyak
        $kategori_terlaris = DetailTransaksi::join('barang', 'detail_transaksi.barang_id', '=', 'barang.id')
            ->join('transaksi', 'detail_transaksi.transaksi_id', '=', 'transaksi.id')
            ->where('transaksi.status', 'selesai')
            ->selectRaw('barang.kategori as nama, SUM(detail_transaksi.jumlah) as total_terjual')
            ->groupBy('barang.kategori')
            ->orderByDesc('total_terjual')
            ->first();

        return view('kategori', compact(
            'data_kategori',
            'kata_kunci',
            'total_kategori',
            'kategori_aktif',
            'total_barang_terhubung',
            'rata_rata',
            'kategori_terlaris'
        ));
    }

    public function create()
    {
        return view('kategoriForm', ['kategori' => new Kategori()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            ['nama_kategori' => 'required|string|max:255|unique:kategori,nama_kategori'],
            $this->pesan()
        );

        Kategori::create($validated);

        return redirect('/kategori')
            ->with('pesan', 'Data kategori berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);

        return view('kategoriForm', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate(
            ['nama_kategori' => [
                'required', 'string', 'max:255',
                Rule::unique('kategori', 'nama_kategori')->ignore($kategori->id),
            ]],
            $this->pesan()
        );

        // barang.kategori menyimpan nama kategori, jadi ikut diperbarui
        DB::transaction(function () use ($kategori, $validated) {
            $namaLama = $kategori->nama_kategori;

            $kategori->update($validated);

            Barang::where('kategori', $namaLama)
                ->update(['kategori' => $validated['nama_kategori']]);
        });

        return redirect('/kategori')
            ->with('pesan', 'Data kategori berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        if ($kategori->barang()->exists()) {
            return redirect('/kategori')
                ->with('galat', 'Kategori tidak dapat dihapus karena masih memiliki barang.');
        }

        $kategori->delete();

        return redirect('/kategori')
            ->with('pesan', 'Data kategori berhasil dihapus!');
    }

    private function pesan(): array
    {
        return [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 255 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
        ];
    }
}
