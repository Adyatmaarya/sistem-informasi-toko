<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class User
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || $request->user()->level !== 'user') {
            abort(403, 'Akses hanya untuk pengguna.');
        }

        return $next($request);
    }
}