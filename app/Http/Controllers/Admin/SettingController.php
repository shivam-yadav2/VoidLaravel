<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\SiteConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(SiteConfig $site): View
    {
        return view('admin.settings', [
            'groups' => config('site.groups'),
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

    public function update(Request $request): RedirectResponse
    {
        $groups = config('site.groups');

        // Build validation rules straight from the declared field types so the
        // form and its rules can never drift apart.
        $rules = [];
        foreach ($groups as $group) {
            foreach ($group['fields'] as $key => $field) {
                $rules[$key] = match ($field['type']) {
                    'email' => ['nullable', 'email', 'max:190'],
                    'url' => ['nullable', 'url', 'max:255'],
                    'toggle' => ['nullable', 'boolean'],
                    'textarea' => ['nullable', 'string', 'max:5000'],
                    default => ['nullable', 'string', 'max:255'],
                };
            }
        }

        $validated = $request->validate($rules);

        Setting::setMany($validated);

        return back()->with('admin_success', 'Settings saved.');
    }
}
