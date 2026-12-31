<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Page;
use App\Models\Post;
use App\Models\Quote;
use App\Models\Setting;
use App\Models\User;
use App\Models\Work;
use Database\Seeders\WorkSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QuotesReportTest extends TestCase
{
    use RefreshDatabase;

    private function editor(): User
    {
        return User::factory()->create(['role' => User::ROLE_EDITOR]);
    }

    // --- Visitors can’t open this page ---------------------------------------------------

    public function test_staff_preview_drafts_and_visitors_get_a_404(): void
    {
        $this->seed(WorkSeeder::class);
        Setting::setMany(['show_work' => '1']);
        Work::where('slug', 'phera')->update(['is_published' => false]);
        $post = Post::create(['title' => 'Half written', 'slug' => 'half', 'content' => '<p>x</p>', 'status' => Post::STATUS_DRAFT]);
        Page::create(['slug' => 'soon', 'title' => 'Soon', 'content' => 'x', 'is_published' => false]);
        $urls = ['/work/phera', '/blog/half', '/soon'];

        foreach ($urls as $url) {
            $this->get($url)->assertNotFound();
        }

        $this->actingAs($this->editor());
        foreach ($urls as $url) {
            $this->get($url)->assertOk()->assertSee('Visitors can’t open this page')->assertSee('noindex', false);
        }
        $this->get('/work/makhan')->assertOk()->assertDontSee('Visitors can’t open this page');
        $this->assertSame(0, (int) $post->fresh()->views);
    }

    public function test_the_only_project_can_be_previewed(): void
    {
        Work::create(['name' => 'One', 'slug' => 'one', 'trade' => 'Shop', 'line' => 'x', 'is_published' => false]);

        $this->actingAs($this->editor())->get('/work/one')->assertOk();
    }

    // --- Quotations ------------------------------------------------------

    private function quoteData(array $more = []): array
    {
        return [
            'client_name' => 'Asha', 'client_phone' => '98765 43210', 'title' => 'Website',
            'items' => [
                5 => ['title' => 'Design', 'detail' => "Home\nContact", 'qty' => '1', 'rate' => '100000'],
                9 => ['title' => 'Pages', 'detail' => '', 'qty' => '3', 'rate' => '1000.50'],
            ],
            'discount' => '3001.50', 'gst_rate' => '18', 'terms' => 'Half to start.', 'valid_until' => '2027-01-15',
            ...$more,
        ];
    }

    public function test_a_quotation_is_made_from_a_lead_sent_and_accepted(): void
    {
        $lead = Lead::create(['name' => 'Asha', 'email' => 'asha@example.com', 'brief' => 'x', 'status' => 'new', 'phone' => '98765 43210']);
        $this->actingAs($this->editor())->get("/admin/quotes/create?lead={$lead->id}")->assertOk()->assertSee('value="Asha"', false);

        $this->post('/admin/quotes', $this->quoteData(['lead_id' => $lead->id]))->assertSessionHasNoErrors();
        $quote = Quote::sole();

        $this->assertStringEndsWith('-001', $quote->number);
        $this->assertSame(103001.5, $quote->subtotal());
        $this->assertSame(18000.0, $quote->gst());
        $this->assertSame(118000.0, $quote->total());
        $this->assertStringStartsWith('https://wa.me/919876543210?text=', $quote->whatsappUrl());
        $this->assertStringContainsString(rawurlencode($quote->url()), $quote->whatsappUrl());

        $this->patch("/admin/quotes/{$quote->id}/status", ['status' => 'sent']);
        $this->assertSame('quoted', $lead->fresh()->status);
        $this->patch("/admin/quotes/{$quote->id}/status", ['status' => 'accepted']);
        $this->assertSame('won', $lead->fresh()->status);
        $this->get("/admin/leads/{$lead->id}")->assertSee("Quotation {$quote->number} accepted, ₹1,18,000");
        $this->get('/admin/quotes')->assertSee('₹1,18,000');
        $this->get("/admin/quotes/{$quote->id}/edit")->assertOk();

        $this->post('/admin/quotes', $this->quoteData());
        $this->assertStringEndsWith('-002', Quote::latest('id')->first()->number);
    }

    public function test_the_client_opens_the_pdf_by_its_private_link(): void
    {
        $this->actingAs($this->editor())->post('/admin/quotes', $this->quoteData());
        $quote = Quote::sole();

        // Opening it ourselves doesn't count.
        $this->get($quote->url())->assertOk();
        $this->assertNull($quote->fresh()->viewed_at);
        auth()->logout();

        $response = $this->get($quote->url())->assertOk()->assertHeader('Content-Type', 'application/pdf')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->assertNotNull($quote->fresh()->viewed_at);

        $this->get('/quote/wrong')->assertNotFound();
        $this->get("/admin/quotes/{$quote->id}/pdf")->assertRedirect('/admin/login');
    }

    public function test_quotation_errors_and_rupees(): void
    {
        $this->actingAs($this->editor());
        $this->post('/admin/quotes', $this->quoteData(['items' => []]))->assertSessionHasErrors('items');
        $this->post('/admin/quotes', $this->quoteData(['items' => [['title' => '', 'qty' => 0, 'rate' => -1]]]))
            ->assertSessionHasErrors(['items.0.title', 'items.0.qty', 'items.0.rate']);

        $this->assertSame('₹999', Quote::inr(999));
        $this->assertSame('₹1,00,000', Quote::inr(100000));
        $this->assertSame('-₹12,34,567.50', Quote::inr(-1234567.5));
    }

    // --- Report ----------------------------------------------------------

    private function browse(string $url, array $headers = [])
    {
        return $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Linux; Android 15) Chrome/140', ...$headers])->get($url);
    }

    private function views(): array
    {
        return DB::table('page_views')->orderBy('kind')->orderBy('name')->pluck('views', 'name')->map(fn ($n) => (int) $n)->all();
    }

    public function test_visits_are_counted_and_a_lead_remembers_where_it_came_from(): void
    {
        $this->seed(WorkSeeder::class);
        Setting::setMany(['show_work' => '1']);

        $this->browse('/work/phera', ['Referer' => 'https://l.instagram.com/x'])->assertOk();
        $this->browse('/work/phera');
        $this->browse('/nothing-here')->assertNotFound();
        $this->browse('/contact');
        $this->assertSame(['/contact' => 1, '/work/phera' => 1, 'Instagram' => 1], $this->views());

        $this->post('/contact', ['name' => 'Ravi', 'email' => 'ravi@example.com', 'brief' => 'Hello'])->assertSessionHasNoErrors();
        $lead = Lead::sole();
        $this->assertSame(['/work/phera', 'Instagram'], [$lead->source_page, $lead->came_from]);

        // A second visitor the same day adds to the same rows.
        $this->flushSession();
        $this->flushHeaders();
        $this->browse('/work/phera');
        $this->assertSame(['/contact' => 1, '/work/phera' => 2, 'Direct or typed in' => 1, 'Instagram' => 1], $this->views());

        $this->actingAs($this->editor())->get('/admin/report?days=7')->assertOk()
            ->assertSeeInOrder(['Visits', '2', 'Leads', '1'])->assertSeeInOrder(['Most viewed projects', 'Phera', '2'])->assertSee('Instagram');
        $this->get("/admin/leads/{$lead->id}")->assertSee('Instagram');
    }

    public function test_bots_and_staff_are_not_counted(): void
    {
        $this->browse('/', ['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1)'])->assertOk();
        $this->actingAs($this->editor());
        $this->browse('/')->assertOk();

        $this->assertSame([], $this->views());
        $this->get('/admin/report')->assertOk()->assertSee('No visits counted yet');
    }
}
