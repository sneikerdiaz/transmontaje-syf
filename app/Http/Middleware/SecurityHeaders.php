<?php

namespace App\Http\Middleware;

use App\Services\PublicSeo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cabeceras de seguridad para el sitio y el panel.
 *
 * La CSP permite los scripts/estilos inline que ya usa el proyecto
 * (Livewire, Alpine, bloques <style> y <script> de las páginas públicas).
 * Es una CSP pragmática, no una CSP estricta con nonces.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Never allow indexing of admin, authentication, internal endpoints or staging.
        // Keep the crawl resources available to bots, but prevent indexing of those resources.
        if (! $response->headers->has('X-Robots-Tag')
            && (! PublicSeo::indexable($request) || $response->getStatusCode() !== 200)) {
            $response->headers->set('X-Robots-Tag', $request->routeIs('admin.job-board.*')
                ? 'noindex, nofollow, noarchive'
                : 'noindex, nofollow');
        }
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');

        if (config('security.hsts_enabled', true) && ($request->isSecure() || app()->environment('production'))) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        if (config('security.csp_enabled', true)) {
            $header = config('security.csp_report_only', false)
                ? 'Content-Security-Policy-Report-Only'
                : 'Content-Security-Policy';

            $response->headers->set($header, $this->contentSecurityPolicy());
        }

        return $response;
    }

    private function contentSecurityPolicy(): string
    {
        $script = "'self' 'unsafe-inline' 'unsafe-eval'";
        $connect = "'self'";
        $style = "'self' 'unsafe-inline' https://fonts.googleapis.com";
        $font = "'self' https://fonts.gstatic.com data:";
        $img = "'self' data: blob: https:";

        // Vite HMR y Livewire en local.
        if (app()->environment('local')) {
            $script .= ' http://localhost:* http://127.0.0.1:*';
            $connect .= ' ws://localhost:* ws://127.0.0.1:* http://localhost:* http://127.0.0.1:*';
            $style .= ' http://localhost:* http://127.0.0.1:*';
        }

        $directives = [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'self'",
            "form-action 'self'",
            "manifest-src 'self'",
            "worker-src 'self' blob:",
            "script-src {$script}",
            "style-src {$style}",
            "font-src {$font}",
            "img-src {$img}",
            "connect-src {$connect}",
            "media-src 'self' https:",
        ];

        if (app()->environment('production')) {
            $directives[] = 'upgrade-insecure-requests';
        }

        return implode('; ', $directives);
    }
}
