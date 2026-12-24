<?php

namespace App\Models;

use App\Support\MediaPath;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A screenshot or a vertical reel belonging to a portfolio project. */
class WorkMedia extends Model
{
    public const IMAGE = 'image';

    public const REEL = 'reel';

    protected $table = 'work_media';

    protected $fillable = ['work_id', 'type', 'path', 'poster', 'label', 'is_main', 'sort_order'];

    protected function casts(): array
    {
        return ['is_main' => 'boolean'];
    }

    public function work(): BelongsTo
    {
        return $this->belongsTo(Work::class);
    }

    public function url(): ?string
    {
        return MediaPath::url($this->path);
    }

    public function posterUrl(): ?string
    {
        return MediaPath::url($this->poster);
    }
}
