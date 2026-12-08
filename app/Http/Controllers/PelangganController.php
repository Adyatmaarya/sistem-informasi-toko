<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $kata_kunci = trim((string) $request->search);

        $query = Pelanggan::query()
            // Total belanja = jumlah total transaksi yang selesai
            ->withSum(['transaksi as total_belanja' => function ($q) {
                $q->where('status', 'selesai');
            }], 'total');

        if ($kata_kunci !== '') {
            $query->where(function ($q) use ($kata_kunci) {
                $q->where('nama_pelanggan', 'like', '%' . $kata_kunci . '%')
                    ->orWhere('no_hp', 'like', '%' . $kata_kunci . '%')
                    ->orWhere('alamat', 'like', '%' . $kata_kunci . '%');

                // Pencarian dengan ID, misalnya PLG-001
                if (preg_match('/^plg-?(\d+)$/i', $kata_kunci, $cocok)) {
                    $q->orWhere('id', (int) $cocok[1]);
                }
            });
        }

        $data_pelanggan = $query->orderBy('id')->paginate(10)->withQueryString();

        $total_pelanggan = Pelanggan::count();
        $no = 10 * ($data_pelanggan->currentPage() - 1) + 1;

        return view('pelanggan', compact(
            'data_pelanggan',
            'kata_kunci',
            'total_pelanggan',
            'no'
        ));
    }

    public function create()
    {
        return view('pelangganForm', ['pelanggan' => new Pelanggan()]);
    }

    public function store(Request $request)
    {
        Pelanggan::create($request->validate($this->aturan(), $this->pesan()));

        return redirect('/pelanggan')
            ->with('pesan', 'Data pelanggan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view('pelangganForm', compact('pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->update($request->validate($this->aturan(), $this->pesan()));

        return redirect('/pelanggan')
            ->with('pesan', 'Data pelanggan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        // Pelanggan yang punya transaksi tidak dihapus agar riwayat penjualan aman
        if ($pelanggan->transaksi()->exists()) {
            return redirect('/pelanggan')
                ->with('galat', 'Pelanggan tidak dapat dihapus karena sudah memiliki transaksi.');
        }

        $pelanggan->delete();

        return redirect('/pelanggan')
            ->with('pesan', 'Data pelanggan berhasil dihapus!');
    }

    private function aturan(): array
    {
        return [
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'alamat' => 'required|string|max:1000',
            'email' =>'nullable|email|max:255'
        ];
    }

    private function pesan(): array
    {
        return [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'no_hp.required' => 'Nomor telepon/WhatsApp wajib diisi.',
            'no_hp.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, tanda + dan -, sepanjang 8 sampai 20 karakter.',
            'alamat.required' => 'Alamat domisili wajib diisi.',
        ];
    }
}
