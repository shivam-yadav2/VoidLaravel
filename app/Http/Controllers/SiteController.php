<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\FeatureCard;
use App\Models\Product;
use App\Models\Stat;
use App\Models\TechBadge;
use App\Models\Testimonial;
use App\Models\Work;
use App\Models\WorkMedia;
use App\Support\Lane;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $faqs = Faq::active()->get();
        $stops = Work::published()->whereIn('shop', array_keys(config('lane.shops')))->ordered()->get();

        return view('pages.home', [
            'lane' => Lane::data($stops),
            // Stop 0 is our own shop, so projects start at 1.
            'stops' => $stops->mapWithKeys(fn (Work $work, int $i) => [$i + 1 => $work]),
            'reels' => WorkMedia::where('type', WorkMedia::REEL)
                ->whereRelation('work', 'is_published', true)
                ->with('work')->orderBy('sort_order')->orderBy('id')->get(),
            'product' => Product::published()->ordered()->first(),
            'testimonials' => Testimonial::active()->get(),
            'faqs' => $faqs,
            'seo' => [
                'key' => 'home',
                // No page title: the homepage <title> is "Site name — tagline",
                // not "Home | Site name", which wastes the most valuable title.
                'title' => null,
                'description' => null, // falls back to the site description
                'jsonld' => $faqs->isEmpty() ? null : [
                    '@type' => 'FAQPage',
                    'mainEntity' => $faqs->map(fn (Faq $faq) => [
                        '@type' => 'Question',
                        'name' => $faq->question,
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
                    ])->all(),
                ],
            ],
        ]);
    }

    public function services(): View
    {
        return view('pages.services', [
            'cards' => FeatureCard::group(FeatureCard::GROUP_SERVICES)->active()->get(),
            'badges' => TechBadge::active()->get(),
            'seo' => [
                'key' => 'services',
                'title' => 'Custom Software, ERP & HRMS Development Services',
                'description' => 'Custom software development, ERP & HRMS solutions, web applications, business process automation and AI-powered systems, designed, built and operated by Void Layer.',
                'breadcrumbs' => $this->crumbs('Services', route('services')),
            ],
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'values' => FeatureCard::group(FeatureCard::GROUP_ABOUT_VALUES)->active()->get(),
            'stats' => Stat::active()->get(),
            'seo' => [
                'key' => 'about',
                'title' => 'About Us',
                'description' => 'Void Layer is a small, Lucknow-based team of senior developers building custom software, ERP & HRMS systems and automation, and staying on to operate them after launch.',
                'breadcrumbs' => $this->crumbs('About', route('about')),
            ],
        ]);
    }

    public function contact(Request $request): View
    {
        return view('pages.contact', [
            'prefill' => $this->prefill($request),
            'seo' => [
                'key' => 'contact',
                'title' => 'Contact Us',
                'description' => 'Tell us what you are building. We reply to every enquiry within one business day.',
                'breadcrumbs' => $this->crumbs('Contact', route('contact')),
            ],
        ]);
    }

    /**
     * Starts the contact form off when the visitor comes from a page that
     * already knows what they want: the empty shop on the lane (company,
     * trade), "I want one like this" (like) or a demo button (kind).
     *
     * @return array<string, string>
     */
    private function prefill(Request $request): array
    {
        $query = fn (string $key) => is_string($value = $request->query($key)) ? trim($value) : '';
        $prefill = ['kind' => $query('kind'), 'company' => mb_substr($query('company'), 0, 150)];

        if ($work = Work::published()->firstWhere('slug', $query('like'))) {
            $prefill['kind'] = 'Website';
            $prefill['brief'] = "I want a website like {$work->name}.";
        } elseif (($idea = config('lane.trades')[$query('trade')] ?? null) && $query('trade') !== 'Something else') {
            $prefill['kind'] = 'Website';
            $prefill['brief'] = 'A 3D website for my '.mb_strtolower($query('trade')).'. I liked this idea: '.mb_strtolower($idea).'.';
        }

        return $prefill;
    }

    /**
     * @return list<array{0: string, 1: string}>
     */
    private function crumbs(string $name, string $url): array
    {
        return [['Home', route('home')], [$name, $url]];
    }
}
