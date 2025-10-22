<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Jika user login di web (via session), izinkan
        if (Auth::check()) {
            return $next($request);
        }

        // Jika pakai token (untuk API murni)
        if ($request->user('sanctum')) {
            return $next($request);
        }

        // Kalau tidak login sama sekali
        return response()->json(['message' => 'Unauthorized'], 401);
    }
}
