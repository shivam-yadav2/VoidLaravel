<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/** Everything set for one page at /admin/seo. Pages without a row use the defaults. */
class SeoMeta extends Model
{
    protected $table = 'seo_meta';

    public const CACHE_KEY = 'seo_meta.rows';

    /** Which Tag Manager containers load on a page. */
    public const GTM_MODES = [
        'site' => 'The site’s container',
        'also' => 'The site’s container and this page’s own',
        'only' => 'Only this page’s own',
        'none' => 'No Tag Manager here',
    ];

    protected $fillable = [
        'key', 'meta_title', 'meta_description', 'og_title', 'og_description', 'og_image', 'focus_phrase',
        'canonical', 'noindex', 'nofollow', 'in_sitemap', 'gtm_mode', 'gtm_ids',
        'head_code', 'body_start_code', 'body_end_code', 'schema_auto', 'schema_blocks', 'schema_custom',
    ];

    protected $attributes = ['gtm_mode' => 'site', 'in_sitemap' => true, 'schema_auto' => true, 'noindex' => false, 'nofollow' => false];

    protected function casts(): array
    {
        return ['noindex' => 'boolean', 'nofollow' => 'boolean', 'in_sitemap' => 'boolean', 'schema_auto' => 'boolean', 'schema_blocks' => 'array'];
    }

    /** The row for a page, or an empty one. All rows are cached until one is saved. */
    public static function for(?string $key): self
    {
        $rows = Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->get()->keyBy('key')->map->getAttributes()->all());

        return $key && isset($rows[$key]) ? (new static)->setRawAttributes($rows[$key]) : new static;
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flush());
        static::deleted(fn () => static::flush());
    }
}
