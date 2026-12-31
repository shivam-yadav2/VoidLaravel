<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Support\MediaPath;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A portfolio project: a card on /work and a page at /work/{slug}. Both are only
 * open to visitors while "Show the Work pages" is on in Settings. Managed at
 * /admin/work.
 *
 * File columns hold either a public-disk path (uploaded in the admin) or a
 * path starting with "/" (shipped with the site in public/site).
 */
class Work extends Model
{
    use HasSeo;

    protected $fillable = [
        'name', 'slug', 'native_name', 'trade', 'line', 'idea', 'highlights', 'built_with',
        'poster', 'video', 'site_url',
        'is_concept', 'is_published', 'sort_order', 'meta_title', 'meta_description',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'is_concept' => 'boolean'];
    }

    public function publicPath(): string
    {
        return '/work/'.$this->slug;
    }

    public function isLive(): bool
    {
        return $this->is_published;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function media(): HasMany
    {
        return $this->hasMany(WorkMedia::class)->orderBy('sort_order')->orderBy('id');
    }

    public function images(): HasMany
    {
        return $this->media()->where('type', WorkMedia::IMAGE);
    }

    public function reels(): HasMany
    {
        return $this->media()->where('type', WorkMedia::REEL);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function posterUrl(): ?string
    {
        return MediaPath::url($this->poster);
    }

    /** @param  'full'|'medium'|'small'  $size */
    public function videoUrl(string $size = 'full'): ?string
    {
        return MediaPath::video($this->video, $size);
    }

    /** "A bridal wear. One lehenga…" / "Dantkatha, a dental clinic. One tooth…" */
    public function intro(bool $withArticle = false): string
    {
        $trade = mb_strtolower($this->trade);
        $lead = $this->native_name ? $this->name.', ' : '';

        if ($withArticle) {
            $lead .= $this->native_name ? 'a ' : 'A ';
        } elseif (! $this->native_name) {
            $trade = $this->trade;
        }

        return "{$lead}{$trade}. {$this->line}";
    }

    /** @return array{0: string, 1: string} the idea's opening two sentences, and the rest */
    public function ideaParts(): array
    {
        $sentences = preg_split('/(?<=[.!?])\s+/u', trim((string) $this->idea)) ?: [];

        return [implode(' ', array_slice($sentences, 0, 2)), implode(' ', array_slice($sentences, 2))];
    }

    /** @return list<array{0: string, 1: string}> "Title | What it does", one per line */
    public function highlightList(): array
    {
        return array_map(
            fn (string $line) => array_pad(array_map('trim', explode('|', $line, 2)), 2, ''),
            self::lines($this->highlights)
        );
    }

    /** @return list<string> */
    public function builtList(): array
    {
        return self::lines($this->built_with);
    }

    /** The reel shown on the project's own page. */
    public function mainReel(): ?WorkMedia
    {
        return $this->reels->firstWhere('is_main', true) ?? $this->reels->first();
    }

    public function metaTitle(): string
    {
        return $this->meta_title ?: "{$this->name}, {$this->trade} website design";
    }

    public function metaDescription(): string
    {
        return $this->meta_description ?: trim("{$this->line} ".$this->ideaParts()[0]);
    }

    /** @return list<string> */
    private static function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
    }
}
