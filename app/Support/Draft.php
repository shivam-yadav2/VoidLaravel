<?php

namespace App\Support;

/**
 * Unpublished posts, projects, products and pages open for people signed in to
 * the admin, with a bar on top that says so. Everyone else gets a 404.
 */
class Draft
{
    public static function visible(bool $published): bool
    {
        $preview = ! $published && auth()->check();
        request()->attributes->set('draft', $preview);

        return $published || $preview;
    }

    /** True while the page being rendered is one that visitors can't open. */
    public static function previewing(): bool
    {
        return request()->attributes->getBoolean('draft');
    }
}
