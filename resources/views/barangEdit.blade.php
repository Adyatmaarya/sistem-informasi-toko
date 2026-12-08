@extends('layout.template')

@section('title', 'Edit Barang')

@section('content')
<div class="form-barang">

    {{-- Header Form --}}
    <div class="form-barang-header">
        <h2>Update Barang</h2>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('barang.update', $barang->id) }}"
        novalidate
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        <div class="form-barang-body">

            <div class="form-group">
                <label for="nama_barang">Nama Barang</label>
                <input
                    type="text"
                    id="nama_barang"
                    name="nama_barang"
                    value="{{ old('nama_barang', $barang->nama_barang) }}"
                    required
                >

                @error('nama_barang')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <input
                    type="text"
                    id="kategori"
                    name="kategori"
                    value="{{ old('kategori', $barang->kategori) }}"
                    required
                >

                @error('kategori')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            {{-- Harga dan Stok --}}
            <div class="form-row">

                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>
                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        value="{{ old('harga', $barang->harga) }}"
                        min="0"
                        required
                    >

                    @error('harga')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input
                        type="number"
                        id="stok"
                        name="stok"
                        value="{{ old('stok', $barang->stok) }}"
                        min="0"
                        required
                    >

                    @error('stok')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Tanggal Masuk --}}
            <div class="form-group">
                <label for="tanggal_masuk">Tanggal Masuk</label>
                <input
                    type="text"
                    id="tanggal_masuk"
                    name="tanggal_masuk"
                    class="date"
                    value="{{ old('tanggal_masuk', $barang->tanggal_masuk ? date('Y-m-d', strtotime($barang->tanggal_masuk)) : '') }}"
                    placeholder="Pilih tanggal"
                >

                @error('tanggal_masuk')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            {{-- Gambar Saat Ini --}}
            <div class="form-group">
                <label>Gambar Saat Ini</label>

                @if ($barang->gambar)
                    <div class="gambar-preview">
                        <img
                            src="{{ asset('storage/' . $barang->gambar) }}"
                            alt="Gambar {{ $barang->nama_barang }}"
                            width="150"
                        >
                    </div>
                @else
                    <p>Belum ada gambar.</p>
                @endif
            </div>

            {{-- Upload Gambar Baru --}}
            <div class="form-group">
                <label for="gambar">Ganti Gambar Barang</label>

                <input
                    type="file"
                    id="gambar"
                    name="gambar"
                    accept="image/jpeg,image/png,image/webp"
                >

                @error('gambar')
                    <p class="error-message">{{ $message }}</p>
                @enderror

                <small>
                    Kosongkan jika tidak ingin mengganti gambar.
                    Format JPEG, PNG, JPG, atau WEBP. Maksimal 2 MB.
                </small>
            </div>

        </div>

        {{-- Tombol Form --}}
        <div class="form-barang-footer">
            <a href="{{ url('/barang') }}" class="btn-batal">
                Batal
            </a>

            <button type="submit" class="btn-simpan">
                Update Barang
            </button>
        </div>

    </form>
</div>
@endsection
