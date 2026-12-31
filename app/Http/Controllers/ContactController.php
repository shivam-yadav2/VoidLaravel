<?php

namespace App\Http\Controllers;

use App\Mail\LeadThanks;
use App\Mail\NewLeadReceived;
use App\Models\Lead;
use App\Rules\Recaptcha;
use App\Support\Copy;
use App\Support\SiteConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    /**
     * Store an inbound enquiry from the public contact form.
     */
    public function store(Request $request, SiteConfig $site, Copy $copy): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s.]{8,}$/'],
            'kind' => ['nullable', Rule::in(Lead::KINDS)],
            'company' => ['nullable', 'string', 'max:150'],
            'budget' => ['nullable', Rule::in(Lead::BUDGETS)],
            'brief' => ['required', 'string', 'max:5000'],
            // Keys of the parts picked on the Services page.
            'parts' => ['nullable', 'string', 'max:100'],
            // Honeypot: bots fill every field, humans never see this one.
            'website' => ['prohibited'],
        ];

        // Only required when an admin has actually configured reCAPTCHA at
        // Settings > Integrations — otherwise the form has no widget to fill in.
        if ($site->recaptcha_site_key && $site->recaptcha_secret_key) {
            $rules['g-recaptcha-response'] = ['required', new Recaptcha];
        }

        $validated = $request->validate($rules, ['phone.regex' => 'Please check the phone number.']);
        $parts = array_intersect_key(array_column($copy->list('services'), 'title', 'key'), array_flip(explode(',', $validated['parts'] ?? '')));
        if ($parts) {
            $validated['brief'] .= "\n\nPicked on the Services page: ".implode(', ', $parts).'.';
        }
        unset($validated['g-recaptcha-response'], $validated['parts']);

        $lead = Lead::create([
            ...$validated,
            'status' => Lead::STATUS_NEW,
            'source_page' => $request->session()->get('visit.last'),
            'came_from' => $request->session()->get('visit.from'),
            'ip_address' => $request->ip(),
        ]);

        // After the response, so a slow mail server never keeps the visitor waiting.
        defer(function () use ($lead, $site) {
            $this->notifyTeam($lead, $site);
            $this->thankVisitor($lead, $site);
        });

        return redirect()
            ->route('contact')
            ->with('contact_success', $lead->kind ?: 'Enquiry');
    }

    private function notifyTeam(Lead $lead, SiteConfig $site): void
    {
        if ($to = $site->lead_notification_email ?: $site->contact_email) {
            $this->send($to, new NewLeadReceived($lead), $lead);
        }
    }

    /**
     * The optional "we got your message" email. At most one a day per address,
     * so the form can't be used to flood somebody else's inbox.
     */
    private function thankVisitor(Lead $lead, SiteConfig $site): void
    {
        if (! $site->lead_auto_reply || ! Cache::add('lead-thanks:'.sha1(mb_strtolower($lead->email)), true, now()->addDay())) {
            return;
        }

        $this->send($lead->email, new LeadThanks($site->lead_auto_reply_subject, $site->lead_auto_reply_text, $site->contact_email), $lead);
    }

    /** The lead is already saved, so a mail failure is logged, never shown to the visitor. */
    private function send(string $to, Mailable $mail, Lead $lead): void
    {
        try {
            Mail::to($to)->send($mail);
        } catch (\Throwable $e) {
            Log::error('Lead email failed.', ['lead_id' => $lead->id, 'mail' => $mail::class, 'error' => $e->getMessage()]);
        }
    }
}
