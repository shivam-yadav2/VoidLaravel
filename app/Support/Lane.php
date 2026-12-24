<?php

namespace App\Support;

use App\Models\Setting;
use App\Models\Work;
use Illuminate\Support\Collection;

/** Everything the 3D lane on the home page needs, printed there as JSON. */
class Lane
{
    /**
     * @param  Collection<int, Work>  $works  published projects that have a 3D shop, in order
     */
    public static function data(Collection $works): array
    {
        $shops = [
            self::end('void', '#2741d0', '#ffffff'),
            ...$works->map(self::shop(...)),
            self::end('empty', '#ffffff', '#161a4d'),
        ];

        return [
            'base' => asset('site'),
            'version' => self::version(),
            'trades' => config('lane.trades'),
            'shops' => array_map(
                fn (array $shop, int $i) => [...$shop, 'hour' => self::hour($i, count($shops))],
                $shops,
                array_keys($shops)
            ),
        ];
    }

    private static function shop(Work $work): array
    {
        return [
            'shop' => $work->shop,
            'name' => $work->name,
            'color' => $work->color,
            'ink' => $work->ink,
            ...self::shutter($work->shop),
            'poster' => $work->posterUrl(),
            'video' => $work->videoUrl('medium'),
            'videoSmall' => $work->videoUrl('small'),
            'url' => route('work.show', $work),
        ];
    }

    private static function end(string $key, string $color, string $ink): array
    {
        $shop = config("lane.{$key}");

        return [
            ...$shop,
            ...self::shutter($key),
            'color' => $color,
            'ink' => $ink,
            'poster' => MediaPath::url($shop['poster'] ?? null),
            'video' => MediaPath::video($shop['video'] ?? null, 'medium'),
            'videoSmall' => MediaPath::video($shop['video'] ?? null, 'small'),
            'url' => null,
        ];
    }

    /** @return array<string, array> each shop's own words and colours, before any edit */
    public static function shutters(): array
    {
        return ['void' => config('lane.void'), ...config('lane.shops'), 'empty' => config('lane.empty')];
    }

    /**
     * What is painted on a shop's shutter: the words, then the shutter and
     * lettering colours. Edited at Admin → Work → The lane.
     *
     * @return array{paint: list<string>, sh: array{0: string, 1: string}}
     */
    public static function shutter(string $shop): array
    {
        $edited = json_decode((string) Setting::get("shutter_{$shop}"), true) ?: [];

        return [...array_intersect_key(self::shutters()[$shop], ['paint' => 1, 'sh' => 1]), ...$edited];
    }

    /** Morning at the first shop, night at the last, however many are between. */
    private static function hour(int $stop, int $stops): string
    {
        $hours = config('lane.hours');

        return $hours[(int) round($stop * (count($hours) - 1) / max(1, $stops - 1))];
    }

    /** Changes when a shop file changes, so browsers can keep these files for a year. */
    private static function version(): string
    {
        return base_convert((string) max(array_map('filemtime', glob(public_path('site/shops/*')) ?: [public_path()])), 10, 36);
    }
}
