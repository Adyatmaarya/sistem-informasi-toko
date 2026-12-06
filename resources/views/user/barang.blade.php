@extends('layout.user')

@section('title', 'Barang')

@section('content')
<section class="user-section">

    <div class="user-section-heading">
        <div>
            <span>KATALOG</span>
            <h2>Semua Barang</h2>
            <p>Pilih barang yang kamu butuhkan.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('user.barang') }}" class="user-toolbar">
        <input type="text" name="search" value="{{ $kata_kunci }}" placeholder="Cari nama barang...">

        @if ($kategori_dipilih)
            <input type="hidden" name="kategori" value="{{ $kategori_dipilih }}">
        @endif

        <button type="submit">Cari</button>
    </form>

    <div class="user-chips">
        <a href="{{ route('user.barang', array_filter(['search' => $kata_kunci])) }}"
            class="{{ !$kategori_dipilih ? 'active' : '' }}">Semua</a>

        @foreach ($kategori as $item)
            <a href="{{ route('user.barang', array_filter(['kategori' => $item->nama_kategori, 'search' => $kata_kunci])) }}"
                class="{{ $kategori_dipilih === $item->nama_kategori ? 'active' : '' }}">
                {{ $item->nama_kategori }} ({{ $item->barang_count }})
            </a>
        @endforeach
    </div>

    <div class="user-product-grid">
        @forelse ($barang as $item)
            @include('user._produk', ['barang' => $item])
        @empty
            <div class="user-empty">Barang tidak ditemukan.</div>
        @endforelse
    </div>

    @if ($barang->hasPages())
        <div class="pagination">{{ $barang->links() }}</div>
    @endif

</section>
@endsection