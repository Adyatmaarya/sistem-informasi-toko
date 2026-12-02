@extends('layout.template')

@section('title', 'Tambah Barang')

@section('content')
<div class="form-barang">

    {{-- Header Form --}}
    <div class="form-barang-header">
        <h2>Tambah Barang</h2>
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
        action="{{ route('barang.store') }}"
        enctype="multipart/form-data"
        novalidate
    >
        @csrf

        {{-- Isi Form --}}
        <div class="form-barang-body">

            <div class="form-group">
                <label for="nama_barang">Nama Barang</label>
                <input
                    type="text"
                    id="nama_barang"
                    name="nama_barang"
                    value="{{ old('nama_barang') }}"
                    placeholder="Contoh: Wireless Mouse Silent Click"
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
                    value="{{ old('kategori') }}"
                    placeholder="Masukkan kategori barang"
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
                        value="{{ old('harga') }}"
                        placeholder="150000"
                        min="0"
                        required
                    >

                    @error('harga')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="stok">Stok Awal</label>
                    <input
                        type="number"
                        id="stok"
                        name="stok"
                        value="{{ old('stok') }}"
                        placeholder="10"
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
                    value="{{ old('tanggal_masuk') }}"
                    placeholder="Pilih tanggal"
                >

                @error('tanggal_masuk')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            {{-- Upload Gambar --}}
            <div class="form-group">
                <label for="gambar">Gambar Barang</label>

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
                Simpan Barang
            </button>
        </div>

    </form>
</div>
@endsection
