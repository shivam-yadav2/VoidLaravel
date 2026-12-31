<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

/** One page in SeoPages. Pages written in the admin keep their title and description on their own record ($model). */
final class SeoPage
{
    /** @param  list<string>  $images */
    public function __construct(
        public readonly string $key,
        public readonly string $group,
        public readonly string $label,
        public readonly string $url,
        public readonly bool $live,
        public readonly ?Model $model,
        public readonly string $defaultTitle,
        public readonly string $defaultDescription,
        public readonly array $images = [],
    ) {}
}
