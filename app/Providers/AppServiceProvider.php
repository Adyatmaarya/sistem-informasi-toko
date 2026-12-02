<?php

namespace App\Providers;

use App\Models\User;
use App\Notifications\NewLoginNotification;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use App\Mail\LoginNotificationMail;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(Login::class, function (Login $event) {
            // mengirim email ke pengguna
            Mail::to($event->user->email)->queue(
                new LoginNotificationMail($event->user)
            );

            // mencari seluruh akun admin
            $admins = User::where('level', 'admin')->get();

            // mengirim notifikasi database kepada seluruh admin
            foreach ($admins as $admin) {
                $admin->notify(
                    new NewLoginNotification($event->user)
                );
            }
        });
    }
}