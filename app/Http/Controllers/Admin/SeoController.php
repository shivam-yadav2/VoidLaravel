<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoMeta;
use App\Support\Schema;
use App\Support\Seo;
use App\Support\SeoPage;
use App\Support\SeoPages;
use App\Support\SiteConfig;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** SEO for every page of the site, one screen per page. */
class SeoController extends Controller
{
    public function index(SiteConfig $site): View
    {
        return view('admin.seo.index', [
            'groups' => SeoPages::all()->map(fn (SeoPage $page) => [
                'page' => $page,
                'row' => $row = SeoMeta::for($page->key),
                'title' => Seo::fullTitle(self::title($page, $row) ?: $page->defaultTitle, $site),
                'description' => self::description($page, $row) ?: $page->defaultDescription,
            ])->groupBy(fn ($item) => $item['page']->group),
        ]);
    }

    /** Opens every page in the admin's browser and lists what to fix (public/assets/js/admin-seo.js). */
    public function check(): View
    {
        return view('admin.seo.check', [
            'pages' => SeoPages::all()->where('live', true)->map(fn (SeoPage $page) => [
                'label' => $page->label,
                'url' => $page->url,
                'edit' => route('admin.seo.edit', $page->key),
                'hidden' => SeoMeta::for($page->key)->noindex,
                // Lists of links are short by nature.
                'list' => str_ends_with($page->key, '.index') || str_starts_with($page->key, 'category:'),
            ])->values(),
        ]);
    }

    public function edit(string $key, SiteConfig $site): View
    {
        $page = SeoPages::find($key) ?? abort(404);
        $row = SeoMeta::for($key);

        return view('admin.seo.edit', [
            'page' => $page,
            'row' => $row,
            'title' => self::title($page, $row),
            'description' => self::description($page, $row),
            'ending' => $site->titleEnding(),
            'types' => collect(config('schema'))->map(fn ($type) => [
                'label' => $type[0],
                'help' => $type[1],
                'fields' => collect($type[2])->map(fn ($field) => ['label' => $field[0], 'input' => $field[1]] + ($field[3] ?? [])),
            ]),
        ]);
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $page = SeoPages::find($key) ?? abort(404);

        $data = $request->validate([
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'focus_phrase' => ['nullable', 'string', 'max:120'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'image', 'max:2048'],
            'canonical' => ['nullable', 'url:http,https', 'max:500'],
            'gtm_mode' => ['required', Rule::in(array_keys(SeoMeta::GTM_MODES))],
            'gtm_ids' => ['nullable', 'string', 'max:5000'],
            'head_code' => ['nullable', 'string', 'max:20000'],
            'body_start_code' => ['nullable', 'string', 'max:20000'],
            'body_end_code' => ['nullable', 'string', 'max:20000'],
            'schema_blocks' => ['nullable', 'json', 'max:100000'],
            'schema_custom' => ['nullable', 'string', 'max:50000'],
        ]);

        $needsOwn = in_array($data['gtm_mode'], ['also', 'only'], true);
        $ids = Seo::gtmIds($data['gtm_ids'] ?? '');
        if ($needsOwn && ! $ids) {
            throw ValidationException::withMessages(['gtm_ids' => 'Add this page’s container. A Tag Manager ID looks like GTM-ABC1234.']);
        }
        if (Schema::parse($data['schema_custom'] ?? null) === null) {
            throw ValidationException::withMessages(['schema_custom' => 'This JSON-LD can’t be read. Check for a missing comma or bracket, and that every block has an "@type".']);
        }

        $row = SeoMeta::firstOrNew(['key' => $key]);
        $row->fill([
            ...$data,
            'og_image' => $row->og_image,
            'gtm_ids' => $needsOwn ? implode(', ', $ids) : null,
            'noindex' => $request->boolean('noindex'),
            'nofollow' => $request->boolean('nofollow'),
            'in_sitemap' => $request->boolean('in_sitemap'),
            'schema_auto' => $request->boolean('schema_auto'),
            'schema_blocks' => self::blocks($data['schema_blocks'] ?? null, required: true) ?: null,
        ]);

        // Posts, pages, products and projects keep these two on their own record,
        // where their edit screen shows them too.
        if ($page->model) {
            $page->model->update(['meta_title' => $data['meta_title'] ?? null, 'meta_description' => $data['meta_description'] ?? null]);
            $row->fill(['meta_title' => null, 'meta_description' => null]);
        }

        if ($row->og_image && ($request->boolean('remove_og_image') || $request->hasFile('og_image'))) {
            Storage::disk('public')->delete($row->og_image);
            $row->og_image = null;
        }
        if ($request->hasFile('og_image')) {
            $row->og_image = $request->file('og_image')->store('seo', 'public');
        }

        $row->save();

        return redirect()->route('admin.seo.edit', $key)->withFragment((string) $request->input('tab'))->with('admin_success', "Saved. {$page->label} is up to date.");
    }

    /** What the schema maker's blocks look like as JSON-LD, while they are being typed. */
    public function previewSchema(Request $request): JsonResponse
    {
        $blocks = self::blocks($request->input('blocks'), required: false);
        $custom = Schema::parse($request->input('custom'));

        return response()->json([
            'json' => json_encode(
                ['@context' => 'https://schema.org', '@graph' => [...array_map(fn ($b) => Schema::build($b['type'], $b['data']), $blocks), ...($custom ?? [])]],
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            ),
            'custom_ok' => $custom !== null,
        ]);
    }

    /**
     * The schema maker's blocks, cut down to known types and fields.
     *
     * @return list<array{type: string, data: array<string, string>}>
     */
    private static function blocks(?string $json, bool $required): array
    {
        $blocks = [];

        foreach (array_filter((array) json_decode((string) $json, true), 'is_array') as $block) {
            $type = config('schema')[$block['type'] ?? ''] ?? null;
            if (! $type) {
                continue;
            }

            $data = array_filter(array_map(
                fn ($value) => is_scalar($value) ? trim((string) $value) : '',
                array_intersect_key((array) ($block['data'] ?? []), $type[2])
            ), 'strlen');

            foreach ($required ? $type[2] : [] as $name => $field) {
                if (($field[3]['required'] ?? false) && ! isset($data[$name])) {
                    throw ValidationException::withMessages(['schema_blocks' => "{$type[0]}: fill in “{$field[0]}”, or remove the block."]);
                }
            }

            $blocks[] = ['type' => $block['type'], 'data' => $data];
        }

        return $blocks;
    }

    private static function title(SeoPage $page, SeoMeta $row): ?string
    {
        return $row->meta_title ?: $page->model?->meta_title;
    }

    private static function description(SeoPage $page, SeoMeta $row): ?string
    {
        return $row->meta_description ?: $page->model?->meta_description;
    }
}
