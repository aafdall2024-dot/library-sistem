<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Kalau belum login atau role_id bukan 1, tendang keluar
        if (!Auth::check() || Auth::user()->role_id != 1) {
            return redirect('/')->with('error', 'Akses ditolak! Halaman ini khusus Admin.');
        }

        return $next($request);
    }
}