{{-- Kartu produk, dipakai di Beranda dan halaman Barang --}}
<article class="user-product-card">

    <div class="user-product-image">
        @if ($barang->gambar)
            <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}">
        @else
            <div class="user-no-image">Foto belum tersedia</div>
        @endif
    </div>

    <div class="user-product-info">
        <span class="user-product-category">{{ $barang->kategori }}</span>

        <h3>{{ $barang->nama_barang }}</h3>

        <strong>Rp {{ number_format($barang->harga, 0, ',', '.') }}</strong>

        @if ($barang->stok > 0)
            <p>Stok tersedia: {{ $barang->stok }}</p>

            <form action="{{ route('user.keranjang.tambah', $barang->id) }}" method="POST">
                @csrf
                <button type="submit" class="user-add-button">+ Keranjang</button>
            </form>
        @else
            <p class="user-stock-empty">Stok habis</p>

            <button type="button" class="user-add-button" disabled>Stok habis</button>
        @endif
    </div>

</article>