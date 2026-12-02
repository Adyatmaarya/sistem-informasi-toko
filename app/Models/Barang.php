<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'nama_barang',
        'kategori',
        'harga',
        'stok',
        'tanggal_masuk',
        'gambar'
    ];

    protected $dates = ['tanggal_masuk'];

    // Relasi untuk riwayat penjualan (tidak mengubah halaman Data Barang)
    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'barang_id');
    }
}
