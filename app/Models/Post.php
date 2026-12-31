<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Support\Article;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    use HasSeo;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUSES = [self::STATUS_DRAFT, self::STATUS_PUBLISHED];

    protected $fillable = [
        'title',
        'short_title',
        'standfirst',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'featured_image_alt',
        'cover',
        'category_id',
        'user_id',
        'status',
        'published_at',
        'meta_title',
        'meta_description',
        'read_minutes',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Live posts only: published status and a publish date that has arrived.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function isLive(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && $this->published_at !== null
            && $this->published_at->lessThanOrEqualTo(now());
    }

    public function publicPath(): string
    {
        return '/blog/'.$this->slug;
    }

    /** The name shown on cards and as the heading; the full title is for search. */
    public function heading(): string
    {
        return $this->short_title ?: $this->title;
    }

    /** Its own photo, or one of the built-in covers (config/studio.php). */
    public function coverUrl(): string
    {
        $covers = config('studio.covers');

        return $this->imageUrl() ?? asset('block/'.($covers[$this->cover] ?? $covers['glass'])['file'].'.webp');
    }

    public function imageUrl(): ?string
    {
        return $this->featured_image ? Storage::url($this->featured_image) : null;
    }

    public function metaTitle(): string
    {
        return $this->meta_title ?: $this->title;
    }

    public function metaDescription(): string
    {
        return $this->meta_description
            ?: ($this->excerpt ?: Article::opening($this->content));
    }

    /**
     * Reading time, using the stored override when an editor set one.
     */
    public function readingMinutes(): int
    {
        return $this->read_minutes
            ?: max(1, (int) ceil(str_word_count(strip_tags((string) $this->content)) / 200));
    }
}
