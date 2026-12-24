<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Copy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** The website's own words: headings, paragraphs and lists on the fixed pages. */
class TextController extends Controller
{
    public function edit(string $tab = 'home'): View
    {
        abort_unless(array_key_exists($tab, config('copy')), 404);

        return view('admin.text', [
            'tabs' => config('copy'),
            'tab' => $tab,
            'sections' => Copy::sections($tab),
        ]);
    }

    public function update(Request $request, string $tab): RedirectResponse
    {
        abort_unless(array_key_exists($tab, config('copy')), 404);

        $request->validate(['copy' => ['required', 'array'], 'copy.*' => ['nullable', 'string', 'max:3000']]);

        Copy::save($tab, $request->input('copy'));

        return back()->with('admin_success', 'Text saved. It is live now.');
    }
}
