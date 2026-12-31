<?php

namespace App\Support;

/** Long texts from the admin: gives every main heading an address, and lists them for the side menu. */
class Article
{
    /** @return array{html: string, headings: array<string, string>} headings: id => text */
    public static function read(?string $html): array
    {
        $headings = [];

        $html = preg_replace_callback('#<h2\b([^>]*)>(.*?)</h2>#is', function (array $m) use (&$headings) {
            $text = trim(html_entity_decode(strip_tags($m[2]), ENT_QUOTES | ENT_HTML5));
            $id = preg_match('/\bid=["\']([^"\']+)/i', $m[1], $own) ? $own[1] : (str($text)->slug()->limit(60, '')->trim('-')->toString() ?: 'part');

            for ($base = $id, $n = 2; isset($headings[$id]); $n++) {
                $id = "{$base}-{$n}";
            }
            $headings[$id] = preg_replace('/^\d+[.)]\s+/', '', $text);

            return '<h2 id="'.e($id).'">'.$m[2].'</h2>';
        }, (string) $html);

        // Pictures further down wait until they are near.
        $html = preg_replace('/<img(?![^>]*\bloading=)/i', '<img loading="lazy"', $html);

        return ['html' => $html, 'headings' => $headings];
    }

    /** The first words of a text, without its HTML: for descriptions nobody has written. */
    public static function opening(?string $html, int $length = 155): string
    {
        $plain = html_entity_decode(strip_tags(str_replace('<', ' <', (string) $html)), ENT_QUOTES | ENT_HTML5);

        return str($plain)->squish()->limit($length, '…', preserveWords: true)->toString();
    }
}
