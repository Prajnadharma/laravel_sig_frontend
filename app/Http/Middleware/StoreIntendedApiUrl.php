<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreIntendedApiUrl
{
    public function handle(Request $request, Closure $next)
    {
        // Jika user belum login dan mengakses API
        if (!Auth::check() && $request->is('api/*')) {
            // Simpan URL API yang diminta
            session(['url.intended' => $request->fullUrl()]);
        }

        return $next($request);
    }
}
