<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HakimMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check() || ! auth()->user()->hasRole('hakim')) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Hakim.');
        }

        return $next($request);
    }
}
