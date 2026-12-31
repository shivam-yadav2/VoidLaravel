<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Support\Draft;
use App\Support\Schema;
use App\Support\Seo;
use App\Support\SiteConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * The portfolio. Switched off by default (Settings, "Show the Work pages"):
 * visitors are then sent to book a walkthrough instead.
 */
class WorkController extends Controller
{
    public function index(SiteConfig $site): View|RedirectResponse
    {
        if (! $site->show_work) {
            return $this->walkthrough();
        }

        $works = Work::published()->ordered()->get();

        return view('pages.work.index', [
            'works' => $works,
            'seo' => Seo::page('work.index', ['noindex' => $works->isEmpty()]),
        ]);
    }

    public function show(Work $work, SiteConfig $site): View|RedirectResponse
    {
        abort_unless(Draft::visible($work->is_published && $site->show_work) || $work->is_published, 404);

        // Staff still see the page, marked as a preview.
        if (! $site->show_work && ! Draft::previewing()) {
            return $this->walkthrough();
        }

        $work->load('images');

        return view('pages.work.show', [
            'work' => $work,
            'seo' => [
                'key' => $work->seoKey(),
                'title' => $work->metaTitle(),
                'description' => $work->metaDescription(),
                'image' => $work->posterUrl() ? url($work->posterUrl()) : null,
                'breadcrumbs' => [['Home', route('home')], ['Work', route('work.index')], [$work->name, route('work.show', $work)]],
                'jsonld' => Schema::clean([
                    '@type' => 'CreativeWork',
                    'name' => $work->name,
                    'description' => $work->metaDescription(),
                    'image' => $work->posterUrl() ? url($work->posterUrl()) : null,
                    'url' => route('work.show', $work),
                    'creator' => ['@id' => Schema::businessId()],
                ]),
            ],
        ]);
    }

    private function walkthrough(): RedirectResponse
    {
        return redirect()->route('contact', ['kind' => 'See your work']);
    }
}
