<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    public const METODE = ['qris' => 'QRIS', 'tunai' => 'Tunai', 'transfer' => 'Transfer'];

    protected $fillable = [
        'pelanggan_id',
        'tanggal',
        'waktu',
        'total',
        'no_faktur',
        'kasir',
        'metode_pembayaran',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'total' => 'decimal:2',
        ];
    }

    public function pelanggans(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }

    // Transaksi yang dihitung sebagai penjualan
    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    // Tanggal + jam transaksi dalam WIB (jam memakai created_at jika kolom waktu kosong)
    public function getWaktuLengkapAttribute(): Carbon
    {
        $jam = $this->waktu
            ?: $this->created_at?->copy()->timezone('Asia/Jakarta')->format('H:i:s')
            ?: '00:00:00';

        return Carbon::parse($this->tanggal->toDateString() . ' ' . $jam, 'Asia/Jakarta');
    }

    public function getLabelMetodeAttribute(): string
    {
        return self::METODE[$this->metode_pembayaran] ?? ucfirst($this->metode_pembayaran);
    }
}
