@extends('layout.user')

@section('title', 'Beranda')

@section('content')
<section class="user-welcome">
    <div class="user-welcome-content">
        <span class="user-eyebrow">SELAMAT DATANG DI SITOKO</span>

        <h1>
            Halo, {{ Auth::user()->name }}!
            <br>
            Mau belanja apa hari ini?
        </h1>

        <p>
            Temukan berbagai kebutuhanmu dengan mudah. Jelajahi produk pilihan
            dan nikmati pengalaman berbelanja yang praktis bersama SITOKO.
        </p>

        <a href="{{ route('user.barang') }}" class="user-button">Jelajahi Produk</a>
    </div>
</section>

{{-- KATEGORI BARANG --}}
<section class="user-section">
    <div class="user-section-heading">
        <div>
            <span>KATEGORI</span>
            <h2>Jelajahi Kategori</h2>
            <p>Temukan produk berdasarkan kategorinya.</p>
        </div>
    </div>

    <div class="user-category-grid">
        @forelse ($kategori as $item)
            <a href="{{ route('user.barang', ['kategori' => $item->nama_kategori]) }}" class="user-category-card">
                <div class="user-category-icon">
                    <span>{{ strtoupper(substr($item->nama_kategori, 0, 1)) }}</span>
                </div>

                <h3>{{ $item->nama_kategori }}</h3>
                <p>{{ $item->barang_count }} produk tersedia</p>
            </a>
        @empty
            <div class="user-empty">Belum ada kategori tersedia.</div>
        @endforelse
    </div>
</section>

{{-- PRODUK TERBARU --}}
<section class="user-section">
    <div class="user-section-heading">
        <div>
            <span>PRODUK TERBARU</span>
            <h2>Temukan Produk Pilihan</h2>
            <p>Produk terbaru yang tersedia di SITOKO.</p>
        </div>

        <a href="{{ route('user.barang') }}" class="user-view-all">Lihat Semua →</a>
    </div>

    <div class="user-product-grid">
        @forelse ($produk_terbaru as $barang)
            @include('user._produk', ['barang' => $barang])
        @empty
            <div class="user-empty">Belum ada produk tersedia.</div>
        @endforelse
    </div>
</section>
@endsection