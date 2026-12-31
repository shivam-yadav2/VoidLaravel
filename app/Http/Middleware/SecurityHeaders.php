<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies to every response, public and admin alike. The site uses inline style
 * attributes and a few inline scripts (cookie question, admin menu), so the
 * Content-Security-Policy allows 'unsafe-inline'. It still blocks what matters
 * after an XSS bug: loading scripts from an address we don't know.
 *
 * Google Analytics, Meta Pixel and reCAPTCHA are always allowed, so their
 * fields in the admin work at once.
 */
class SecurityHeaders
{
    private const ANALYTICS = [
        'https://www.googletagmanager.com',
        'https://*.googletagmanager.com',
        'https://www.google-analytics.com',
        'https://*.google-analytics.com',
        'https://*.analytics.google.com',
    ];

    private const META_PIXEL = ['https://connect.facebook.net', 'https://www.facebook.com'];

    private const RECAPTCHA = ['https://www.google.com', 'https://www.gstatic.com'];

    // Product demo videos (Admin > Products > video link).
    private const VIDEO_EMBEDS = ['https://www.youtube-nocookie.com', 'https://player.vimeo.com'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');

        // Tag Manager and pasted code load scripts, pictures and frames from
        // addresses nobody can list in advance, so on those public pages any
        // https address is allowed (App\Support\Seo decides per page).
        $open = $request->attributes->getBoolean('open_csp') ? ['https:'] : [];
        $sources = fn (array ...$groups) => implode(' ', array_unique(array_merge($open, ...$groups)));

        $response->headers->set('Content-Security-Policy', implode('; ', array_map('trim', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' ".($open ? "'unsafe-eval' " : '').$sources(self::ANALYTICS, self::META_PIXEL, self::RECAPTCHA),
            "style-src 'self' 'unsafe-inline' ".$sources(['https://www.gstatic.com']),
            "img-src 'self' data: blob: ".$sources(self::ANALYTICS, self::META_PIXEL),
            "font-src 'self' data: ".$sources(),
            "connect-src 'self' ".($open ? 'wss: ' : '').$sources(self::ANALYTICS, self::META_PIXEL, self::RECAPTCHA),
            "frame-src 'self' ".$sources(self::RECAPTCHA, ['https://www.googletagmanager.com', 'https://www.facebook.com'], self::VIDEO_EMBEDS),
            "media-src 'self' ".$sources(),
            "worker-src 'self' blob:",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ])));

        // Only sent once the site is actually served over HTTPS — sending it
        // over plain HTTP first would make browsers cache a redirect-to-HTTPS
        // rule for a site that might not have a working certificate yet.
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
