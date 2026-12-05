<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * [OWASP A05: Security Misconfiguration]
 * Menambahkan header keamanan HTTP pada semua response.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = [
            // Cegah clickjacking
            'X-Frame-Options'        => 'DENY',
            // Cegah MIME sniffing (file upload yang menyamar sebagai script)
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy'        => 'strict-origin-when-cross-origin',
            'Permissions-Policy'     => 'camera=(), microphone=(), geolocation=()',
            // Mitigasi XSS: hanya izinkan resource dari origin sendiri + CDN Bootstrap
            'Content-Security-Policy' =>
                "default-src 'self'; " .
                "img-src 'self' data:; " .
                "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; " .
                "script-src 'self' https://cdn.jsdelivr.net; " .
                "font-src 'self' https://cdn.jsdelivr.net; " .
                "frame-ancestors 'none'; base-uri 'self'; form-action 'self'",
            // Cegah halaman sensitif tersimpan di cache browser
            'Cache-Control'          => 'no-store, max-age=0',
        ];

        // HSTS hanya bermakna di HTTPS
        if ($request->isSecure()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
        }

        foreach ($headers as $key => $value) {
            $response->headers->set($key, $value);
        }

        // Sembunyikan fingerprint teknologi
        $response->headers->remove('X-Powered-By');

        return $response;
    }
}