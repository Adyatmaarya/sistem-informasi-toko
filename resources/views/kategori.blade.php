@extends('layout.template')

@section('title', 'Data Kategori')

@section('content')
@php
    $admin = Auth::check() && Auth::user()->level === 'admin';
    $no = $data_kategori->firstItem() ?? 1;
@endphp

<div class="kategori-page">

    @if (session('pesan'))
        <div class="alert-success">{{ session('pesan') }}</div>
    @endif

    @if (session('galat'))
        <div class="alert-error">{{ session('galat') }}</div>
    @endif

    <div class="kategori-heading">
        <div>
            <h1>Kelola Data Kategori</h1>
            <p>Klasifikasi dan segmentasi pengelompokan produk toko SITOKO.</p>
        </div>

        @if ($admin)
            <a href="{{ route('kategori.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
        @endif
    </div>

    <div class="kategori-statistics">

        <div class="kategori-stat-card">
            <span>KATEGORI AKTIF</span>
            <h2>{{ $kategori_aktif }} Kategori</h2>
            <p>Dari {{ $total_kategori }} kategori terdaftar</p>
        </div>

        <div class="kategori-stat-card">
            <span>TOTAL ITEM TERHUBUNG</span>
            <h2>{{ $total_barang_terhubung }} Produk</h2>
            <p class="biru">Rata-rata {{ $rata_rata }} item/kategori</p>
        </div>

        <div class="kategori-stat-card">
            <span>KATEGORI TERLARIS</span>
            <h2>{{ $kategori_terlaris->nama ?? '-' }}</h2>
            <p class="oranye">
                @if ($kategori_terlaris)
                    {{ number_format($kategori_terlaris->total_terjual, 0, ',', '.') }} unit terjual
                @else
                    Belum ada data penjualan
                @endif
            </p>
        </div>

    </div>

    <div class="kategori-table-card">

        <div class="kategori-table-toolbar">
            <form method="GET" action="{{ url('/kategori') }}">
                <input type="text" name="search" placeholder="Cari nama kategori..."
                    value="{{ $kata_kunci }}">

                <button type="submit" class="btn-primary">Cari</button>
            </form>

            <span>Total {{ $total_kategori }} Kategori</span>
        </div>

        <div class="kategori-table-wrapper">
            <table class="kategori-table">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>KODE KATEGORI</th>
                        <th>NAMA KATEGORI</th>
                        <th class="tengah">JUMLAH BARANG</th>
                        <th>TANGGAL DIBUAT</th>
                        <th class="tengah">STATUS</th>
                        @if ($admin)
                            <th class="tengah">AKSI</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data_kategori as $item)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td class="mono">{{ $item->kode }}</td>
                            <td><strong>{{ $item->nama_kategori }}</strong></td>
                            <td class="tengah biru tebal">{{ $item->barang_count }} Item</td>
                            <td class="muted">
                                {{ $item->created_at ? $item->created_at->locale('id')->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="tengah">
                                @if ($item->barang_count > 0)
                                    <span class="badge badge-hijau">Aktif</span>
                                @else
                                    <span class="badge badge-abu">Kosong</span>
                                @endif
                            </td>
                            @if ($admin)
                                <td class="tengah">
                                    <a href="{{ route('kategori.edit', $item->id) }}" class="aksi-edit">Edit</a>
                                    <span class="aksi-pemisah">|</span>
                                    <form action="{{ route('kategori.destroy', $item->id) }}" method="POST"
                                        class="form-inline"
                                        onsubmit="return confirm('Hapus kategori {{ e($item->nama_kategori) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="aksi-hapus">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $admin ? 7 : 6 }}" class="kategori-empty">
                                Belum ada data kategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="kategori-table-footer">
            Menampilkan {{ $data_kategori->count() }} dari {{ $data_kategori->total() }} Kategori Toko
        </div>

    </div>

    @if ($data_kategori->hasPages())
        <div class="pagination">{{ $data_kategori->links() }}</div>
    @endif

</div>
@endsection
