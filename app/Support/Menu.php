<?php

namespace App\Support;

use App\Models\Product;

/** The main menu, shared by the header, the footer and the error pages. */
class Menu
{
    /** @return list<array{label: string, url: string, active: bool}> */
    public static function links(): array
    {
        return [
            self::link('Services', route('services'), 'services'),
            ...app(SiteConfig::class)->show_work ? [self::link('Work', route('work.index'), 'work.*')] : [],
            ...self::products(),
            self::link('About', route('about'), 'about'),
            self::link('Journal', route('blog.index'), 'blog.*'),
        ];
    }

    /**
     * With one product on sale the menu names it and goes straight there;
     * with several it says "Products" and opens the list.
     */
    private static function products(): array
    {
        $products = Product::published()->ordered()->take(2)->get(['name', 'slug']);

        return match ($products->count()) {
            0 => [],
            1 => [self::link($products[0]->name, route('products.show', $products[0]->slug), 'products.*')],
            default => [self::link('Products', route('products.index'), 'products.*')],
        };
    }

    private static function link(string $label, string $url, string $pattern): array
    {
        return ['label' => $label, 'url' => $url, 'active' => request()->routeIs($pattern)];
    }
}
