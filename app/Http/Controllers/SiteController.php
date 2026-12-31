<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Work;
use App\Support\Copy;
use App\Support\Schema;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'solaros' => Product::published()->firstWhere('slug', 'solaros'),
            'testimonials' => Testimonial::active()->get(),
            'seo' => Seo::page('home'),
        ]);
    }

    public function services(Copy $copy): View
    {
        $services = $copy->list('services');

        return view('pages.services', [
            'services' => $services,
            'seo' => Seo::page('services', ['jsonld' => array_map(fn (array $service) => [
                '@type' => 'Service',
                'name' => $service['title'],
                'description' => $service['text'],
                'provider' => ['@id' => Schema::businessId()],
                'hasOfferCatalog' => [
                    '@type' => 'OfferCatalog',
                    'name' => $service['title'],
                    'itemListElement' => array_map(fn ($point) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $point]], $service['points']),
                ],
            ], $services)]),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', ['seo' => Seo::page('about', [
            'jsonld' => ['@type' => 'AboutPage', 'url' => route('about'), 'about' => ['@id' => Schema::businessId()]],
        ])]);
    }

    public function contact(Request $request, Copy $copy): View
    {
        $faqs = Faq::active()->get();

        return view('pages.contact', [
            'prefill' => $this->prefill($request),
            'parts' => $this->parts($request, $copy),
            'faqs' => $faqs,
            'seo' => Seo::page('contact', ['jsonld' => array_values(array_filter([
                ['@type' => 'ContactPage', 'url' => route('contact'), 'about' => ['@id' => Schema::businessId()]],
                Schema::faq($faqs->map(fn (Faq $faq) => [$faq->question, $faq->answer])),
            ]))]),
        ]);
    }

    /**
     * Starts the form off when the visitor comes from a page that already knows
     * what they want: a demo or walkthrough button (kind), or a project (like).
     *
     * @return array<string, string>
     */
    private function prefill(Request $request): array
    {
        $query = fn (string $key) => is_string($value = $request->query($key)) ? trim($value) : '';

        if ($work = Work::published()->firstWhere('slug', $query('like'))) {
            return ['kind' => 'Website', 'brief' => "I want a website like {$work->name}."];
        }

        return ['kind' => $query('kind')];
    }

    /** @return array<string, string> key => name of the parts picked on the Services page */
    private function parts(Request $request, Copy $copy): array
    {
        $picked = explode(',', (string) $request->old('parts', is_string($request->query('parts')) ? $request->query('parts') : ''));

        return array_intersect_key(array_column($copy->list('services'), 'title', 'key'), array_flip($picked));
    }
}
