<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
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
