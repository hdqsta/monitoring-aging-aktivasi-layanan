<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // 1. Content Security Policy (CSP)
        // Allowing 'unsafe-inline' and 'unsafe-eval' for Alpine.js and Chart.js, and external fonts/CDNs
        $csp = "default-src 'self'; "
             . "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net; "
             . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://fonts.bunny.net; "
             . "font-src 'self' data: https://fonts.gstatic.com https://fonts.bunny.net; "
             . "img-src 'self' data:; "
             . "frame-ancestors 'self'; "
             . "connect-src 'self' https://cdn.jsdelivr.net;";
        $response->headers->set('Content-Security-Policy', $csp);

        // 2. HTTP Strict Transport Security (HSTS)
        // Enforced if request is HTTPS
        if ($request->secure() || $request->header('X-Forwarded-Proto') === 'https') {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        // 3. Cross-Origin Opener Policy (COOP)
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        // 4. X-Frame-Options (Clickjacking defense)
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // 5. X-Content-Type-Options (MIME sniffing defense)
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // 6. Referrer Policy
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // 7. Permissions Policy
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        return $response;
    }
}
