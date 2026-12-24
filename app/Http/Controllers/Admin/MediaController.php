<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Page;
use App\Models\Post;
use App\Support\ImageUpload;
use App\Support\Like;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(): View
    {
        return view('admin.media.index', [
            'media' => Media::latest()->paginate(24),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['image', 'max:'.ImageUpload::MAX_KB],
        ]);

        foreach ($request->file('files', []) as $file) {
            $path = ImageUpload::store($file, 'media');

            Media::create([
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => Storage::disk('public')->mimeType($path),
                'size' => Storage::disk('public')->size($path),
                'uploaded_by' => $request->user()->id,
            ]);
        }

        return back()->with('admin_success', 'Uploaded.');
    }

    public function update(Request $request, Media $medium): RedirectResponse
    {
        $request->validate(['alt_text' => ['nullable', 'string', 'max:255']]);

        $medium->update(['alt_text' => $request->input('alt_text')]);

        return back()->with('admin_success', 'Updated.');
    }

    public function destroy(Media $medium): RedirectResponse
    {
        // Library files are referenced by URL inside post/page HTML, so a
        // delete would silently leave broken images wherever it's used.
        $pattern = Like::contains($medium->path);
        $usedIn = Post::where('content', 'like', $pattern)->pluck('title')
            ->merge(Page::where('content', 'like', $pattern)->pluck('title'));

        if ($usedIn->isNotEmpty()) {
            return back()->with('admin_error', 'Still used in: '.$usedIn->take(5)->implode(', ')
                .($usedIn->count() > 5 ? ' and '.($usedIn->count() - 5).' more' : '')
                .'. Remove it from there first.');
        }

        Storage::disk('public')->delete($medium->path);
        $medium->delete();

        return back()->with('admin_success', 'Deleted.');
    }
}
