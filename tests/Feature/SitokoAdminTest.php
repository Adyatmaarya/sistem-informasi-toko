<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitokoAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['level' => 'admin']);
    }

    private function user(): User
    {
        return User::factory()->create(['level' => 'user']);
    }

    private function buatTransaksi(Pelanggan $p, array $items, array $attr = []): Transaksi
    {
        $trx = Transaksi::create(array_merge([
            'pelanggan_id' => $p->id,
            'tanggal' => now('Asia/Jakarta')->toDateString(),
            'waktu' => '08:00:00',
            'total' => 0,
            'kasir' => 'Kasir 01',
            'metode_pembayaran' => 'tunai',
            'status' => 'selesai',
        ], $attr));

        $total = 0;
        foreach ($items as [$barang, $jumlah]) {
            $trx->detail()->create([
                'barang_id' => $barang->id,
                'nama_barang' => $barang->nama_barang,
                'jumlah' => $jumlah,
                'harga_satuan' => $barang->harga,
            ]);
            $total += $jumlah * $barang->harga;
        }
        $trx->update(['total' => $total, 'no_faktur' => 'TRK-TEST-' . $trx->id]);

        return $trx;
    }

    private function barang(string $nama, string $kategori, int $harga, int $stok): Barang
    {
        return Barang::create([
            'nama_barang' => $nama, 'kategori' => $kategori,
            'harga' => $harga, 'stok' => $stok,
        ]);
    }

    public function test_dashboard_menghitung_statistik_dan_barang_terlaris_per_unit(): void
    {
        $a = $this->barang('Mouse', 'Aksesoris', 100000, 10);
        $b = $this->barang('SSD', 'Penyimpanan', 500000, 3);   // stok menipis
        Kategori::create(['nama_kategori' => 'Aksesoris']);
        Kategori::create(['nama_kategori' => 'Penyimpanan']);
        $p = Pelanggan::factory()->create();

        // Mouse: 2 transaksi = 7 unit (terlaris). SSD: 1 transaksi bernilai besar = 2 unit.
        $this->buatTransaksi($p, [[$a, 3]]);
        $this->buatTransaksi($p, [[$a, 4], [$b, 2]]);
        // Transaksi batal tidak boleh dihitung
        $this->buatTransaksi($p, [[$b, 50]], ['status' => 'batal']);

        $res = $this->actingAs($this->admin())->get('/dashboard');
        $res->assertOk();

        $this->assertSame(2, $res->viewData('total_barang'));
        $this->assertSame(2, $res->viewData('total_kategori'));
        $this->assertSame(1, $res->viewData('total_pelanggan'));
        $this->assertSame(2, $res->viewData('total_transaksi'));
        $this->assertEquals(1700000, $res->viewData('nilai_transaksi'));

        $top = $res->viewData('barang_terlaris');
        $this->assertSame('Mouse', $top[0]->nama_barang);
        $this->assertEquals(7, $top[0]->total_terjual);
        $this->assertSame('SSD', $top[1]->nama_barang);
        $this->assertEquals(2, $top[1]->total_terjual);

        $tipe = $res->viewData('aktivitas')->pluck('judul')->implode('|');
        $this->assertStringContainsString('Transaksi Berhasil', $tipe);
        $this->assertStringContainsString('Peringatan Stok Menipis', $tipe);
        $this->assertStringContainsString('Pelanggan Baru Terdaftar', $tipe);
    }

    public function test_dashboard_kosong_tidak_error(): void
    {
        $this->actingAs($this->admin())->get('/dashboard')
            ->assertOk()->assertSee('Belum ada data penjualan barang.');
    }

    public function test_kategori_menghitung_barang_dan_kategori_terlaris(): void
    {
        $a = $this->barang('Mouse', 'Aksesoris', 100000, 10);
        $this->barang('Kabel', 'Aksesoris', 20000, 10);
        $b = $this->barang('SSD', 'Penyimpanan', 500000, 10);
        Kategori::create(['nama_kategori' => 'Aksesoris']);
        Kategori::create(['nama_kategori' => 'Penyimpanan']);
        Kategori::create(['nama_kategori' => 'Kosong']);
        $p = Pelanggan::factory()->create();
        $this->buatTransaksi($p, [[$a, 5], [$b, 1]]);

        $res = $this->actingAs($this->admin())->get('/kategori');
        $res->assertOk();
        $this->assertSame(3, $res->viewData('total_kategori'));
        $this->assertSame(2, $res->viewData('kategori_aktif'));
        $this->assertSame(3, $res->viewData('total_barang_terhubung'));
        $this->assertSame('Aksesoris', $res->viewData('kategori_terlaris')->nama);

        $this->actingAs($this->admin())->get('/kategori?search=Peny')
            ->assertSee('KAT-002')->assertDontSee('KAT-001');
    }

    public function test_kategori_crud_dan_proteksi_hapus(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/kategori', ['nama_kategori' => 'Baru'])
            ->assertRedirect('/kategori');
        $kat = Kategori::firstWhere('nama_kategori', 'Baru');
        $this->assertNotNull($kat);

        $this->actingAs($admin)->post('/kategori', ['nama_kategori' => 'Baru'])
            ->assertSessionHasErrors('nama_kategori');

        $this->barang('Item', 'Baru', 1000, 1);
        $this->actingAs($admin)->post("/kategori/update/{$kat->id}", ['nama_kategori' => 'Diganti'])
            ->assertRedirect('/kategori');
        $this->assertSame('Diganti', Barang::first()->kategori);

        $this->actingAs($admin)->delete("/kategori/delete/{$kat->id}")
            ->assertSessionHas('galat');
        $this->assertNotNull(Kategori::find($kat->id));

        Barang::query()->delete();
        $this->actingAs($admin)->delete("/kategori/delete/{$kat->id}")
            ->assertSessionHas('pesan');
        $this->assertNull(Kategori::find($kat->id));
    }

    public function test_pelanggan_tanpa_membership_dan_total_belanja(): void
    {
        $a = $this->barang('Mouse', 'Aksesoris', 100000, 10);
        $p = Pelanggan::create(['nama_pelanggan' => 'Budi', 'no_hp' => '0812-3456-7890', 'alamat' => 'Sleman']);
        $this->buatTransaksi($p, [[$a, 2]]);
        $this->buatTransaksi($p, [[$a, 1]]);
        $this->buatTransaksi($p, [[$a, 9]], ['status' => 'batal']);

        $res = $this->actingAs($this->admin())->get('/pelanggan');
        $res->assertOk()
            ->assertSee('PLG-001')->assertSee('Budi')->assertSee('0812-3456-7890')
            ->assertSee('Rp 300.000')
            ->assertDontSee('Member')->assertDontSee('Gold')->assertDontSee('Silver')
            ->assertDontSee('Reguler')->assertDontSee('STATUS');

        $this->actingAs($this->admin())->get('/pelanggan?search=plg-1')->assertSee('Budi');
        $this->actingAs($this->admin())->get('/pelanggan?search=zzz')->assertSee('tidak ditemukan');
    }

    public function test_pelanggan_crud_dan_proteksi_hapus(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/pelanggan', [
            'nama_pelanggan' => 'Siti', 'no_hp' => 'abc', 'alamat' => 'x',
        ])->assertSessionHasErrors('no_hp');

        $this->actingAs($admin)->post('/pelanggan', [
            'nama_pelanggan' => 'Siti', 'no_hp' => '0857-1122-3344', 'alamat' => 'Sleman',
        ])->assertRedirect('/pelanggan');
        $p = Pelanggan::first();

        $this->actingAs($admin)->post("/pelanggan/update/{$p->id}", [
            'nama_pelanggan' => 'Siti R', 'no_hp' => '0857-1122-3344', 'alamat' => 'Bantul',
        ])->assertRedirect('/pelanggan');
        $this->assertSame('Siti R', $p->fresh()->nama_pelanggan);

        $barang = $this->barang('Mouse', 'Aksesoris', 1000, 5);
        $this->buatTransaksi($p, [[$barang, 1]]);
        $this->actingAs($admin)->delete("/pelanggan/delete/{$p->id}")->assertSessionHas('galat');
        $this->assertNotNull($p->fresh());

        Transaksi::query()->delete();
        $this->actingAs($admin)->delete("/pelanggan/delete/{$p->id}")->assertSessionHas('pesan');
        $this->assertNull(Pelanggan::find($p->id));
    }

    public function test_transaksi_statistik_hari_ini_filter_dan_struk(): void
    {
        $a = $this->barang('Mouse', 'Aksesoris', 100000, 10);
        $p = Pelanggan::create(['nama_pelanggan' => 'Budi', 'no_hp' => '0812-3456-7890', 'alamat' => 'Sleman']);

        $t1 = $this->buatTransaksi($p, [[$a, 2]], ['metode_pembayaran' => 'qris']);
        $this->buatTransaksi($p, [[$a, 1]], ['metode_pembayaran' => 'tunai']);
        $this->buatTransaksi($p, [[$a, 1]], ['metode_pembayaran' => 'qris', 'tanggal' => now('Asia/Jakarta')->subDay()->toDateString()]);
        $this->buatTransaksi($p, [[$a, 1]], ['metode_pembayaran' => 'transfer', 'status' => 'batal']);

        $res = $this->actingAs($this->admin())->get('/transaksi');
        $res->assertOk()->assertSee('TRK-TEST-' . $t1->id)->assertSee('Lihat Struk');
        $this->assertEquals(300000, $res->viewData('penjualan_hari_ini'));
        $this->assertSame(2, $res->viewData('jumlah_hari_ini'));
        $this->assertEquals(200000, $res->viewData('per_metode')['qris']->total);
        $this->assertArrayNotHasKey('transfer', $res->viewData('per_metode')->all());

        $this->actingAs($this->admin())->get('/transaksi?metode=tunai')
            ->assertViewHas('data_transaksi', fn ($d) => $d->total() === 1);
        $this->actingAs($this->admin())->get('/transaksi?search=Budi')
            ->assertViewHas('data_transaksi', fn ($d) => $d->total() === 4);
        $this->actingAs($this->admin())->get('/transaksi?search=Kasir 01')
            ->assertViewHas('data_transaksi', fn ($d) => $d->total() === 4);

        $this->actingAs($this->admin())->get("/transaksi/{$t1->id}/struk")
            ->assertOk()->assertSee('Mouse')->assertSee('Rp 200.000');
        $this->actingAs($this->admin())->get('/transaksi/9999/struk')->assertNotFound();
    }

    public function test_hak_akses_admin_dan_user(): void
    {
        $user = $this->user();

        foreach (['/dashboard', '/kategori/create', '/pelanggan/create'] as $url) {
            $this->actingAs($user)->get($url)->assertForbidden();
        }
        $this->actingAs($user)->post('/kategori', ['nama_kategori' => 'X'])->assertForbidden();
        $this->actingAs($user)->post('/pelanggan', [])->assertForbidden();

        $kat = Kategori::create(['nama_kategori' => 'K']);
        $this->actingAs($user)->delete("/kategori/delete/{$kat->id}")->assertForbidden();

        // User tetap boleh melihat daftar, tanpa tombol aksi admin
        $this->actingAs($user)->get('/kategori')->assertOk()
            ->assertDontSee('+ Tambah Kategori')->assertDontSee('Hapus');
        $this->actingAs($user)->get('/pelanggan')->assertOk()->assertDontSee('+ Tambah Pelanggan');
        $this->actingAs($user)->get('/transaksi')->assertOk();

        // Tamu diarahkan ke login
        auth()->logout();
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/transaksi')->assertRedirect('/login');
    }

    public function test_seeder_menghasilkan_data_konsisten(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->barang("Barang $i", $i % 2 ? 'Aksesoris' : 'Elektronik', 100000 + $i, 10);
        }
        $this->seed(\Database\Seeders\KategoriSeeder::class);
        $this->seed(\Database\Seeders\PelangganSeeder::class);
        $this->seed(\Database\Seeders\TransaksiSeeder::class);
        $this->seed(\Database\Seeders\KategoriSeeder::class); // idempoten

        $this->assertSame(2, Kategori::count());
        $this->assertSame(12, Pelanggan::count());
        $this->assertSame(30, Transaksi::count());
        foreach (Transaksi::with('detail')->get() as $trx) {
            $this->assertEquals($trx->detail->sum->subtotal, $trx->total);
            $this->assertNotEmpty($trx->no_faktur);
        }
        $this->actingAs($this->admin())->get('/dashboard')->assertOk();
        $this->actingAs($this->admin())->get('/transaksi')->assertOk();
    }

    public function test_halaman_form_tambah_dan_edit_tampil(): void
    {
        $admin = $this->admin();
        $kat = Kategori::create(['nama_kategori' => 'Aksesoris']);
        $p = Pelanggan::factory()->create();

        $this->actingAs($admin)->get('/kategori/create')->assertOk()->assertSee('Tambah Kategori');
        $this->actingAs($admin)->get("/kategori/edit/{$kat->id}")->assertOk()->assertSee('Aksesoris');
        $this->actingAs($admin)->get('/pelanggan/create')->assertOk()->assertSee('Tambah Pelanggan');
        $this->actingAs($admin)->get("/pelanggan/edit/{$p->id}")->assertOk()->assertSee($p->nama_pelanggan);
    }
}
