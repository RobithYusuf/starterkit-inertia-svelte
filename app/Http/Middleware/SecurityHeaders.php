<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $usesCsp = config('starterkit.csp.enabled') && ! config('app.debug') && ! Vite::isRunningHot();

        if ($usesCsp) {
            Vite::useCspNonce();
        }

        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), geolocation=(), microphone=()');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if ($usesCsp) {
            $response->headers->set('Content-Security-Policy', $this->policy());
        }

        return $response;
    }

    private function policy(): string
    {
        $extra = trim((string) config('starterkit.csp.sources'));

        $directives = [
            'default-src' => "'self' {$extra}",
            'script-src' => "'self' 'nonce-".Vite::cspNonce()."' {$extra}",
            // Components set theme colors through style attributes.
            'style-src' => "'self' 'unsafe-inline' {$extra}",
            'img-src' => "'self' data: blob: {$extra}",
            'font-src' => "'self' data: {$extra}",
            'connect-src' => "'self' {$extra}",
            'object-src' => "'none'",
            'base-uri' => "'self'",
            'form-action' => "'self'",
            'frame-ancestors' => "'self'",
        ];

        return collect($directives)
            ->map(fn (string $sources, string $directive): string => $directive.' '.trim($sources))
            ->implode('; ');
    }
}
