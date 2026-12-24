<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Quote;
use App\Support\QuotePdf;
use App\Support\SiteConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuoteController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $counts = Quote::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.quotes.index', [
            'quotes' => Quote::when(array_key_exists((string) $status, Quote::STATUSES), fn ($q) => $q->where('status', $status))
                ->latest()->latest('id')->paginate(20)->withQueryString(),
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    /** Starts from a lead when it is opened from one. */
    public function create(Request $request, SiteConfig $site): View
    {
        $lead = Lead::find($request->query('lead'));

        return view('admin.quotes.form', ['quote' => new Quote([
            'lead_id' => $lead?->id,
            'client_name' => $lead?->name,
            'client_company' => $lead?->company,
            'client_email' => $lead?->email,
            'client_phone' => $lead?->phone,
            'title' => $lead?->kind,
            'items' => [['title' => '', 'detail' => '', 'qty' => 1, 'rate' => null]],
            'gst_rate' => (float) $site->quote_gst_rate,
            'terms' => $site->quote_terms,
            'valid_until' => now()->displayTz()->addDays(15),
        ])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $quote = Quote::create([...$this->validated($request), 'user_id' => $request->user()->id]);

        return redirect()->route('admin.quotes.edit', $quote)->with('admin_success', "Quotation {$quote->number} is ready to send.");
    }

    public function edit(Quote $quote): View
    {
        return view('admin.quotes.form', ['quote' => $quote]);
    }

    public function update(Request $request, Quote $quote): RedirectResponse
    {
        $quote->update($this->validated($request));

        return back()->with('admin_success', 'Quotation saved.');
    }

    /** Sending or closing a quotation also moves its lead along. */
    public function status(Request $request, Quote $quote): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Quote::STATUSES))]]);

        if ($data['status'] !== $quote->status) {
            $quote->status = $data['status'];
            if ($quote->status === Quote::SENT) {
                $quote->sent_at = now();
            }
            $quote->save();
            $this->moveLead($request, $quote);
        }

        return back()->with('admin_success', "Quotation marked as {$quote->status}.");
    }

    public function pdf(Quote $quote): Response
    {
        return QuotePdf::response($quote, download: true);
    }

    public function destroy(Quote $quote): RedirectResponse
    {
        $quote->delete();

        return redirect()->route('admin.quotes.index')->with('admin_success', 'Quotation deleted.');
    }

    private function moveLead(Request $request, Quote $quote): void
    {
        if (! $quote->lead || $quote->status === Quote::DRAFT) {
            return;
        }

        $lead = $quote->lead;
        $lead->notes()->create([
            'body' => "Quotation {$quote->number} {$quote->status}, ".Quote::inr($quote->total()),
            'user_id' => $request->user()->id,
            'is_event' => true,
        ]);

        // A declined quotation can be followed by a better one, so the lead stays open.
        if ($quote->status === Quote::ACCEPTED) {
            $lead->update(['status' => Lead::STATUS_WON]);
        } elseif ($quote->status === Quote::SENT && in_array($lead->status, Lead::OPEN, true)) {
            $lead->update(['status' => Lead::STATUS_QUOTED]);
        }
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'lead_id' => ['nullable', 'integer', Rule::exists('leads', 'id')],
            'client_name' => ['required', 'string', 'max:120'],
            'client_company' => ['nullable', 'string', 'max:150'],
            'client_email' => ['nullable', 'email', 'max:190'],
            'client_phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s.]{8,}$/'],
            'client_gstin' => ['nullable', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:160'],
            'items' => ['required', 'array', 'min:1', 'max:40'],
            'items.*.title' => ['required', 'string', 'max:160'],
            'items.*.detail' => ['nullable', 'string', 'max:600'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01', 'max:9999'],
            'items.*.rate' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'discount' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'gst_rate' => ['required', 'numeric', 'min:0', 'max:28'],
            'terms' => ['nullable', 'string', 'max:3000'],
            'valid_until' => ['nullable', 'date_format:Y-m-d'],
        ], ['client_phone.regex' => 'Enter a phone number, e.g. 98765 43210.'], [
            'items.*.title' => 'item name',
            'items.*.qty' => 'quantity',
            'items.*.rate' => 'rate',
        ]);

        return [
            ...$data,
            'discount' => $data['discount'] ?? 0,
            'items' => array_map(fn (array $item) => [
                'title' => $item['title'],
                'detail' => $item['detail'] ?? '',
                'qty' => (float) $item['qty'],
                'rate' => (float) $item['rate'],
            ], array_values($data['items'])),
        ];
    }
}
