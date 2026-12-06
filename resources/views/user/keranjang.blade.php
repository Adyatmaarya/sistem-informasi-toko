@extends('layout.user')

@section('title', 'Keranjang')

@section('content')
<section class="user-section">

    <div class="user-section-heading">
        <div>
            <span>KERANJANG</span>
            <h2>Keranjang Belanja</h2>
            <p>Periksa barang yang kamu pilih.</p>
        </div>
    </div>

    @foreach ($peringatan as $teks)
        <div class="alert-error">{{ $teks }}</div>
    @endforeach

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    @if ($item->isEmpty())
        <div class="user-empty">
            Keranjang masih kosong.
            <a href="{{ route('user.barang') }}" class="user-view-all">Mulai belanja →</a>
        </div>
    @else
        <div class="user-cart">

            <div class="user-cart-list">
                @foreach ($item as $baris)
                    @php $barang = $baris['barang']; @endphp

                    <div class="user-cart-item">
                        <div class="user-cart-image">
                            @if ($barang->gambar)
                                <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}">
                            @else
                                <span>Tidak ada foto</span>
                            @endif
                        </div>

                        <div class="user-cart-info">
                            <h3>{{ $barang->nama_barang }}</h3>
                            <p>Rp {{ number_format($barang->harga, 0, ',', '.') }} • Stok {{ $barang->stok }}</p>

                            <form action="{{ route('user.keranjang.ubah', $barang->id) }}" method="POST" class="user-cart-qty">
                                @csrf
                                <label for="jumlah-{{ $barang->id }}">Jumlah</label>
                                <input type="number" id="jumlah-{{ $barang->id }}" name="jumlah"
                                    value="{{ $baris['jumlah'] }}" min="1" max="{{ $barang->stok }}">
                                <button type="submit">Ubah</button>
                            </form>
                        </div>

                        <div class="user-cart-side">
                            <strong>Rp {{ number_format($baris['subtotal'], 0, ',', '.') }}</strong>

                            <form action="{{ route('user.keranjang.hapus', $barang->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="user-cart-remove">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="user-cart-summary">
                <h3>Ringkasan</h3>

                <div><span>Jenis barang</span><strong>{{ $item->count() }}</strong></div>
                <div><span>Total unit</span><strong>{{ $total_unit }}</strong></div>

                <div class="user-cart-total">
                    <span>Total harga</span>
                    <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
            </aside>

        </div>
    @endif

</section>
@endsection