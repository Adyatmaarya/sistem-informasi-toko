<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user->level === 'admin') {
            return redirect()->route('dashboard');
        }

        if ($user->level === 'user') {
            return redirect()->route('user.beranda');
        }

        abort(403, 'Level akun tidak dikenali.');
    }
}