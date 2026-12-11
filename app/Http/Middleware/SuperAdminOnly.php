<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Hanya akun Super Admin (role 2) yang boleh lewat. */
class SuperAdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || (int) $request->user()->role !== 2) {
            return redirect()->route('backend.beranda')
                ->with('error', 'Halaman ini hanya untuk Super Admin');
        }

        return $next($request);
    }
}
