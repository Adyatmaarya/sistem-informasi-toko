@extends('layout.template')

@section('title', 'Data Transaksi')

@section('content')
@php
    $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
    $persen = fn ($kunci) => $jumlah_hari_ini > 0
        ? round(($per_metode[$kunci]->jumlah ?? 0) / $jumlah_hari_ini * 100)
        : 0;
@endphp

<div class="kategori-page">

    <div class="kategori-heading">
        <div>
            <h1>Riwayat Data Transaksi</h1>
            <p>Pencatatan kasir, invoice pesanan, dan arus penerimaan kas toko.</p>
        </div>
    </div>

    {{-- STATISTIK HARI INI --}}
    <div class="kategori-statistics stats-4">

        <div class="kategori-stat-card">
            <span>TOTAL PENJUALAN HARI INI</span>
            <h2>{{ $rp($penjualan_hari_ini) }}</h2>
            <p>{{ $jumlah_hari_ini }} Transaksi</p>
        </div>

        <div class="kategori-stat-card">
            <span>METODE QRIS</span>
            <h2>{{ $rp($per_metode['qris']->total ?? 0) }}</h2>
            <p class="biru">{{ $persen('qris') }}% Transaksi</p>
        </div>

        <div class="kategori-stat-card">
            <span>METODE TUNAI / CASH</span>
            <h2>{{ $rp($per_metode['tunai']->total ?? 0) }}</h2>
            <p class="muted">{{ $per_metode['tunai']->jumlah ?? 0 }} Transaksi</p>
        </div>

        <div class="kategori-stat-card">
            <span>TRANSFER BANK</span>
            <h2>{{ $rp($per_metode['transfer']->total ?? 0) }}</h2>
            <p class="muted">{{ $per_metode['transfer']->jumlah ?? 0 }} Transaksi</p>
        </div>

    </div>

    <div class="kategori-table-card">

        <div class="kategori-table-toolbar">
            <form method="GET" action="{{ url('/transaksi') }}">
                <input type="text" name="search" placeholder="Cari nomor invoice / kasir..."
                    value="{{ $kata_kunci }}">

                <select name="metode">
                    <option value="">Semua Metode</option>
                    @foreach (\App\Models\Transaksi::METODE as $kunci => $label)
                        <option value="{{ $kunci }}" {{ $metode === $kunci ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn-primary">Cari</button>
            </form>

            <span>Total {{ $total_transaksi }} Transaksi</span>
        </div>

        <div class="kategori-table-wrapper">
            <table class="kategori-table">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NO. FAKTUR</th>
                        <th>TANGGAL &amp; WAKTU</th>
                        <th>PELANGGAN</th>
                        <th>KASIR</th>
                        <th class="kanan">TOTAL BELANJA</th>
                        <th class="tengah">METODE</th>
                        <th class="tengah">STATUS</th>
                        <th class="tengah">AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data_transaksi as $item)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td class="mono">{{ $item->no_faktur }}</td>
                            <td class="muted">
                                {{ $item->waktu_lengkap->locale('id')->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td><strong>{{ $item->pelanggan->nama_pelanggan ?? '-' }}</strong></td>
                            <td class="muted">{{ $item->kasir ?? '-' }}</td>
                            <td class="kanan mono tebal">{{ $rp($item->total) }}</td>
                            <td class="tengah">
                                <span class="badge badge-metode-{{ $item->metode_pembayaran }}">
                                    {{ $item->label_metode }}
                                </span>
                            </td>
                            <td class="tengah">
                                <span class="badge {{ $item->status === 'selesai' ? 'badge-hijau' : 'badge-abu' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="tengah">
                                <a href="{{ route('transaksi.struk', $item->id) }}" class="btn-struk">Lihat Struk</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="kategori-empty">Data transaksi tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="kategori-table-footer">
            Menampilkan {{ $data_transaksi->count() }} dari {{ $data_transaksi->total() }} Transaksi Penjualan
        </div>

    </div>

    @if ($data_transaksi->hasPages())
        <div class="pagination">{{ $data_transaksi->links() }}</div>
    @endif

</div>
@endsection
