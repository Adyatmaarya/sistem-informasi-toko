<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = ['nama_kategori'];

    /**
     * Kolom barang.kategori menyimpan nama kategori (string),
     * sehingga relasi memakai nama_kategori sebagai local key.
     */
    public function barang(): HasMany
    {
        return $this->hasMany(Barang::class, 'kategori', 'nama_kategori');
    }

    // Contoh: KAT-001
    public function getKodeAttribute(): string
    {
        return 'KAT-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }
}
