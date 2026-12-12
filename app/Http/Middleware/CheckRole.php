<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Belum login -> arahkan ke halaman login
        if (!auth()->check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Role user yang sedang login
        $userRole = strtolower(auth()->user()->role);

        // 3. Role yang diizinkan (dari route)
        $allowedRoles = array_map('strtolower', $roles);

        // 4. Role tidak cocok -> tolak dengan error 403
        if (!in_array($userRole, $allowedRoles)) {
            abort(403, 'Anda tidak punya akses ke halaman ini.');
        }

        return $next($request);
    }
}