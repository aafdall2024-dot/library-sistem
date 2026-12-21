<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $roleId = (int) $user->role_id;

        if (in_array($roleId, array_map('intval', $roles), true)) {
            return $next($request);
        }

        // Role tidak berhak: arahkan ke dasbor miliknya sendiri
        return match ($roleId) {
            1       => redirect('/dashboard/admin'),
            2       => redirect()->route('dashboard.petugas'),
            default => redirect('/dashboard/anggota'),
        };
    }
}