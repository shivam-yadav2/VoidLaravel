<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Support\Article;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class Page extends Model
{
    use HasSeo;

    protected $fillable = [
        'slug',
        'title',
        'content',
        'meta_title',
        'meta_description',
        'is_published',
        'is_locked',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_locked' => 'boolean',
        ];
    }

    public function publicPath(): string
    {
        return '/'.$this->slug;
    }

    public function isLive(): bool
    {
        return $this->is_published;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public const FOOTER_CACHE_KEY = 'pages.footer_links';

    /**
     * Published pages linked from the site footer. Cached forever and busted
     * whenever a page is written, so the footer costs no query per render.
     */
    public static function footerLinks(): Collection
    {
        return Cache::rememberForever(
            self::FOOTER_CACHE_KEY,
            fn () => static::published()->orderBy('title')->get(['id', 'slug', 'title'])
        );
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::FOOTER_CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::FOOTER_CACHE_KEY));
    }

    public function metaTitle(): string
    {
        return $this->meta_title ?: $this->title;
    }

    public function metaDescription(): string
    {
        return $this->meta_description
            ?: Article::opening($this->content);
    }
}
