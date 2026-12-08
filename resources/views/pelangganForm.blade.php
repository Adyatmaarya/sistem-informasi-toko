@extends('layout.template')

@section('title', $pelanggan->exists ? 'Edit Pelanggan' : 'Tambah Pelanggan')

@section('content')
<div class="form-barang">

    <div class="form-barang-header">
        <h2>{{ $pelanggan->exists ? 'Edit Pelanggan' : 'Tambah Pelanggan' }}</h2>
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
        action="{{ $pelanggan->exists ? route('pelanggan.update', $pelanggan->id) : route('pelanggan.store') }}">
        @csrf

        <div class="form-barang-body">

            <div class="form-group">
                <label for="nama_pelanggan">Nama Pelanggan</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan"
                    value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}"
                    placeholder="Masukkan nama pelanggan" required>

                @error('nama_pelanggan')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="no_hp">No. Telepon / WhatsApp</label>
                <input type="text" id="no_hp" name="no_hp"
                    value="{{ old('no_hp', $pelanggan->no_hp) }}"
                    placeholder="Contoh: 0812-3456-7890" required>

                @error('no_hp')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email"
                    value="{{ old('email', $pelanggan->email) }}"
                    placeholder="Contoh: sitoko@mail.com" required>

                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Domisili</label>
                <textarea id="alamat" name="alamat" rows="3"
                    placeholder="Masukkan alamat domisili" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>

                @error('alamat')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="form-barang-footer">
            <a href="{{ url('/pelanggan') }}" class="btn-batal">Batal</a>
            <button type="submit" class="btn-simpan">Simpan Pelanggan</button>
        </div>
    </form>
</div>
@endsection
