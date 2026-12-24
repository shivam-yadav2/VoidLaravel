<?php

namespace Tests\Feature;

use App\Mail\LeadThanks;
use App\Mail\NewLeadReceived;
use App\Models\Lead;
use App\Models\Media;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUpgradesTest extends TestCase
{
    use RefreshDatabase;

    private function editor(): User
    {
        return User::factory()->create(['role' => User::ROLE_EDITOR]);
    }

    private function lead(array $attrs = []): Lead
    {
        return Lead::create(['name' => 'Asha', 'email' => 'asha@example.com', 'brief' => 'A site for my shop.', 'status' => 'new', ...$attrs]);
    }

    // --- Website text ----------------------------------------------------

    public function test_website_text_is_edited_and_an_empty_field_brings_the_original_back(): void
    {
        $this->seed(ProductSeeder::class);
        $editor = $this->editor();

        $this->actingAs($editor)->put('/admin/text/home', ['copy' => [
            'home_title' => 'We build <shops> online.', 'stages_0_title' => 'First we talk',
        ]])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('We build <shops> online.')->assertSee('First we talk')->assertDontSee('Websites people walk into.')
            ->assertSee('Walk down the lane');

        $this->actingAs($editor)->put('/admin/text/services', ['copy' => ['layers_1_points' => "One\r\n\r\nTwo", 'home_title' => 'Not from this tab']]);
        $this->get('/services')->assertSee('<li>One</li><li>Two</li>', false)->assertSee('First we talk');
        $this->get('/')->assertSee('We build <shops> online.');

        $this->actingAs($editor)->put('/admin/text/solaros', ['copy' => ['solaros_faq' => 'Is it fast? | Yes.']]);
        $this->get('/products/solaros')->assertSee('<summary>Is it fast?</summary><p>Yes.</p>', false);

        $this->actingAs($editor)->put('/admin/text/home', ['copy' => ['home_title' => '']]);
        $this->get('/')->assertSee('Websites people walk into.')->assertSee('Discovery and scope');
    }

    public function test_every_text_tab_opens_and_unknown_ones_404(): void
    {
        $this->actingAs($this->editor());

        foreach (array_keys(config('copy')) as $tab) {
            $this->get("/admin/text/{$tab}")->assertOk();
        }
        $this->get('/admin/text/nope')->assertNotFound();
    }

    // --- Leads -----------------------------------------------------------

    public function test_a_lead_moves_through_stages_with_notes_and_a_next_call(): void
    {
        $lead = $this->lead();
        $editor = $this->editor();
        $url = "/admin/leads/{$lead->id}";

        $this->actingAs($editor)->patch($url, ['status' => 'quoted'])->assertSessionHasNoErrors();
        $this->actingAs($editor)->patch($url, ['phone' => '098765 43210', 'next_call_on' => Lead::today()])->assertSessionHasNoErrors();
        $this->actingAs($editor)->post("{$url}/notes", ['body' => 'Wants it before Diwali.'])->assertSessionHasNoErrors();

        $lead->refresh();
        $this->assertSame('quoted', $lead->status);
        $this->assertTrue($lead->isCallDue());
        $this->assertStringStartsWith('https://wa.me/919876543210?text=', $lead->whatsappUrl());
        $this->actingAs($editor)->get($url)
            ->assertSee('Moved to Quote sent')->assertSee('Wants it before Diwali.')->assertSee('This call is due.')
            ->assertSee('https://wa.me/919876543210', false);
        $this->actingAs($editor)->get('/admin/leads?status=due')->assertSee('Asha');
        $this->actingAs($editor)->get('/admin')->assertSee('Call today');

        // Won: nobody left to call.
        $this->actingAs($editor)->patch($url, ['status' => 'won']);
        $this->assertSame(0, Lead::callDue()->count());

        $this->actingAs($editor)->patch($url, ['status' => 'maybe'])->assertSessionHasErrors('status');
        $this->actingAs($editor)->patch($url, ['phone' => 'javascript:alert(1)'])->assertSessionHasErrors('phone');

        // A note can only be deleted through its own lead.
        $note = $lead->notes()->where('is_event', false)->first();
        $this->actingAs($editor)->delete("/admin/leads/{$this->lead()->id}/notes/{$note->id}")->assertNotFound();
        $this->actingAs($editor)->delete("{$url}/notes/{$note->id}");
        $this->assertModelMissing($note);
    }

    public function test_phone_numbers_become_whatsapp_links(): void
    {
        $this->assertSame('14155552671', $this->lead(['phone' => '+1 (415) 555-2671'])->phoneDigits());
        $this->assertSame('919876543210', $this->lead(['phone' => '+91 98765 43210'])->phoneDigits());
        $this->assertSame('919876543210', $this->lead(['phone' => '9876543210'])->phoneDigits());
        $this->assertNull($this->lead()->whatsappUrl());
    }

    // --- Emails ----------------------------------------------------------

    public function test_the_automatic_reply_is_off_until_switched_on_and_goes_once_a_day(): void
    {
        Mail::fake();
        $form = ['name' => 'Buy pills at spam.example', 'email' => 'ravi@example.com', 'phone' => '98765 43210', 'brief' => 'Hello'];

        $this->post('/contact', $form)->assertSessionHasNoErrors();
        Mail::assertSent(NewLeadReceived::class, 1);
        Mail::assertNotSent(LeadThanks::class);
        $this->assertSame('98765 43210', Lead::first()->phone);

        Setting::setMany(['lead_auto_reply' => '1']);
        $this->post('/contact', $form);
        $this->post('/contact', [...$form, 'email' => 'RAVI@example.com']);
        Mail::assertSent(NewLeadReceived::class, 3);
        Mail::assertSent(LeadThanks::class, 1);
        Mail::assertSent(LeadThanks::class, function (LeadThanks $mail) {
            $mail->assertDontSeeInText('pills');
            $mail->assertSeeInText('Your message has reached us');

            return $mail->hasTo('ravi@example.com');
        });
    }

    public function test_only_admins_send_a_test_email(): void
    {
        $this->actingAs($this->editor())->post('/admin/settings/test-mail')->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]))->post('/admin/settings/test-mail')->assertSessionHas('admin_success');
    }

    // --- Pictures --------------------------------------------------------

    public function test_uploaded_photos_become_small_webp_files(): void
    {
        Storage::fake('public');

        // A noisy photo, so the size is realistic.
        $photo = imagecreatetruecolor(3000, 2000);
        for ($i = 0; $i < 6000; $i++) {
            imagefilledellipse($photo, mt_rand(0, 3000), mt_rand(0, 2000), 60, 60, mt_rand(0, 0xFFFFFF));
        }
        $file = tempnam(sys_get_temp_dir(), 'img');
        imagejpeg($photo, $file, 95);
        $before = filesize($file);

        $this->actingAs($this->editor())->post('/admin/media', ['files' => [
            new UploadedFile($file, 'shop.jpg', 'image/jpeg', null, true),
            UploadedFile::fake()->image('moving.gif', 50, 50),
        ]])->assertSessionHasNoErrors();

        [$jpg, $gif] = Media::orderBy('id')->get()->all();
        $this->assertStringEndsWith('.webp', $jpg->path);
        $this->assertSame('image/webp', $jpg->mime_type);
        $this->assertLessThan($before / 2, $jpg->size);
        $this->assertSame([2000, 1333], array_slice(getimagesizefromstring(Storage::disk('public')->get($jpg->path)), 0, 2));
        $this->assertStringEndsWith('.gif', $gif->path);
    }

    public function test_a_transparent_png_stays_transparent(): void
    {
        Storage::fake('public');
        $image = imagecreatetruecolor(400, 400);
        imagesavealpha($image, true);
        imagefill($image, 0, 0, imagecolorallocatealpha($image, 0, 0, 0, 127));
        imagefilledrectangle($image, 100, 100, 300, 300, imagecolorallocate($image, 182, 255, 46));
        $file = tempnam(sys_get_temp_dir(), 'img');
        imagepng($image, $file, 0);

        $this->actingAs($this->editor())->post('/admin/media', ['files' => [new UploadedFile($file, 'logo.png', 'image/png', null, true)]]);

        $stored = imagecreatefromstring(Storage::disk('public')->get(Media::first()->path));
        $this->assertStringEndsWith('.webp', Media::first()->path);
        $this->assertSame(127, imagecolorsforindex($stored, imagecolorat($stored, 5, 5))['alpha']);
        $this->assertSame(0, imagecolorsforindex($stored, imagecolorat($stored, 200, 200))['alpha']);
    }
}
