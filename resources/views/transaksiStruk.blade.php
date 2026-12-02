@extends('layout.template')

@section('title', 'Struk ' . $transaksi->no_faktur)

@section('content')
@php
    $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
@endphp

<div class="struk">

    <div class="struk-header">
        <h2>SITOKO</h2>
        <p>Sistem Informasi Toko</p>
    </div>

    <div class="struk-info">
        <div><span>No. Faktur</span><strong class="mono">{{ $transaksi->no_faktur }}</strong></div>
        <div><span>Tanggal</span><strong>{{ $transaksi->waktu_lengkap->locale('id')->translatedFormat('d M Y, H:i') }}</strong></div>
        <div><span>Pelanggan</span><strong>{{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}</strong></div>
        <div><span>Kasir</span><strong>{{ $transaksi->kasir ?? '-' }}</strong></div>
        <div><span>Metode</span><strong>{{ $transaksi->label_metode }}</strong></div>
        <div><span>Status</span><strong>{{ ucfirst($transaksi->status) }}</strong></div>
    </div>

    <table class="struk-tabel">
        <thead>
            <tr>
                <th>Barang</th>
                <th class="tengah">Qty</th>
                <th class="kanan">Harga</th>
                <th class="kanan">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi->detail as $detail)
                <tr>
                    <td>{{ $detail->nama_barang }}</td>
                    <td class="tengah">{{ $detail->jumlah }}</td>
                    <td class="kanan">{{ $rp($detail->harga_satuan) }}</td>
                    <td class="kanan">{{ $rp($detail->subtotal) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="kategori-empty">Rincian barang belum tercatat untuk transaksi ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="struk-total">
        <span>TOTAL BELANJA</span>
        <strong>{{ $rp($transaksi->total) }}</strong>
    </div>

    <div class="struk-footer">
        <a href="{{ url('/transaksi') }}" class="btn-batal">Kembali</a>
    </div>

</div>
@endsection
