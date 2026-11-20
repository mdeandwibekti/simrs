<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Pastikan pengguna sudah login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Admin dapat mengakses halaman GET seluruh role
        if (
            $user->role === 'admin' &&
            in_array($request->method(), ['GET', 'HEAD'])
        ) {
            return $next($request);
        }

        // Pengguna selain admin harus memiliki role yang sesuai
        if (!in_array($user->role, $roles)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
