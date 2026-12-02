<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambah kolom pada tabel transaksi. Kolom lama tidak diubah.
     */
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->string('no_faktur')->nullable()->unique();
            $table->time('waktu')->nullable();
            $table->string('kasir')->nullable();
            $table->string('metode_pembayaran', 20)->default('tunai');
            $table->string('status', 20)->default('selesai');
        });

        // Mengisi nomor faktur untuk transaksi lama (format TRK-YYYYMMDD-001).
        DB::table('transaksi')
            ->whereNull('no_faktur')
            ->orderBy('id')
            ->get()
            ->each(function ($trx) {
                DB::table('transaksi')
                    ->where('id', $trx->id)
                    ->update([
                        'no_faktur' => 'TRK-'
                            . date('Ymd', strtotime($trx->tanggal))
                            . '-' . str_pad($trx->id, 3, '0', STR_PAD_LEFT),
                    ]);
            });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropUnique(['no_faktur']);
            $table->dropColumn([
                'no_faktur',
                'waktu',
                'kasir',
                'metode_pembayaran',
                'status',
            ]);
        });
    }
};
