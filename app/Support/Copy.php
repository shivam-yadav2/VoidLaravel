<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Str;

/**
 * The website's own words, shared with every view as `$copy`. What was typed
 * at /admin/text wins; an empty field falls back to the original text in
 * config/copy.php and config/studio.php.
 */
class Copy
{
    /** Edits of the design before this one were saved as copy_…; they stay in the database, unused. */
    private const PREFIX = 'text_';

    /** Lists in config/studio.php whose texts are editable: path => [tab, heading, fields]. */
    private const LISTS = [
        'layers' => ['home', 'Layer', ['title' => 'Name', 'name' => 'Line in blue', 'text' => 'Text']],
        'tiles' => ['home', 'Tile', ['title' => 'Name', 'text' => 'Text']],
        'stages' => ['home', 'Stage', ['title' => 'Name', 'text' => 'Text']],
        'deals' => ['home', 'Way to work', ['title' => 'Name', 'text' => 'Text', 'for' => 'Good for']],
        'services' => ['services', 'Service', ['title' => 'Name', 'text' => 'Text', 'points' => 'Points']],
        'solaros.stages' => ['solaros', 'Step', ['title' => 'Name', 'points' => 'Points']],
    ];

    private const TYPES = ['text' => 'textarea', 'points' => 'lines'];

    public function __get(string $key): string
    {
        return Setting::get(self::PREFIX.$key) ?? (string) (self::fields()[$key]['default'] ?? '');
    }

    /** @return list<string> */
    public function lines(string $key): array
    {
        return self::split($this->$key);
    }

    /** @return list<array{0: string, 1: string}> */
    public function pairs(string $key): array
    {
        return array_map(
            fn (string $line) => array_pad(array_map('trim', explode('|', $line, 2)), 2, ''),
            $this->lines($key)
        );
    }

    /** A list from config/studio.php with the admin's texts in place. */
    public function list(string $path): array
    {
        $items = config("studio.{$path}");

        foreach ($items as $i => $item) {
            foreach (array_keys(self::LISTS[$path][2]) as $field) {
                $key = self::listKey($path, $i, $field);
                $items[$i][$field] = is_array($item[$field]) ? $this->lines($key) : $this->$key;
            }
        }

        return $items;
    }

    /**
     * Everything the admin screen shows for one tab: heading => fields.
     *
     * @return array<string, array<string, array{label: string, type: string, default: string, help: ?string}>>
     */
    public static function sections(string $tab): array
    {
        $sections = [];

        foreach (config("copy.{$tab}.sections") as $heading => $fields) {
            foreach ($fields as $key => $field) {
                $sections[$heading][$key] = ['label' => $field[0], 'type' => $field[1], 'default' => $field[2], 'help' => $field[3] ?? null];
            }
        }

        foreach (self::LISTS as $path => [$listTab, $name, $fields]) {
            if ($listTab !== $tab) {
                continue;
            }
            foreach (config("studio.{$path}") as $i => $item) {
                foreach ($fields as $field => $label) {
                    $sections["{$name} ".($i + 1).': '.$item['title']][self::listKey($path, $i, $field)] = [
                        'label' => $label,
                        'type' => self::TYPES[$field] ?? 'text',
                        'default' => is_array($item[$field]) ? implode("\n", $item[$field]) : $item[$field],
                        'help' => null,
                    ];
                }
            }
        }

        return $sections;
    }

    /** @param  array<string, ?string>  $values  field key => text; only this tab's fields are saved */
    public static function save(string $tab, array $values): void
    {
        $rows = [];

        foreach (array_merge(...array_values(self::sections($tab))) as $key => $field) {
            $value = trim(str_replace("\r\n", "\n", (string) ($values[$key] ?? '')));
            // Text left as it was isn't stored, so a later change to the original still shows.
            $rows[self::PREFIX.$key] = $value === $field['default'] ? null : $value;
        }

        Setting::setMany($rows, 'text');
    }

    /** @return array<string, array> every field of every tab */
    private static function fields(): array
    {
        static $fields;

        return $fields ??= collect(array_keys(config('copy')))
            ->flatMap(fn (string $tab) => array_merge(...array_values(self::sections($tab))))
            ->all();
    }

    private static function listKey(string $path, int $i, string $field): string
    {
        return Str::replace('.', '_', $path)."_{$i}_{$field}";
    }

    /** @return list<string> */
    private static function split(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', $text))));
    }
}
