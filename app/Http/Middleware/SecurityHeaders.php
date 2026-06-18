<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Content Security Policy (CSP)
//       $response->headers->set(
//     'Content-Security-Policy',
//     "default-src 'self'; " .
//     "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; " .
//     "style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com; " .
//     "img-src 'self' data: https:; " .
//     "font-src 'self' https://cdnjs.cloudflare.com; " .
//     "connect-src 'self'; " .
//     "object-src 'none'; " .
//     "base-uri 'self'; " .
//     "frame-ancestors 'none';"
// );

        // Anti Clickjacking
        $response->headers->set('X-Frame-Options', 'DENY');

        // Prevent MIME sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // HTTPS enforcement (HSTS)
        $response->headers->set(
            'Strict-Transport-Security',
            'max-age=31536000; includeSubDomains'
        );

        return $response;
    }
}