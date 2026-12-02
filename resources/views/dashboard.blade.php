@extends('layout.template')

@section('title', 'Dashboard')

@section('content')
@php
    $tanggal_sekarang = now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y');
    $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
    $terjual_tertinggi = (int) ($barang_terlaris->first()->total_terjual ?? 0);
@endphp

<div class="page-heading">
    <div>
        <h1>Dashboard SITOKO</h1>
        <p>Ringkasan inventaris produk, kategori, pelanggan, dan transaksi toko.</p>
    </div>

    <span class="chip">{{ $tanggal_sekarang }}</span>
</div>

{{-- STATISTIK UTAMA --}}
<div class="kategori-statistics stats-4">

    <div class="kategori-stat-card">
        <span>TOTAL BARANG</span>
        <h2>{{ $total_barang }}</h2>
        <p>+{{ $barang_bulan_ini }} bulan ini</p>
    </div>

    <div class="kategori-stat-card">
        <span>TOTAL KATEGORI</span>
        <h2>{{ $total_kategori }}</h2>
        <p class="muted">Terdaftar di sistem</p>
    </div>

    <div class="kategori-stat-card">
        <span>TOTAL PELANGGAN</span>
        <h2>{{ $total_pelanggan }}</h2>
        <p>+{{ $pelanggan_minggu_ini }} minggu ini</p>
    </div>

    <div class="kategori-stat-card">
        <span>TOTAL TRANSAKSI</span>
        <h2>{{ $total_transaksi }}</h2>
        <p class="muted">{{ $rp($nilai_transaksi) }}</p>
    </div>

</div>

<div class="dashboard-grid">

    {{-- AKTIVITAS TOKO TERBARU --}}
    <div class="dash-card">
        <div class="dash-card-header">
            <div>
                <h3>Aktivitas Toko Terbaru</h3>
                <p>Pantauan data transaksi dan inventaris terkini.</p>
            </div>
            <a href="{{ url('/transaksi') }}" class="link-biru">Lihat Semua →</a>
        </div>

        @forelse ($aktivitas as $item)
            <div class="activity-item">
                <div class="activity-icon icon-{{ $item['tipe'] === 'INV' ? 'hijau' : ($item['tipe'] === 'USR' ? 'biru' : 'kuning') }}">
                    {{ $item['tipe'] }}
                </div>

                <div class="activity-text">
                    <strong>{{ $item['judul'] }}</strong>
                    <span>{{ $item['deskripsi'] }}</span>
                </div>

                @if ($item['badge'])
                    <span class="badge badge-kuning">{{ $item['badge'] }}</span>
                @else
                    <span class="activity-time">
                        {{ $item['waktu']->copy()->locale('id')->diffForHumans() }}
                    </span>
                @endif
            </div>
        @empty
            <p class="kosong">Belum ada aktivitas toko.</p>
        @endforelse
    </div>

    {{-- AKSI CEPAT --}}
    <div class="dash-card">
        <div class="dash-card-header">
            <div>
                <h3>Aksi Cepat SITOKO</h3>
                <p>Pintasan administrasi toko sehari-hari.</p>
            </div>
        </div>

        <a href="{{ route('barang.create') }}" class="quick-action">
            <span>+ Tambah Data Barang Baru</span>
            <small>Input stok</small>
        </a>

        <a href="{{ route('kategori.create') }}" class="quick-action">
            <span>+ Tambah Kategori Produk</span>
            <small>Atur grup</small>
        </a>

        <a href="{{ route('pelanggan.create') }}" class="quick-action">
            <span>+ Tambah Data Pelanggan</span>
            <small>Pelanggan baru</small>
        </a>
    </div>

</div>

{{-- BARANG PALING SERING DIBELI --}}
<div class="dash-card dash-card-penuh">
    <div class="dash-card-header">
        <div>
            <h3>Barang Paling Sering Dibeli</h3>
            <p>Diurutkan berdasarkan jumlah unit terjual pada transaksi selesai.</p>
        </div>
    </div>

    @forelse ($barang_terlaris as $barang)
        <div class="top-item">
            <span class="top-rank">{{ $loop->iteration }}</span>

            <div class="top-info">
                <strong>{{ $barang->nama_barang }}</strong>
                <div class="top-bar">
                    <div style="width: {{ $terjual_tertinggi > 0 ? round($barang->total_terjual / $terjual_tertinggi * 100) : 0 }}%"></div>
                </div>
            </div>

            <span class="top-unit">{{ number_format($barang->total_terjual, 0, ',', '.') }} unit</span>
        </div>
    @empty
        <p class="kosong">Belum ada data penjualan barang.</p>
    @endforelse
</div>
@endsection
