<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Lead;
use App\Models\Setting;
use App\Models\User;
use App\Models\Work;
use App\Models\WorkMedia;
use Database\Seeders\HomepageContentSeeder;
use Database\Seeders\WorkSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkTest extends TestCase
{
    use RefreshDatabase;

    private function editor(): User
    {
        return User::factory()->create(['role' => User::ROLE_EDITOR]);
    }

    private function payload(array $attrs = []): array
    {
        return [
            'name' => 'Ravi Sweets', 'trade' => 'Mithai shop', 'line' => 'A box that fills itself.',
            'is_published' => 1, ...$attrs,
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
    }

    public function test_work_pages_show_projects_and_drafts_404(): void
    {
        $this->seed(WorkSeeder::class);

        // Switched off: visitors are asked to book a walkthrough, and Google sees nothing.
        $this->get('/work')->assertRedirect(route('contact', ['kind' => 'See your work']));
        $this->get('/work/seve')->assertRedirect();
        $this->get('/sitemap.xml')->assertDontSee('/work');

        Setting::setMany(['show_work' => '1']);
        $this->get('/work')->assertOk()
            ->assertSee('href="'.route('work.show', 'dantkatha').'"', false);

        $this->get('/work/dantkatha')->assertOk()
            ->assertSee('is a sample brand')
            ->assertSee('What a visitor can do')
            ->assertDontSee('Open the site')
            ->assertSee('"@type":"CreativeWork"', false);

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
        Setting::setMany(['show_work' => '1']);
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

    public function test_admin_form_refuses_script_links_and_taken_addresses(): void
    {
        $this->seed(WorkSeeder::class);

        $this->actingAs($this->editor())
            ->post('/admin/work', $this->payload(['site_url' => 'javascript:alert(1)']))
            ->assertSessionHasErrors(['site_url']);
        $this->actingAs($this->editor())->post('/admin/work', $this->payload(['name' => 'Phera']))->assertSessionHasErrors('slug');
    }

    public function test_contact_form_starts_from_what_the_visitor_chose_and_saves_it(): void
    {
        $this->seed(WorkSeeder::class);

        $this->get('/contact?like=makhan')->assertSee('I want a website like Makhan.');
        $this->get('/contact?parts=web,app,nope')->assertSee('Your pick from Services: Websites, Apps.');
        $this->get('/contact?kind=SolarOS+demo')->assertSee('value="SolarOS demo" checked', false);
        $this->get('/contact?company[]=x&like[]=y')->assertOk();

        $lead = ['name' => 'Asha', 'email' => 'asha@example.com', 'brief' => 'An app for my clinic.'];
        $this->post('/contact', [...$lead, 'kind' => 'Mobile app'])->assertSessionHasNoErrors();
        $this->assertSame('Mobile app', Lead::firstOrFail()->kind);
        $this->actingAs($this->editor())->get('/admin/leads/'.Lead::first()->id)->assertSee('Mobile app');

        $this->post('/contact', [...$lead, 'parts' => 'web,app,<b>']);
        $this->assertStringEndsWith('Picked on the Services page: Websites, Apps.', Lead::latest('id')->first()->brief);

        $this->post('/contact', [...$lead, 'kind' => 'Something odd'])->assertSessionHasErrors('kind');
    }

    public function test_new_seed_content_never_doubles_up_on_edited_faqs(): void
    {
        Faq::create(['question' => 'Our own question?', 'answer' => 'Our own answer.', 'is_active' => true]);

        $this->seed(HomepageContentSeeder::class);

        $this->assertSame(['Our own question?'], Faq::active()->pluck('question')->all());
    }
}
