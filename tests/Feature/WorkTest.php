<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Lead;
use App\Models\User;
use App\Models\Work;
use App\Models\WorkMedia;
use Database\Seeders\HomepageContentSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\WorkSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkTest extends TestCase
{
    use RefreshDatabase;

    private function lane(): array
    {
        preg_match('#<script type="application/json" id="lane-data">(.*?)</script>#s', $this->get('/')->assertOk()->getContent(), $m);

        return json_decode($m[1], true, flags: JSON_THROW_ON_ERROR);
    }

    private function editor(): User
    {
        return User::factory()->create(['role' => User::ROLE_EDITOR]);
    }

    private function payload(array $attrs = []): array
    {
        return [
            'name' => 'Ravi Sweets', 'trade' => 'Mithai shop', 'line' => 'A box that fills itself.',
            'color' => '#ffc21a', 'ink' => '#161a4d', 'font' => 'Bungee', 'is_published' => 1, ...$attrs,
        ];
    }

    public function test_seeder_adds_the_seven_projects_once_and_every_file_exists(): void
    {
        $this->seed(WorkSeeder::class);
        $this->seed(WorkSeeder::class);

        $this->assertSame(7, Work::published()->count());

        $files = [...Work::pluck('poster'), ...Work::pluck('video'), ...WorkMedia::pluck('path'), ...WorkMedia::pluck('poster')];
        foreach (Work::pluck('video') as $video) {
            array_push($files, str_replace('.mp4', '_m.mp4', $video), str_replace('.mp4', '_s.mp4', $video));
        }
        foreach (array_filter($files) as $file) {
            $this->assertFileExists(public_path($file));
        }
        foreach (['void', 'empty', ...array_keys(config('lane.shops'))] as $shop) {
            foreach (['.bin', '_day.webp', '_day_s.webp', '_night.webp', '_night_s.webp', '_gday.webp', '_gnight.webp'] as $end) {
                $this->assertFileExists(public_path("site/shops/{$shop}{$end}"));
            }
        }
    }

    public function test_the_lane_follows_the_published_projects(): void
    {
        // Nothing to show yet: our own shop and the empty one still stand.
        $this->assertSame(['void', 'empty'], array_column($this->lane()['shops'], 'shop'));

        $this->seed(WorkSeeder::class);
        $lane = $this->lane();
        $this->assertSame(['void', 'bridal', 'cake', 'jewel', 'resto', 'tooth', 'salon', 'perf', 'empty'], array_column($lane['shops'], 'shop'));
        $this->assertSame(config('lane.hours'), array_column($lane['shops'], 'hour'));
        // On a phone every shop is a slide: ours, one per project, the empty one.
        $this->assertSame(count($lane['shops']) - 2, substr_count($this->get('/')->getContent(), 'data-stop='));
        $this->assertSame(route('work.show', 'phera'), $lane['shops'][1]['url']);
        $this->assertStringEndsWith('/site/video/bridal_m.mp4', $lane['shops'][1]['video']);

        Work::where('slug', 'makhan')->update(['is_published' => false]);
        Work::where('slug', 'phera')->update(['sort_order' => 50]);
        $shops = array_column($this->lane()['shops'], 'shop');
        $this->assertNotContains('cake', $shops);
        $this->assertSame('bridal', $shops[7 - 1]);
    }

    public function test_work_pages_show_projects_and_drafts_404(): void
    {
        $this->seed([WorkSeeder::class, ProductSeeder::class]);

        $this->get('/work')->assertOk()
            ->assertSee('Seven sites, seven trades.')->assertSee('SolarOS is live and in use.')
            ->assertSee('href="'.route('work.show', 'dantkatha').'"', false);

        $this->get('/work/dantkatha')->assertOk()
            ->assertSee('दंतकथा')
            ->assertSee('is a sample brand')
            ->assertSee('What a visitor can do')
            ->assertDontSee('Open the site')
            ->assertSee('"@type":"CreativeWork"', false);

        // The last project leads back to the first.
        $this->get('/work/seve')->assertSee('class="next" href="'.route('work.show', 'phera').'"', false);

        Work::where('slug', 'dantkatha')->update(['site_url' => 'https://dantkatha.example.com', 'is_concept' => false]);
        $this->get('/work/dantkatha')->assertSee('Open the site')->assertDontSee('is a sample brand');

        Work::where('slug', 'dantkatha')->update(['is_published' => false]);
        $this->get('/work/dantkatha')->assertNotFound();
        $this->get('/sitemap.xml')->assertSee(route('work.show', 'seve'), false)->assertDontSee('dantkatha');
    }

    public function test_editor_manages_a_project_with_its_files(): void
    {
        Storage::fake('public');
        $editor = $this->editor();

        $this->actingAs($editor)->post('/admin/work', $this->payload([
            'highlights' => "Fill it | Pick the sweets.\nSend it",
            'poster_file' => UploadedFile::fake()->image('p.jpg', 1600, 1000),
            'new_images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ]))->assertSessionHasNoErrors();

        $work = Work::with('images')->firstOrFail();
        $this->assertSame('ravi-sweets', $work->slug);
        $this->assertSame([['Fill it', 'Pick the sweets.'], ['Send it', '']], $work->highlightList());
        $this->get('/work/ravi-sweets')->assertOk()->assertSee('Pick the sweets.');
        $this->actingAs($editor)->get("/admin/work/{$work->id}/edit")->assertOk()->assertSee('Ravi Sweets');
        $this->actingAs($editor)->get('/admin/work')->assertOk()->assertSee('/work/ravi-sweets');

        [$first, $second] = $work->images;
        $oldPoster = $work->poster;
        $this->actingAs($editor)->put("/admin/work/{$work->id}", $this->payload([
            'media_label' => [$first->id => 'The box, half full'],
            'remove_media' => [$second->id],
            'poster_file' => UploadedFile::fake()->image('new.jpg'),
        ]))->assertSessionHasNoErrors();

        $work->refresh();
        $this->assertSame(['The box, half full'], $work->images->pluck('label')->all());
        Storage::disk('public')->assertMissing([$second->path, $oldPoster]);
        Storage::disk('public')->assertExists($work->poster);

        $this->actingAs($editor)->delete("/admin/work/{$work->id}");
        $this->assertModelMissing($work);
        Storage::disk('public')->assertMissing([$work->poster, $first->path]);
    }

    public function test_admin_form_refuses_bad_colours_and_taken_shops(): void
    {
        $this->seed(WorkSeeder::class);

        $this->actingAs($this->editor())
            ->post('/admin/work', $this->payload(['color' => 'red;background:url(x)', 'shop' => 'bridal', 'site_url' => 'javascript:alert(1)']))
            ->assertSessionHasErrors(['color', 'shop', 'site_url']);
        $this->actingAs($this->editor())->post('/admin/work', $this->payload(['name' => 'Phera']))->assertSessionHasErrors('slug');
    }

    public function test_contact_form_starts_from_what_the_visitor_chose_and_saves_it(): void
    {
        $this->seed(WorkSeeder::class);

        $this->get('/contact?like=makhan')->assertSee('I want a website like Makhan.');
        $this->get('/contact?company=Ravi&trade=Gym')->assertSee('value="Ravi"', false)->assertSee('A 3D website for my gym.');
        $this->get('/contact?kind=SolarOS+demo')->assertSee('value="SolarOS demo" checked', false);
        $this->get('/contact?company[]=x&like[]=y')->assertOk();

        $lead = ['name' => 'Asha', 'email' => 'asha@example.com', 'brief' => 'An app for my clinic.'];
        $this->post('/contact', [...$lead, 'kind' => 'Mobile app'])->assertSessionHasNoErrors();
        $this->assertSame('Mobile app', Lead::firstOrFail()->kind);
        $this->actingAs($this->editor())->get('/admin/leads/'.Lead::first()->id)->assertSee('Mobile app');

        $this->post('/contact', [...$lead, 'kind' => 'Something odd'])->assertSessionHasErrors('kind');
    }

    public function test_new_seed_content_never_doubles_up_on_edited_faqs(): void
    {
        Faq::create(['question' => 'Our own question?', 'answer' => 'Our own answer.', 'is_active' => true]);

        $this->seed(HomepageContentSeeder::class);

        $this->assertSame(['Our own question?'], Faq::active()->pluck('question')->all());
    }

    public function test_csp_lets_the_3d_models_unpack(): void
    {
        $this->assertStringContainsString("'wasm-unsafe-eval'", $this->get('/')->headers->get('Content-Security-Policy'));
    }
}
