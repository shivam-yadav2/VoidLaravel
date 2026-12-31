<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Read-side facade over the `settings` table, shared with every view as `$site`.
 *
 * Resolution order: database value -> explicit default -> config/site.php.
 * Reads hit a forever-cache that the Setting model busts on write, so putting
 * `$site->contact_email` in a Blade partial costs nothing per render.
 */
class SiteConfig
{
    public function get(string $key, ?string $default = null): ?string
    {
        return Setting::get($key) ?? $default ?? config("site.defaults.{$key}");
    }

    public function __get(string $key): ?string
    {
        return $this->get($key);
    }

    /** What follows a page's own title in search results, e.g. " | Void Layer". */
    public function titleEnding(): string
    {
        return ' '.trim((string) $this->get('title_ending'));
    }

    public function has(string $key): bool
    {
        return filled($this->get($key));
    }

    /**
     * Social links that are actually configured.
     *
     * @return array<string, string> name => url
     */
    public function socialLinks(): array
    {
        $map = [
            'social_instagram' => 'Instagram',
            'social_linkedin' => 'LinkedIn',
            'social_facebook' => 'Facebook',
            'social_twitter' => 'X',
            'social_whatsapp' => 'WhatsApp',
        ];

        $links = [];

        foreach ($map as $key => $name) {
            if ($url = $this->get($key)) {
                $links[$name] = $url;
            }
        }

        return $links;
    }
}
