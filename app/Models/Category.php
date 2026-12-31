<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasSeo;

    protected $fillable = ['name', 'short_name', 'slug', 'description'];

    public function publicPath(): string
    {
        return '/blog/category/'.$this->slug;
    }

    public function isLive(): bool
    {
        return $this->posts()->published()->exists();
    }

    /** The word on the topic button. */
    public function label(): string
    {
        return $this->short_name ?: $this->name;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
