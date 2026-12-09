<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Di produksi header keamanan dipasang Nginx (nginx/portal.conf). Middleware ini untuk
 * lingkungan dev/staging tanpa Nginx kit: aktifkan dengan SECURITY_HEADERS_IN_APP=true.
 * Jangan aktifkan bersamaan dengan Nginx; header ganda bisa saling bertentangan.
 * 'no-store' pada halaman terautentikasi selalu dipasang (mencegah data muncul lewat tombol Back
 * di komputer bersama).
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $headers = $response->headers;

        if (config('security.headers_in_app')) {
            $headers->set('X-Content-Type-Options', 'nosniff');
            $headers->set('X-Frame-Options', 'DENY');
            $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
            $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
            $headers->set('Content-Security-Policy', "default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
        }

        if ($request->user()) {
            $headers->set('Cache-Control', 'no-store, private');
        }

        return $response;
    }
}
