<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Daily counts for Admin → Report: pages opened, and where visits began.
 * Only totals are stored. What one visitor did stays in their own session.
 */
class Visits
{
    public const PAGE = 'page';

    public const SOURCE = 'source';

    private const DIRECT = 'Direct or typed in';

    /** part of the referring host or utm_source => name in the report */
    private const SOURCES = [
        'google' => 'Google', 'bing' => 'Bing', 'duckduckgo' => 'DuckDuckGo',
        'instagram' => 'Instagram', 'facebook' => 'Facebook', 'fb.' => 'Facebook',
        'linkedin' => 'LinkedIn', 'lnkd.in' => 'LinkedIn', 'youtu' => 'YouTube',
        'whatsapp' => 'WhatsApp', 'wa.me' => 'WhatsApp', 't.co' => 'X', 'twitter' => 'X',
        'chatgpt' => 'ChatGPT', 'claude.ai' => 'Claude', 'perplexity' => 'Perplexity',
    ];

    /** Counts each page once per visit, so a refresh doesn't add up. */
    public static function record(Request $request): void
    {
        $session = $request->session();
        $path = Str::limit('/'.ltrim($request->path(), '/'), 190, '');
        $counts = [];

        if (! $session->has('visit')) {
            $session->put('visit', ['from' => $from = self::source($request), 'last' => null, 'pages' => []]);
            $counts[] = [self::SOURCE, $from];
        }
        if (! in_array($path, $session->get('visit.pages'), true)) {
            $session->push('visit.pages', $path);
            $counts[] = [self::PAGE, $path];
        }
        if (! $request->routeIs('contact')) {
            $session->put('visit.last', $path);
        }

        if ($counts) {
            defer(fn () => self::add($counts));
        }
    }

    /** @param  list<array{0: string, 1: string}>  $counts  kind and name of each */
    private static function add(array $counts): void
    {
        $day = now()->displayTz()->toDateString();

        DB::table('page_views')->upsert(
            array_map(fn (array $count) => ['day' => $day, 'kind' => $count[0], 'name' => $count[1], 'views' => 1], $counts),
            ['day', 'kind', 'name'],
            ['views' => DB::raw('page_views.views + 1')]
        );
    }

    private static function source(Request $request): string
    {
        $tag = $request->query('utm_source');
        $host = (string) parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);
        $from = mb_strtolower(is_string($tag) && $tag !== '' ? $tag : ($host === $request->getHost() ? '' : $host));

        foreach (self::SOURCES as $part => $name) {
            if (str_contains($from, $part)) {
                return $name;
            }
        }

        return Str::limit(preg_replace('/^www\./', '', $from), 60, '') ?: self::DIRECT;
    }
}
