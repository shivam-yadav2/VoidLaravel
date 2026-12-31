<?php

namespace App\Models\Concerns;

use App\Models\Redirect;
use App\Models\SeoMeta;

/**
 * A page written in the admin. Its extra SEO settings live in seo_meta under
 * "post:5", "page:2" and so on, and when its address changes while it is live
 * the old address starts to forward to the new one.
 */
trait HasSeo
{
    /** The page's address on the site, e.g. "/blog/my-post". */
    abstract public function publicPath(): string;

    /** Whether visitors can open it. */
    abstract public function isLive(): bool;

    public function seoKey(): string
    {
        return strtolower(class_basename($this)).':'.$this->getKey();
    }

    protected static function bootHasSeo(): void
    {
        static::updated(function (self $model) {
            if (! $model->wasChanged('slug')) {
                return;
            }

            $before = (new static)->setRawAttributes($model->getRawOriginal());
            $before->exists = true;

            if ($before->isLive()) {
                Redirect::forRename($before->publicPath(), $model->publicPath());
            }
        });

        static::deleted(fn (self $model) => SeoMeta::where('key', $model->seoKey())->get()->each->delete());
    }
}
