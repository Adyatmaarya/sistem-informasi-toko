<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewLoginNotification extends Notification
{
    use Queueable;

    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Login Pengguna Baru',
            'message' => $this->user->name . ' berhasil login ke SITOKO.',
            'name' => $this->user->name,
            'email' => $this->user->email,
        ];
    }
}
