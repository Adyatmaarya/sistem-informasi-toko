<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Menampilkan halaman data barang.
     */
    public function index()
    {
        return view('barang');
    }

    /**
     * Menampilkan form untuk membuat data barang.
     */
    public function create()
    {
        //
    }

    /**
     * Menyimpan data barang.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Menampilkan data barang tertentu.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Menampilkan form untuk mengedit data barang.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Memperbarui data barang.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Menghapus data barang.
     */
    public function destroy(string $id)
    {
        //
    }
}