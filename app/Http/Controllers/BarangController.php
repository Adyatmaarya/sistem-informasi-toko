<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Notifications\NewBarangNotification;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $batas = 8;
        $jumlah_barang = Barang::count();

        $nama_kategori = $request->kategori;
        $kata_kunci = $request->search;

        $query = Barang::orderBy('id', 'desc');

        if ($nama_kategori) {
            $query->where('kategori', $nama_kategori);
        }

        if ($kata_kunci) {
            $query->where(
                'nama_barang',
                'like',
                '%' . $kata_kunci . '%'
            );
        }

        $daftar_barang = $query->paginate($batas)->withQueryString();

        $no = $batas * ($daftar_barang->currentPage() - 1) + 1;

        $kategori = Barang::select('kategori')
            ->distinct()
            ->get();

        $total_barang = Barang::count();
        $total_harga = Barang::sum('harga');
        $harga_tertinggi = Barang::max('harga');
        $harga_terendah = Barang::min('harga');

        return view('barang', compact(
            'daftar_barang',
            'no',
            'jumlah_barang',
            'kategori',
            'nama_kategori',
            'kata_kunci',
            'total_barang',
            'total_harga',
            'harga_tertinggi',
            'harga_terendah'
        ));
    }

    public function create()
    {
        return view('barangCreate');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'tanggal_masuk' => 'nullable|date',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kategori.required' => 'Kategori barang wajib diisi.',
            'harga.required' => 'Harga barang wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',
            'stok.required' => 'Stok barang wajib diisi.',
            'stok.integer' => 'Stok harus berupa bilangan bulat.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'tanggal_masuk.date' => 'Tanggal masuk harus berupa tanggal yang valid.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('gambar-barang', 'public');
        }

        Barang::create($validated);

        return redirect('/barang')
            ->with('pesan', 'Data barang berhasil ditambahkan!');

                // Mengirim notifikasi kepada seluruh pengguna
        $users = User::all();

        foreach ($users as $user) {
            $user->notify(new BarangBaruNotification($barang));
        }
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);

        return view('barangEdit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'tanggal_masuk' => 'nullable|date',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kategori.required' => 'Kategori barang wajib diisi.',
            'harga.required' => 'Harga barang wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',
            'stok.required' => 'Stok barang wajib diisi.',
            'stok.integer' => 'Stok harus berupa bilangan bulat.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'tanggal_masuk.date' => 'Tanggal masuk harus berupa tanggal yang valid.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $barang = Barang::findOrFail($id);

        $data = $request->only([
            'nama_barang',
            'kategori',
            'harga',
            'stok',
            'tanggal_masuk',
        ]);

        if ($request->hasFile('gambar')) {
            $gambarBaru = $request->file('gambar')
                ->store('gambar-barang', 'public');

            $gambarLama = $barang->gambar;

            $data['gambar'] = $gambarBaru;
        }

        $barang->update($data);

        if ($request->hasFile('gambar') && $gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect('/barang')
            ->with('pesan', 'Data barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->gambar) {
            Storage::disk('public')->delete($barang->gambar);
        }

        $barang->delete();

        return redirect('/barang')
            ->with('pesan', 'Data barang berhasil dihapus!');
    }
}
