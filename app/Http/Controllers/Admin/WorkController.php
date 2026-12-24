<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Work;
use App\Models\WorkMedia;
use App\Support\ImageUpload;
use App\Support\MediaPath;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WorkController extends Controller
{
    public const IMAGE_KB = ImageUpload::MAX_KB;

    public const VIDEO_KB = 20480;

    public const MAX_MEDIA = 20;

    public function index(): View
    {
        return view('admin.work.index', ['works' => Work::withCount(['images', 'reels'])->ordered()->get()]);
    }

    public function create(): View
    {
        return $this->form(new Work([
            'color' => '#2741d0',
            'ink' => '#ffffff',
            'font' => 'Bungee',
            'sort_order' => (int) Work::max('sort_order') + 1,
        ]));
    }

    public function store(Request $request): RedirectResponse
    {
        $work = Work::create($this->validated($request) + $this->storeFiles($request));
        $this->addMedia($request, $work);

        return redirect()->route('admin.work.edit', $work)->with('admin_success', 'Project created.');
    }

    public function edit(Work $work): View
    {
        return $this->form($work->load('media'));
    }

    public function update(Request $request, Work $work): RedirectResponse
    {
        $data = $this->validated($request, $work);

        foreach ($this->storeFiles($request) as $column => $path) {
            MediaPath::delete($work->{$column});
            $data[$column] = $path;
        }

        $work->update($data);

        $remove = array_map('intval', (array) $request->input('remove_media', []));
        foreach ($work->media as $item) {
            if (in_array($item->id, $remove, true)) {
                $this->deleteMedia($item);

                continue;
            }
            $item->update([
                'label' => $request->input("media_label.{$item->id}", $item->label),
                'sort_order' => (int) $request->input("media_order.{$item->id}", $item->sort_order),
                'is_main' => $item->type === WorkMedia::REEL && (int) $request->input('main_reel') === $item->id,
            ]);
        }
        $this->addMedia($request, $work);

        return back()->with('admin_success', 'Project saved.');
    }

    public function destroy(Work $work): RedirectResponse
    {
        MediaPath::delete($work->poster);
        MediaPath::delete($work->video);
        $work->media->each($this->deleteMedia(...));
        $work->delete();

        return redirect()->route('admin.work.index')->with('admin_success', 'Project deleted.');
    }

    private function form(Work $work): View
    {
        return view('admin.work.form', [
            'work' => $work,
            'takenShops' => Work::whereNotNull('shop')->whereKeyNot($work->id)->pluck('name', 'shop'),
        ]);
    }

    private function deleteMedia(WorkMedia $item): void
    {
        MediaPath::delete($item->path);
        MediaPath::delete($item->poster);
        $item->delete();
    }

    /** @return array<string, string> newly stored file paths by column */
    private function storeFiles(Request $request): array
    {
        $paths = [];
        foreach (['poster_file' => 'poster', 'video_file' => 'video'] as $input => $column) {
            if ($request->hasFile($input)) {
                $paths[$column] = $input === 'video_file'
                    ? $request->file($input)->store('work', 'public')
                    : ImageUpload::store($request->file($input), 'work', 1600);
            }
        }

        return $paths;
    }

    private function addMedia(Request $request, Work $work): void
    {
        $next = (int) $work->media()->max('sort_order') + 1;

        foreach ($request->file('new_images', []) as $file) {
            $work->media()->create([
                'type' => WorkMedia::IMAGE,
                'path' => ImageUpload::store($file, 'work', 1600),
                'sort_order' => $next++,
            ]);
        }

        if ($request->hasFile('new_reel')) {
            $work->media()->create([
                'type' => WorkMedia::REEL,
                'path' => $request->file('new_reel')->store('work', 'public'),
                'poster' => $request->hasFile('new_reel_poster') ? ImageUpload::store($request->file('new_reel_poster'), 'work', 1080) : null,
                'label' => $request->input('new_reel_label'),
                'sort_order' => $next,
            ]);
        }
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?Work $work = null): array
    {
        $image = ['nullable', 'image', 'max:'.self::IMAGE_KB];
        $video = ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:'.self::VIDEO_KB];

        $request->validate([
            'poster_file' => $image,
            'video_file' => $video,
            'new_images' => ['nullable', 'array', 'max:'.self::MAX_MEDIA],
            'new_images.*' => ['image', 'max:'.self::IMAGE_KB],
            'new_reel' => $video,
            'new_reel_poster' => $image,
            'new_reel_label' => ['nullable', 'string', 'max:120'],
            'media_label.*' => ['nullable', 'string', 'max:255'],
            'media_order.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9-]+$/'],
            'native_name' => ['nullable', 'string', 'max:120'],
            'trade' => ['required', 'string', 'max:120'],
            'line' => ['required', 'string', 'max:255'],
            'idea' => ['nullable', 'string', 'max:2000'],
            'highlights' => ['nullable', 'string', 'max:3000'],
            'built_with' => ['nullable', 'string', 'max:1000'],
            // Printed into style attributes, so only real hex colours get in.
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'ink' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'font' => ['required', Rule::in(array_keys(Work::FONTS))],
            'shop' => ['nullable', Rule::in(array_keys(config('lane.shops'))), Rule::unique('works', 'shop')->ignore($work?->id)],
            'site_url' => ['nullable', 'url:http,https', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ], [
            'slug.regex' => 'The slug may only contain lowercase letters, numbers and hyphens.',
            'shop.unique' => 'Another project already uses that 3D shop.',
        ]);

        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['name']);
        if ($data['slug'] === '' || Work::where('slug', $data['slug'])->whereKeyNot($work?->id)->exists()) {
            throw ValidationException::withMessages(['slug' => 'Choose a different URL slug: this one is empty or already used.']);
        }

        return [
            ...$data,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_published' => $request->boolean('is_published'),
            'is_concept' => $request->boolean('is_concept'),
        ];
    }
}
