<?php

namespace App\Notifications;

use App\Models\Barang;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewBarangNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $barang;

    public function __construct(Barang $barang)
    {
        $this->barang = $barang;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Barang Baru di SITOKO')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Admin baru saja menambahkan barang ke SITOKO.')
            ->line('Nama barang: ' . $this->barang->nama_barang)
            ->line('Kategori: ' . $this->barang->kategori)
            ->line('Harga: Rp ' . number_format($this->barang->harga, 0, ',', '.'))
            ->line('Stok: ' . $this->barang->stok)
            ->line('Silakan buka aplikasi SITOKO untuk melihat informasi barang tersebut.');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'pesan' => 'Admin menambahkan barang baru.',
            'barang_id' => $this->barang->id,
            'nama_barang' => $this->barang->nama_barang,
            'kategori' => $this->barang->kategori,
            'harga' => $this->barang->harga,
        ];
    }
}