<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Arr;

/** Structured data (schema.org JSON-LD): the business, and the blocks made in the schema maker. */
class Schema
{
    /** @type of the objects that field paths in config/schema.php create on the way. */
    private const NESTED = [
        'offers' => 'Offer', 'brand' => 'Brand', 'address' => 'PostalAddress', 'geo' => 'GeoCoordinates', 'location' => 'Place',
        'jobLocation' => 'Place', 'jobLocation.address' => 'PostalAddress', 'baseSalary' => 'MonetaryAmount',
        'baseSalary.value' => 'QuantitativeValue', 'provider' => 'Organization',
    ];

    public static function businessId(): string
    {
        return url('/').'#organization';
    }

    /** The company, printed on every page. Details come from Settings and SEO → Business details. */
    public static function business(SiteConfig $site): array
    {
        [$city, $state] = array_pad(array_map('trim', explode(',', (string) $site->contact_address, 2)), 2, null);
        $type = $site->org_type ?: 'Organization';
        $local = $type !== 'Organization';

        return self::clean([
            '@type' => $type,
            '@id' => self::businessId(),
            'name' => $site->site_name,
            'alternateName' => 'Voidlayer',
            'legalName' => $site->org_legal_name,
            'url' => url('/'),
            'logo' => asset('assets/img/void_logo.png'),
            'image' => $local ? asset(config('seo.pages.home.image')) : null,
            'description' => $site->site_description,
            'email' => $site->contact_email,
            'telephone' => $site->contact_phone_link,
            'foundingDate' => $site->org_founded,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $site->org_street,
                'addressLocality' => $city,
                'addressRegion' => $state,
                'postalCode' => $site->org_postcode,
                'addressCountry' => 'IN',
            ],
            'geo' => $local && $site->org_latitude && $site->org_longitude
                ? ['@type' => 'GeoCoordinates', 'latitude' => $site->org_latitude, 'longitude' => $site->org_longitude] : null,
            'openingHours' => $local ? self::lines($site->org_hours) : null,
            'priceRange' => $local ? $site->org_price_range : null,
            'areaServed' => self::lines($site->org_areas),
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'sales',
                'email' => $site->contact_email,
                'telephone' => $site->contact_phone_link,
                'availableLanguage' => ['English', 'Hindi'],
            ],
            'sameAs' => array_values($site->socialLinks()),
        ]);
    }

    /** @param  iterable<array{0: string, 1: string}>  $pairs  question, answer */
    public static function faq(iterable $pairs): ?array
    {
        $items = [];
        foreach ($pairs as [$question, $answer]) {
            $items[] = ['@type' => 'Question', 'name' => $question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer]];
        }

        return $items ? ['@type' => 'FAQPage', 'mainEntity' => $items] : null;
    }

    /**
     * One block from the schema maker as JSON-LD.
     *
     * @param  array<string, ?string>  $data  field => what was typed
     */
    public static function build(string $type, array $data): array
    {
        $out = ['@type' => $type];

        foreach (config("schema.{$type}")[2] as $key => $field) {
            $value = trim((string) ($data[$key] ?? ''));
            if ($value === '') {
                continue;
            }

            $value = match ($field[1]) {
                'lines' => self::lines($value),
                'pairs' => self::faq(array_filter(self::pairs($value), fn ($pair) => $pair[1] !== ''))['mainEntity'] ?? [],
                'number' => is_numeric($value) ? $value + 0 : $value,
                'datetime' => self::localTime($value),
                default => $value,
            };

            $parents = explode('.', $field[2]);
            array_pop($parents);
            for ($path = ''; $parents;) {
                $path = ltrim($path.'.'.array_shift($parents), '.');
                Arr::has($out, $path) || Arr::set($out, $path, ['@type' => self::NESTED[$path] ?? 'Thing']);
            }
            Arr::set($out, $field[2], $value);
        }

        // A currency alone says nothing: no price, no offer.
        if (! isset($out['offers']['price'])) {
            unset($out['offers']);
        }
        if (! isset($out['baseSalary']['value'])) {
            unset($out['baseSalary']);
        }

        if ($type === 'JobPosting') {
            $out['hiringOrganization'] = ['@id' => self::businessId()];
        }
        if ($type === 'Service') {
            $out['provider'] = ['@id' => self::businessId()];
        }

        return $out;
    }

    /**
     * Pasted JSON-LD as a list of objects, or null when it isn't valid.
     * A <script> tag around it is fine.
     *
     * @return list<array<string, mixed>>|null
     */
    public static function parse(?string $json): ?array
    {
        $json = trim(preg_replace('#</?script[^>]*>#i', '', (string) $json));
        if ($json === '') {
            return [];
        }

        $data = json_decode($json, true);
        if (! is_array($data)) {
            return null;
        }

        $list = array_is_list($data) ? $data : ($data['@graph'] ?? [$data]);
        foreach ($list as $i => $item) {
            if (! is_array($item) || ! isset($item['@type'])) {
                return null;
            }
            unset($list[$i]['@context']);
        }

        return $list;
    }

    /** Drops empty values, and objects left with nothing but their @type. */
    public static function clean(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $value = $data[$key] = self::clean($value);
            }
            if ($value === null || $value === '' || $value === [] || (is_array($value) && array_keys($value) === ['@type'])) {
                unset($data[$key]);
            }
        }

        return $data;
    }

    /** @return list<string> */
    private static function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
    }

    /** @return list<array{0: string, 1: string}> */
    private static function pairs(string $text): array
    {
        return array_map(fn ($line) => array_pad(array_map('trim', explode('|', $line, 2)), 2, ''), self::lines($text));
    }

    private static function localTime(string $value): string
    {
        try {
            return Carbon::parse($value, config('app.display_timezone'))->toIso8601String();
        } catch (\Throwable) {
            return $value;
        }
    }
}
