@extends('layout.template')

@section('title', 'Data Pelanggan')

@section('content')
@php
    $admin = Auth::check() && Auth::user()->level === 'admin';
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
            <h1>Kelola Data Pelanggan</h1>
            <p>Daftar pelanggan terdaftar dan kontak toko.</p>
        </div>

        @if ($admin)
            <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">+ Tambah Pelanggan</a>
        @endif
    </div>

    <div class="kategori-table-card">

        <div class="kategori-table-toolbar">
            <form method="GET" action="{{ url('/pelanggan') }}">
                <input type="text" name="search" placeholder="Cari nama, ID, atau No. Telepon..."
                    value="{{ $kata_kunci }}">

                <button type="submit" class="btn-primary">Cari</button>
            </form>

            <span>Total {{ $total_pelanggan }} Pelanggan</span>
        </div>

        <div class="kategori-table-wrapper">
            <table class="kategori-table">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>ID PELANGGAN</th>
                        <th>NAMA PELANGGAN</th>
                        <th>NO. TELEPON / WA</th>
                        <th>EMAIL</th>
                        <th>ALAMAT DOMISILI</th>
                        <th class="kanan">TOTAL BELANJA</th>
                        @if ($admin)
                            <th class="tengah">AKSI</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data_pelanggan as $item)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td class="mono">{{ $item->kode }}</td>
                            <td><strong>{{ $item->nama_pelanggan }}</strong></td>
                            <td class="mono">{{ $item->no_hp }}</td>
                            <td>{{ $item->email ?? '-' }}</td>
                            <td class="muted">{{ $item->alamat }}</td>
                            <td class="kanan mono tebal">
                                Rp {{ number_format($item->total_belanja ?? 0, 0, ',', '.') }}
                            </td>
                            @if ($admin)
                                <td class="tengah">
                                    <a href="{{ route('pelanggan.edit', $item->id) }}" class="aksi-edit">Edit</a>
                                    <span class="aksi-pemisah">|</span>
                                    <form action="{{ route('pelanggan.destroy', $item->id) }}" method="POST"
                                        class="form-inline"
                                        onsubmit="return confirm('Hapus pelanggan {{ e($item->nama_pelanggan) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="aksi-hapus">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $admin ? 8 : 7 }}" class="kategori-empty">
                                Data pelanggan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="kategori-table-footer">
            Menampilkan {{ $data_pelanggan->count() }} dari {{ $data_pelanggan->total() }} Pelanggan
        </div>

    </div>

    @if ($data_pelanggan->hasPages())
        <div class="pagination">{{ $data_pelanggan->links() }}</div>
    @endif

</div>
@endsection
