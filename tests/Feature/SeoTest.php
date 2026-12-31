<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MissingUrl;
use App\Models\Page;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\SeoMeta;
use App\Models\Setting;
use App\Models\User;
use App\Support\SeoPages;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    private function livePost(array $attrs = []): Post
    {
        return Post::create(['title' => 'Gym software', 'slug' => 'gym', 'content' => '<h2>Why it helps</h2><p>Text.</p><h2>Cost</h2><p>Text.</p>', 'status' => Post::STATUS_PUBLISHED, 'published_at' => now()->subDay(), ...$attrs]);
    }

    /** @return list<array<string, mixed>> the structured data of a page */
    private function graph(string $url): array
    {
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $this->get($url)->assertOk()->getContent(), $m);

        return json_decode($m[1], true, flags: JSON_THROW_ON_ERROR)['@graph'];
    }

    private function save(string $key, array $data)
    {
        return $this->put("/admin/seo/page/{$key}", ['gtm_mode' => 'site', 'in_sitemap' => '1', 'schema_auto' => '1', ...$data]);
    }

    public function test_every_page_has_its_own_title_description_and_structured_data(): void
    {
        $this->livePost();
        $titles = $descriptions = [];

        foreach (SeoPages::listed() as $page) {
            $html = $this->get($page->url)->assertOk()->getContent();
            preg_match('#<title>(.*?)</title>#', $html, $title);
            preg_match('#<meta name="description" content="(.*?)"#', $html, $description);
            $this->assertStringContainsString('<link rel="canonical" href="'.$page->url.'"', $html);
            $this->assertSame(1, substr_count($html, '<h1'), $page->url);
            $titles[] = $title[1];
            $descriptions[] = $description[1];
            $this->assertNotEmpty($this->graph($page->url));
        }

        $this->assertSame($titles, array_unique($titles));
        $this->assertSame($descriptions, array_unique($descriptions));
        $this->assertGreaterThan(5, count($titles));
    }

    public function test_each_page_chooses_its_tag_manager_container(): void
    {
        $this->actingAs($this->admin());
        $this->put('/admin/seo/settings/tracking', ['gtm_id' => '<script>…GTM-SITE111…</script>', 'tracking_wait' => '0'])->assertSessionHasNoErrors();
        $this->save('services', ['gtm_mode' => 'only', 'gtm_ids' => 'gtm-page222'])->assertSessionHasNoErrors();
        $this->save('about', ['gtm_mode' => 'also', 'gtm_ids' => 'GTM-PAGE333'])->assertSessionHasNoErrors();
        $this->save('contact', ['gtm_mode' => 'none', 'head_code' => '<meta name="only-here" content="1">'])->assertSessionHasNoErrors();

        $this->get('/')->assertSee('GTM-SITE111')->assertSee('ns.html?id=GTM-SITE111', false)->assertDontSee('only-here');
        $this->get('/services')->assertSee('GTM-PAGE222')->assertDontSee('GTM-SITE111');
        $this->get('/about')->assertSee('GTM-PAGE333')->assertSee('GTM-SITE111');
        $this->get('/contact')->assertDontSee('googletagmanager.com/gtm.js', false)->assertSee('<meta name="only-here" content="1">', false);

        $this->save('about', ['gtm_mode' => 'only', 'gtm_ids' => 'nothing useful'])->assertSessionHasErrors('gtm_ids');
        $this->put('/admin/seo/settings/tracking', ['gtm_id' => "x');alert(1)"])->assertSessionHasErrors('gtm_id');
    }

    public function test_the_schema_maker_adds_blocks_and_refuses_broken_ones(): void
    {
        $this->actingAs($this->admin());
        $blocks = [
            ['type' => 'Service', 'data' => ['name' => 'ERP', 'description' => 'Custom ERP </script>', 'price' => '50000', 'currency' => 'INR', 'areaServed' => "Lucknow\nKanpur", 'made_up' => 'x']],
            ['type' => 'NotAType', 'data' => []],
        ];

        $this->save('about', ['schema_blocks' => json_encode($blocks), 'schema_custom' => '<script type="application/ld+json">{"@context":"https://schema.org","@type":"Thing","name":"Mine"}</script>'])->assertSessionHasNoErrors();

        $graph = collect($this->graph('/about'));
        $service = $graph->firstWhere('@type', 'Service');
        $this->assertSame(['@type' => 'Offer', 'price' => 50000, 'priceCurrency' => 'INR'], $service['offers']);
        $this->assertSame(['Lucknow', 'Kanpur'], $service['areaServed']);
        $this->assertArrayNotHasKey('made_up', $service);
        $this->assertSame('Mine', $graph->firstWhere('@type', 'Thing')['name']);

        $this->post('/admin/seo/schema-preview', ['blocks' => json_encode($blocks), 'custom' => '{oops'])->assertOk()->assertJson(['custom_ok' => false])->assertSee('ERP');

        $this->save('about', ['schema_custom' => '{"name": "no type"}'])->assertSessionHasErrors('schema_custom');
        $this->save('about', ['schema_blocks' => json_encode([['type' => 'Event', 'data' => ['name' => 'Launch']]])])->assertSessionHasErrors('schema_blocks');
    }

    public function test_titles_of_written_pages_stay_on_the_page_itself(): void
    {
        Storage::fake('public');
        $post = $this->livePost();
        $this->actingAs($this->admin());

        $this->save($post->seoKey(), ['meta_title' => 'Software for gyms', 'og_title' => 'Look at this', 'og_image' => UploadedFile::fake()->image('s.jpg', 1200, 630)])->assertSessionHasNoErrors();

        $this->assertSame('Software for gyms', $post->fresh()->meta_title);
        $image = SeoMeta::sole()->og_image;
        $this->get('/blog/gym')->assertSee('<title>Software for gyms | Void Layer</title>', false)
            ->assertSee('property="og:title" content="Look at this"', false)->assertSee($image);

        // Its settings go with it.
        $post->delete();
        $this->assertSame(0, SeoMeta::count());
    }

    public function test_hidden_pages_leave_google_and_the_sitemap(): void
    {
        $this->actingAs($this->admin());
        $this->get('/sitemap.xml')->assertSee(route('about'));

        $this->save('about', ['noindex' => '1'])->assertSessionHasNoErrors();
        $this->get('/about')->assertSee('content="noindex, follow"', false);
        $this->get('/sitemap.xml')->assertDontSee(route('about'));
        $this->get('/llms.txt')->assertDontSee(route('about'))->assertSee(route('services'));

        $this->save('services', ['canonical' => 'https://example.com/other']);
        $this->get('/services')->assertSee('<link rel="canonical" href="https://example.com/other"', false);
        $this->get('/sitemap.xml')->assertDontSee(route('services'));
    }

    public function test_robots_verification_and_feed(): void
    {
        $this->livePost(['title' => 'Q&A for gyms']);
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('Sitemap: '.route('sitemap'));
        $this->get('/blog/feed.xml')->assertOk()->assertSee('Q&amp;A for gyms', false);

        Setting::setMany(['robots_txt' => "User-agent: *\nDisallow: /private", 'verify_google' => '<meta name="google-site-verification" content="abc123" />']);
        $this->get('/robots.txt')->assertSee('Disallow: /private')->assertSee('Sitemap: ');
        $this->get('/')->assertSee('<meta name="google-site-verification" content="abc123"', false);
    }

    public function test_missing_addresses_are_listed_and_redirected(): void
    {
        $this->get('/old-services', ['Referer' => 'https://example.com/list'])->assertNotFound();
        $this->get('/old-services')->assertNotFound();
        $this->get('/wp-login.php')->assertNotFound();
        $this->assertSame(['/old-services' => 2], MissingUrl::pluck('hits', 'path')->all());

        $this->actingAs($this->admin());
        $this->get('/admin/seo/missing')->assertOk()->assertSee('/old-services')->assertSee('example.com/list');
        $this->post('/admin/redirects', ['from_path' => '/old-services', 'to_path' => '/services', 'status_code' => 301, 'is_active' => 1])->assertSessionHasNoErrors();
        $this->get('/old-services')->assertRedirect('/services');
        $this->get('/admin/seo/missing')->assertSee('Nothing is missing.');

        $this->delete('/admin/seo/missing');
        $this->assertSame(0, MissingUrl::count());
    }

    public function test_renaming_a_page_or_topic_keeps_its_old_address_working(): void
    {
        $page = Page::create(['title' => 'Refunds', 'slug' => 'refunds', 'content' => '<p>x</p>', 'is_published' => true]);
        $topic = Category::create(['name' => 'Gym', 'slug' => 'gym']);
        $this->livePost(['category_id' => $topic->id]);

        $page->update(['slug' => 'refund-policy']);
        $topic->update(['slug' => 'gyms']);

        $this->get('/refunds')->assertRedirect('/refund-policy');
        $this->get('/blog/category/gym')->assertRedirect('/blog/category/gyms');
        $this->assertSame(2, Redirect::count());
    }

    public function test_seo_screens_open_for_admins_only(): void
    {
        $this->livePost();
        $urls = ['/admin/seo', '/admin/seo/check', '/admin/seo/missing', '/admin/seo/page/home', '/admin/seo/page/blog.index', '/admin/seo/page/post:'.Post::sole()->id, '/admin/seo/settings/tracking', '/admin/seo/settings/google', '/admin/seo/settings/business', '/admin/settings', '/admin/redirects'];

        $this->actingAs($this->admin());
        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin/seo/page/post:999')->assertNotFound();
        $this->get('/admin/seo/settings/nope')->assertNotFound();

        $this->actingAs(User::factory()->create(['role' => User::ROLE_EDITOR]));
        foreach ($urls as $url) {
            $this->get($url)->assertForbidden();
        }
    }
}
