<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogAksesBuku
{
    public function handle(Request $request, Closure $next): Response
    {
        Log::info(
            'Akses halaman Buku: '
            . $request->method() . ' '
            . $request->fullUrl()
            . ' pada ' . now()->toDateTimeString()
        );

        return $next($request);
    }
}