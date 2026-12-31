<?php

namespace App\Support;

use App\Models\SeoMeta;
use Illuminate\Support\Facades\Storage;

/**
 * Everything in a page's <head> that search engines, link previews and trackers
 * read. Controllers describe the page in a `$seo` array; what an admin typed at
 * /admin/seo wins; the site settings fill the gaps.
 *
 * Keys of `$seo`: key (row in seo_meta), title, description, image, canonical,
 * type, noindex, published_time, modified_time, author, breadcrumbs (list of
 * [name, url]) and jsonld (one schema.org object or a list of them).
 */
class Seo
{
    public readonly string $title;

    public readonly string $description;

    public readonly string $shareTitle;

    public readonly string $shareDescription;

    public readonly string $image;

    public readonly string $canonical;

    public readonly string $robots;

    /** @var list<string> Tag Manager containers for this page */
    public readonly array $gtm;

    public readonly ?string $ga;

    public readonly ?string $pixel;

    /** Trackers wait until the visitor presses Accept. */
    public readonly bool $asks;

    private function __construct(private readonly array $page, private readonly SeoMeta $row, private readonly SiteConfig $site)
    {
        $this->title = self::fullTitle($row->meta_title ?: $page['title'], $site);
        $this->description = str(strip_tags($row->meta_description ?: $page['description'] ?: $site->site_description))->squish()->limit(300)->toString();
        $this->shareTitle = $row->og_title ?: $this->title;
        $this->shareDescription = $row->og_description ?: $this->description;
        $this->image = $row->og_image ? url(Storage::url($row->og_image)) : ($page['image'] ?: asset($site->site_og_image));
        $this->canonical = $row->canonical ?: $page['canonical'];

        $hidden = $page['noindex'] || $row->noindex || Draft::previewing();
        $this->robots = ($hidden ? 'noindex' : 'index').', '.($row->nofollow ? 'nofollow' : 'follow').($hidden ? '' : ', max-image-preview:large');

        $own = self::gtmIds($row->gtm_ids);
        $all = self::gtmIds($site->gtm_id);
        $this->gtm = array_values(array_unique(match ($row->gtm_mode) {
            'also' => [...$all, ...$own],
            'only' => $own,
            'none' => [],
            default => $all,
        }));
        $this->ga = preg_match('/^G-[A-Z0-9]{4,20}$/i', (string) $site->google_analytics_id) ? strtoupper($site->google_analytics_id) : null;
        $this->pixel = preg_match('/^\d{5,20}$/', (string) $site->meta_pixel_id) ? $site->meta_pixel_id : null;
        $this->asks = $this->tracks() && $site->tracking_wait;

        // Tags loaded by Tag Manager or pasted code may call any address, so the
        // Content-Security-Policy of this one response has to let them.
        request()->attributes->set('open_csp', $this->gtm || $this->code('head') || $this->code('body_start') || $this->code('body_end'));
    }

    public static function for(?array $page): self
    {
        $page = array_merge([
            'key' => null, 'title' => null, 'description' => null, 'image' => null, 'canonical' => url()->current(), 'type' => 'website',
            'noindex' => false, 'published_time' => null, 'modified_time' => null, 'author' => null, 'jsonld' => null, 'breadcrumbs' => [],
        ], $page ?? []);

        return new self($page, SeoMeta::for($page['key']), app(SiteConfig::class));
    }

    /** Defaults of a fixed page from config/seo.php, for a controller to build on. */
    public static function page(string $key, array $more = []): array
    {
        $page = config('seo.pages')[$key];
        $url = route($page['route']);

        return [
            'key' => $key,
            'title' => $page['title'],
            'description' => $page['description'],
            'image' => asset($page['image']),
            'canonical' => $url,
            'breadcrumbs' => $key === 'home' ? [] : [['Home', route('home')], [$page['label'], $url]],
            ...$more,
        ];
    }

    /** Adds the ending from the settings, unless the title already names the company. */
    public static function fullTitle(?string $title, SiteConfig $site): string
    {
        $title = trim((string) $title);

        if ($title === '') {
            return $site->site_name.', '.$site->site_tagline;
        }

        return preg_match('/void\s?layer/i', $title) || stripos($title, $site->site_name) !== false ? $title : $title.$site->titleEnding();
    }

    /** @return list<string> container IDs, also when the whole Google snippet was pasted */
    public static function gtmIds(?string $text): array
    {
        preg_match_all('/GTM-[A-Z0-9]{4,12}/i', (string) $text, $m);

        return array_values(array_unique(array_map('strtoupper', $m[0])));
    }

    public function tracks(): bool
    {
        return $this->gtm || $this->ga || $this->pixel;
    }

    /** @param  'head'|'body_start'|'body_end'  $place  code for the whole site, then for this page */
    public function code(string $place): string
    {
        $site = ['head' => 'custom_head_code', 'body_start' => 'custom_body_start_code', 'body_end' => 'custom_body_code'][$place];

        return trim($this->site->get($site)."\n".$this->row->{$place.'_code'});
    }

    /** @return array<string, string> meta tags that prove who owns the site */
    public function verification(): array
    {
        $tags = ['verify_google' => 'google-site-verification', 'verify_bing' => 'msvalidate.01', 'verify_meta' => 'facebook-domain-verification', 'verify_pinterest' => 'p:domain_verify'];
        $out = [];

        foreach ($tags as $key => $name) {
            // The whole <meta> tag may have been pasted; only its content is needed.
            $value = trim((string) $this->site->get($key));
            $out[$name] = preg_match('/content=["\']([^"\']+)/i', $value, $m) ? $m[1] : $value;
        }

        return array_filter($out);
    }

    /** @return array<string, string> Open Graph tags */
    public function openGraph(): array
    {
        return array_filter([
            'og:site_name' => $this->site->site_name,
            'og:type' => $this->page['type'],
            'og:title' => $this->shareTitle,
            'og:description' => $this->shareDescription,
            'og:url' => $this->canonical,
            'og:image' => $this->image,
            'og:locale' => 'en_IN',
            'article:published_time' => $this->page['published_time'],
            'article:modified_time' => $this->page['modified_time'],
        ]);
    }

    public function jsonLd(): string
    {
        $graph = [
            Schema::business($this->site),
            ['@type' => 'WebSite', '@id' => url('/').'#website', 'name' => $this->site->site_name, 'alternateName' => 'Voidlayer', 'url' => url('/'), 'inLanguage' => 'en-IN', 'publisher' => ['@id' => Schema::businessId()]],
        ];

        if ($this->page['breadcrumbs']) {
            $graph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => array_map(fn ($crumb, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $crumb[0], 'item' => $crumb[1]], $this->page['breadcrumbs'], array_keys($this->page['breadcrumbs'])),
            ];
        }

        if ($this->row->schema_auto && $this->page['jsonld']) {
            array_push($graph, ...(array_is_list($this->page['jsonld']) ? $this->page['jsonld'] : [$this->page['jsonld']]));
        }

        foreach ($this->row->schema_blocks ?? [] as $block) {
            if (config("schema.{$block['type']}")) {
                $graph[] = Schema::build($block['type'], $block['data']);
            }
        }
        array_push($graph, ...(Schema::parse($this->row->schema_custom) ?? []));

        return json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    }
}
