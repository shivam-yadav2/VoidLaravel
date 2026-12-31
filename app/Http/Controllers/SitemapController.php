<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\SeoPages;
use App\Support\SiteConfig;
use Illuminate\Http\Response;

/** The files crawlers ask for: sitemap.xml, robots.txt and llms.txt. */
class SitemapController extends Controller
{
    public function index(): Response
    {
        return response()->view('sitemap', ['pages' => SeoPages::listed()])->header('Content-Type', 'application/xml');
    }

    public function robots(SiteConfig $site): Response
    {
        $text = trim((string) $site->robots_txt) ?: config('seo.robots');

        if (stripos($text, 'sitemap:') === false) {
            $text .= "\n\nSitemap: ".route('sitemap');
        }

        return $this->text($text);
    }

    /** A plain summary of the site for AI assistants, see llmstxt.org. */
    public function llms(SiteConfig $site): Response
    {
        $lines = ["# {$site->site_name}", '', "> {$site->site_description}", '', "Contact: {$site->contact_email}, {$site->contact_phone}. {$site->contact_address}. {$site->contact_hours}."];

        foreach (SeoPages::listed()->groupBy('group') as $group => $pages) {
            array_push($lines, '', "## {$group}", '');
            foreach ($pages as $page) {
                $about = $page->model instanceof Post ? $page->model->excerpt : null;
                $lines[] = "- [{$page->label}]({$page->url}): ".str($about ?: $page->defaultDescription)->squish()->limit(200);
            }
        }

        return $this->text(implode("\n", $lines));
    }

    private function text(string $text): Response
    {
        return response($text."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
