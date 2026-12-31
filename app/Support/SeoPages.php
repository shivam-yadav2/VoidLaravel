<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\SeoMeta;
use App\Models\Work;
use Illuminate\Support\Collection;

/** Every page of the site that has an address of its own: for the sitemap and for /admin/seo. */
class SeoPages
{
    /** @return Collection<string, SeoPage> by key, visitors' pages first within each group */
    public static function all(): Collection
    {
        $products = Product::with('images')->ordered()->get();
        $on = [
            'products.index' => $products->where('is_published', true)->count() > 1,
            'work.index' => (bool) app(SiteConfig::class)->show_work,
        ];

        $pages = collect(config('seo.pages'))
            ->filter(fn ($page, $key) => $on[$key] ?? true)
            ->map(fn ($page, $key) => new SeoPage($key, 'Main pages', $page['label'], route($page['route']), true, null, $page['title'], $page['description'], [asset($page['image'])]));

        return $pages
            ->concat($products->map(fn (Product $p) => self::written($p, 'Products', $p->name, array_filter([$p->coverUrl()]))))
            ->concat(Post::latest('published_at')->get()->map(fn (Post $p) => self::written($p, 'Journal', $p->heading(), [$p->coverUrl()])))
            ->concat(Category::orderBy('name')->get()->map(fn (Category $c) => new SeoPage($c->seoKey(), 'Journal topics', $c->name, url($c->publicPath()), $c->isLive(), null, $c->name.', Journal', $c->description ?: "Plain guides about {$c->name}: what these systems do, what to look for and where to begin. From the Voidlayer team.")))
            ->concat(Page::orderBy('title')->get()->map(fn (Page $p) => self::written($p, 'Other pages', $p->title)))
            ->concat($on['work.index'] ? Work::ordered()->get()->map(fn (Work $w) => self::written($w, 'Work', $w->name, array_filter([$w->posterUrl()]))) : [])
            ->keyBy('key');
    }

    public static function find(string $key): ?SeoPage
    {
        return self::all()->get($key);
    }

    /** @return Collection<string, SeoPage> what goes into the sitemap */
    public static function listed(): Collection
    {
        return self::all()->filter(function (SeoPage $page) {
            $row = SeoMeta::for($page->key);

            return $page->live && $row->in_sitemap && ! $row->noindex && (! $row->canonical || $row->canonical === $page->url);
        });
    }

    /** @param  list<string>  $images */
    private static function written(Post|Page|Product|Work $model, string $group, string $label, array $images = []): SeoPage
    {
        // What search engines get while nobody has written a title or description.
        $plain = (clone $model)->fill(['meta_title' => null, 'meta_description' => null]);

        return new SeoPage($model->seoKey(), $group, $label, url($model->publicPath()), $model->isLive(), $model, $plain->metaTitle(), $plain->metaDescription(), array_map('url', $images));
    }
}
