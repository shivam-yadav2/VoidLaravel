<?php

namespace App\Http\Middleware;

use App\Support\Visits;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Counts public pages opened by people: not by staff, bots or a browser loading ahead. */
class CountVisit
{
    private const BOTS = '/bot|crawl|spider|slurp|preview|headless|lighthouse|facebookexternalhit|whatsapp\/|curl|wget|python|monitor|scan/i';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $agent = (string) $request->userAgent();

        if ($request->isMethod('GET')
            && $response->getStatusCode() === 200
            && ! $request->headers->has('Sec-Purpose')
            && $agent !== '' && ! preg_match(self::BOTS, $agent)
            && ! $request->user()) {
            Visits::record($request);
        }

        return $response;
    }
}
