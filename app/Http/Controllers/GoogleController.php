<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // Mengarahkan pengguna ke halaman login Google
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['hd' => 'mail.ugm.ac.id','prompt' => 'select_account',])
            ->redirect();
    }

    // Menerima callback dari Google
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal atau dibatalkan.');
        }

        // Memeriksa domain email pengguna
        $email = $googleUser->getEmail();

        if (!$email || !str_ends_with(strtolower($email), '@mail.ugm.ac.id')) {
            return redirect()->route('login')
                ->with('error', 'Login hanya diperbolehkan menggunakan email kampus UGM.');
        }

        // Mencari akun berdasarkan Google ID atau email
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if (!$user) {

            // Membuat akun baru jika belum terdaftar
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
            ]);

        } else {

            // Memperbarui data Google pada akun lama
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ]);
        }

        // Melakukan autentikasi pengguna
        Auth::login($user, remember: true);

        // Memperbarui session
        $request->session()->regenerate();

        // Mengarahkan pengguna berdasarkan level akun
        if ($user->level === 'admin') {
            return redirect()->route('dashboard')
                ->with('success', 'Selamat datang, ' . $user->name . '!');
        }

        if($user->level === 'user') {
            return redirect()->route('user.beranda')
                ->with('success', 'Selamat datang, '.$user->name . '!');
        }
        Auth::logout();

        return redirect()->route('login')
            ->with('error', 'Level akun tidak dikenali.');
    }
}
