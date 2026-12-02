<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';

    protected $fillable = ['nama_pelanggan', 'no_hp', 'alamat'];

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'pelanggan_id');
    }

    // Contoh: PLG-001
    public function getKodeAttribute(): string
    {
        return 'PLG-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }
}
