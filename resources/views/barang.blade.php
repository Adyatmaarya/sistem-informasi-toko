@extends('layout.template')

@section('title', 'Data Barang')

@section('content')

    <h1>Data Barang</h1>

    <p>
        Halaman ini digunakan untuk menampilkan data barang pada Sistem Informasi Toko.
    </p>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Contoh Barang</td>
                <td>Rp10.000</td>
                <td>10</td>
            </tr>
        </tbody>
    </table>

@endsection