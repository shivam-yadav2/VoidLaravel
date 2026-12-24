<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Work;
use App\Support\Draft;
use Illuminate\View\View;

class WorkController extends Controller
{
    public function index(): View
    {
        $works = Work::published()->ordered()->get();
        $concepts = $works->where('is_concept', true)->count();

        return view('pages.work.index', [
            'works' => $works,
            'intro' => $this->intro($works->count(), $concepts),
            'seo' => [
                'key' => 'work.index',
                'title' => 'Our Work',
                'description' => 'Websites designed and built by Void Layer: bridal wear, cakes, jewellery, a restaurant, a dental clinic, a salon and a perfume house.',
                'noindex' => $works->isEmpty(),
                'breadcrumbs' => [['Home', route('home')], ['Work', route('work.index')]],
            ],
        ]);
    }

    public function show(Work $work): View
    {
        abort_unless(Draft::visible($work->is_published), 404);

        $work->load(['images', 'reels']);
        $all = Work::published()->ordered()->get();
        $next = $all->get(($all->search(fn (Work $w) => $w->is($work)) + 1) % max(1, $all->count()));

        return view('pages.work.show', [
            'work' => $work,
            'next' => $next?->is($work) ? null : $next,
            'seo' => [
                'title' => $work->metaTitle(),
                'description' => $work->metaDescription(),
                'image' => $work->posterUrl() ? url($work->posterUrl()) : null,
                'breadcrumbs' => [
                    ['Home', route('home')],
                    ['Work', route('work.index')],
                    [$work->name, route('work.show', $work)],
                ],
                'jsonld' => array_filter([
                    '@type' => 'CreativeWork',
                    'name' => $work->name,
                    'description' => $work->metaDescription(),
                    'image' => $work->posterUrl() ? url($work->posterUrl()) : null,
                    'url' => route('work.show', $work),
                    'creator' => ['@id' => url('/').'#organization'],
                ]),
            ],
        ]);
    }

    /** The counts are spelled out and follow what is published in Admin → Work. */
    private function intro(int $total, int $concepts): string
    {
        $words = ['No', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve'];
        $count = $words[$total] ?? (string) $total;

        $intro = $total === 1 ? 'One site.' : "{$count} sites, ".mb_strtolower($count).' trades.';

        if ($concepts > 0) {
            $intro .= $concepts === $total
                ? ' Each one is a concept with a sample brand, built to show what a shop like yours could have.'
                : ' The sample brands are concepts, built to show what a shop like yours could have.';
        }

        if (Product::published()->where('slug', 'solaros')->exists()) {
            $intro .= ' SolarOS is live and in use.';
        }

        return $intro;
    }
}
