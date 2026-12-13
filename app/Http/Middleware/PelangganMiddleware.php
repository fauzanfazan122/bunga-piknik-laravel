<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PelangganMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk sebagai pelanggan untuk melanjutkan.');
        }

        if (Auth::user()->role !== 'pelanggan') {
            abort(403, 'Halaman ini hanya dapat diakses pelanggan.');
        }

        return $next($request);
    }
}
