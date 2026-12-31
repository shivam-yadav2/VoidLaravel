<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Seo;
use App\Support\SiteConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** The settings screens. config/site.php says which group of fields is on which one. */
class SettingController extends Controller
{
    public const SCREENS = [
        'settings' => ['Site settings', 'Contact details, emails, quotations and social links.'],
        'tracking' => ['Tracking', 'Tag Manager, Analytics and other code for the whole site. One page can differ: open it under SEO, Pages.'],
        'google' => ['Google and robots', 'Prove to search engines that the site is yours, and tell crawlers where they may go.'],
        'business' => ['Business details', 'Printed on every page as structured data, so Google and AI search know who you are, where you are and when you are open.'],
    ];

    public function edit(SiteConfig $site, string $screen = 'settings'): View
    {
        return view('admin.settings', [
            'screen' => $screen,
            'heading' => self::SCREENS[$screen][0],
            'intro' => self::SCREENS[$screen][1],
            'groups' => self::groups($screen),
            'site' => $site,
            'mailer' => config('mail.default'),
        ]);
    }

    /** Sends a test email to the address new leads go to, and shows the mail server's own error if it fails. */
    public function testMail(SiteConfig $site): RedirectResponse
    {
        $to = $site->lead_notification_email ?: $site->contact_email;

        try {
            Mail::raw('This is a test from the website admin. New leads will arrive at this address.', fn ($mail) => $mail->to($to)->subject('Test email from the website'));
        } catch (\Throwable $e) {
            return back()->with('admin_error', 'The mail server refused: '.str($e->getMessage())->limit(300));
        }

        return back()->with('admin_success', "Test email sent to {$to}. Check the spam folder too.");
    }

    public function update(Request $request, string $screen = 'settings'): RedirectResponse
    {
        // Build validation rules straight from the declared field types so the
        // form and its rules can never drift apart.
        $rules = [];
        foreach (self::groups($screen) as $group) {
            foreach ($group['fields'] as $key => $field) {
                $rules[$key] = match ($field['type']) {
                    'email' => ['nullable', 'email', 'max:190'],
                    'url' => ['nullable', 'url', 'max:255'],
                    'toggle' => ['nullable', 'boolean'],
                    'textarea' => ['nullable', 'string', 'max:5000'],
                    'code' => ['nullable', 'string', 'max:20000'],
                    'select' => ['required', Rule::in(array_keys($field['options']))],
                    default => ['nullable', 'string', 'max:1000'],
                };
            }
        }

        $validated = $request->validate($rules);

        // The whole Google snippet may be pasted; only the container IDs are kept.
        if (filled($validated['gtm_id'] ?? null)) {
            $validated['gtm_id'] = implode(', ', Seo::gtmIds($validated['gtm_id']))
                ?: throw ValidationException::withMessages(['gtm_id' => 'A Tag Manager ID looks like GTM-ABC1234. Copy it from the top of your container.']);
        }

        Setting::setMany($validated);

        return back()->with('admin_success', 'Settings saved.');
    }

    /** @return array<string, array<string, mixed>> */
    private static function groups(string $screen): array
    {
        return array_filter(config('site.groups'), fn ($group) => $group['screen'] === $screen);
    }
}
