<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PemilikKosMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        $user = $request->user();

        if ($user->role !== 'Pemilik Kos' || $user->status_akun !== 'Aktif') {
            abort(403, 'Anda tidak memiliki akses ke halaman Pemilik Kos.');
        }

        return $next($request);
    }
}
