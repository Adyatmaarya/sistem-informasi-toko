@extends('layout.template')

@section('title', 'Data Barang')

@section('content')

@if (session('pesan'))
    <div class="alert-success">
        {{ session('pesan') }}
    </div>
@endif

<div class="container">

    {{-- JUDUL --}}
    <div class="section-title" id="produk">
        <h2>Daftar Barang</h2>
    </div>

    {{-- FILTER, SEARCHING, DAN TAMBAH BARANG --}}
    <div class="filter-box">

        <form method="GET" action="{{ url('/barang') }}">
            <select name="kategori">
                <option value="">Semua Kategori</option>

                @foreach ($kategori as $item)
                    <option
                        value="{{ $item->kategori }}"
                        {{ $nama_kategori == $item->kategori ? 'selected' : '' }}
                    >
                        {{ $item->kategori }}
                    </option>
                @endforeach
            </select>

            <button class="btn btn-primary" type="submit">
                Filter
            </button>
        </form>

        <form method="GET" action="{{ url('/barang') }}">
            <input
                type="text"
                name="search"
                placeholder="Cari nama barang..."
                value="{{ $kata_kunci ?? '' }}"
            >

            @if ($nama_kategori)
                <input
                    type="hidden"
                    name="kategori"
                    value="{{ $nama_kategori }}"
                >
            @endif

            <button class="btn btn-primary" type="submit">
                Cari
            </button>
        </form>
        @if(Auth::check() && Auth::user()->level == 'admin')
            <a
                href="{{ route('barang.create') }}"
                class="btn btn-primary"
            >
                Tambah Barang
            </a>
        @endif
    </div>

    {{-- DAFTAR PRODUK --}}
    <div class="product-grid">

        @if ($data_barang->count() > 0)

            @foreach ($data_barang as $barang)

                <div class="product-card">

                    <div class="product-image">
                        @if ($barang->gambar)
                            <img
                                src="{{ asset('storage/gambar-barang/' . $barang->gambar) }}"
                                alt="Gambar {{ $barang->nama_barang }}"
                            >
                        @else
                            <span class="no-image">Tidak ada gambar</span>
                        @endif
                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            {{ $barang->kategori }}
                        </div>

                        <div class="product-name">
                            {{ $barang->nama_barang }}
                        </div>

                        <div class="product-price">
                            Rp {{ number_format($barang->harga, 0, ',', '.') }}
                        </div>

                        <div class="product-date">
                            Tanggal Masuk:
                            {{ $barang->tanggal_masuk
                                ? date('d/m/Y', strtotime($barang->tanggal_masuk))
                                : '-' }}
                        </div>

                        <div class="product-stock">
                            Stok: {{ $barang->stok }}
                        </div>

                        <div class="product-actions">
                            @if(Auth::check() && Auth::user()->level == 'admin')
                                <a
                                    href="{{ route('barang.edit', $barang->id) }}"
                                    class="btn btn-secondary"
                                >
                                    Edit
                                </a>
                            @endif
                            @if(Auth::check() && Auth::user()->level == 'admin')
                                <form
                                    action="{{ route('barang.destroy', $barang->id) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="btn btn-primary"
                                        type="submit"
                                        onclick="return confirm('Apakah Yakin Ingin Menghapus?')"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>

                    </div>

                </div>

            @endforeach

        @else

            <p>Data barang tidak ditemukan.</p>

        @endif

    </div>

    {{-- PAGINATION --}}
    @if ($data_barang->hasPages())
        <div class="pagination">
            {{ $data_barang->links() }}
        </div>
    @endif
</div>

@endsection
