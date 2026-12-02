@extends('layout.template')

@section('title', $kategori->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="form-barang">

    <div class="form-barang-header">
        <h2>{{ $kategori->exists ? 'Edit Kategori' : 'Tambah Kategori' }}</h2>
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

    <form method="POST" novalidate
        action="{{ $kategori->exists ? route('kategori.update', $kategori->id) : route('kategori.store') }}">
        @csrf

        <div class="form-barang-body">
            <div class="form-group">
                <label for="nama_kategori">Nama Kategori</label>
                <input type="text" id="nama_kategori" name="nama_kategori"
                    value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                    placeholder="Contoh: Elektronik" required>

                @error('nama_kategori')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="form-barang-footer">
            <a href="{{ url('/kategori') }}" class="btn-batal">Batal</a>
            <button type="submit" class="btn-simpan">Simpan Kategori</button>
        </div>
    </form>
</div>
@endsection
