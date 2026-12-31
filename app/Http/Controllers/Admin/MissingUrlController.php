<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MissingUrl;
use App\Models\Redirect;
use App\Support\SeoPages;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MissingUrlController extends Controller
{
    public function index(): View
    {
        return view('admin.seo.missing', [
            // Addresses that have a redirect or a page by now are solved.
            'missing' => MissingUrl::whereNotIn('path', Redirect::where('is_active', true)->select('from_path'))
                ->orderByDesc('hits')->orderByDesc('last_seen_at')->paginate(50),
            'pages' => SeoPages::all()->where('live', true),
        ]);
    }

    /** One line, or the whole list. */
    public function destroy(?MissingUrl $missing = null): RedirectResponse
    {
        $missing?->exists ? $missing->delete() : MissingUrl::query()->delete();

        return back()->with('admin_success', $missing?->exists === false ? 'Removed from the list.' : 'List cleared.');
    }
}
