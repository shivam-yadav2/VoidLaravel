<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Portfolio files come from two places: "/site/…" ships with the code in
 * public/, anything else was uploaded to the public disk.
 */
class MediaPath
{
    private const VIDEO_SUFFIX = ['full' => '', 'medium' => '_m', 'small' => '_s'];

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return self::isShipped($path) ? asset(ltrim($path, '/')) : Storage::url($path);
    }

    /** Shipped videos have lighter "_m" and "_s" versions next to them; uploads have one size. */
    public static function video(?string $path, string $size): ?string
    {
        if ($path && self::isShipped($path)) {
            $path = preg_replace('/\.mp4$/', self::VIDEO_SUFFIX[$size].'.mp4', $path);
        }

        return self::url($path);
    }

    /** Deletes an uploaded file. Files that ship with the site are left alone. */
    public static function delete(?string $path): void
    {
        if ($path && ! self::isShipped($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private static function isShipped(string $path): bool
    {
        return str_starts_with($path, '/site/');
    }
}
