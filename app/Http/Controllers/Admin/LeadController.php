<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Support\Like;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $leads = $this->filtered($request)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.leads.index', [
            'leads' => $leads,
            'status' => $request->query('status'),
            'q' => $request->query('q'),
            'counts' => [
                'all' => Lead::count(),
                'due' => Lead::callDue()->count(),
                'unread' => Lead::whereNull('read_at')->count(),
                ...array_map(
                    fn (string $stage) => Lead::where('status', $stage)->count(),
                    array_combine(array_keys(Lead::STAGES), array_keys(Lead::STAGES))
                ),
            ],
        ]);
    }

    /**
     * Streams a CSV rather than building it in memory, so an export doesn't
     * balloon memory usage as the leads table grows. Honors the same
     * status/search filters as the index, so exporting from a filtered view
     * exports just that filter.
     */
    public function export(Request $request): StreamedResponse
    {
        $leads = $this->filtered($request)->latest()->cursor();

        $filename = 'leads-'.now()->displayTz()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($leads) {
            $out = fopen('php://output', 'w');

            // UTF-8 byte-order mark: without it Excel reads the file as
            // Windows-1252 and mangles "₹", "–" and any non-Latin name.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Name', 'Email', 'Phone', 'Company', 'Looking for', 'Budget', 'Brief', 'Stage', 'Next call', 'Notes', 'Came from', 'Page before the form', 'Received At (IST)']);

            foreach ($leads as $lead) {
                fputcsv($out, array_map([self::class, 'csvSafe'], [
                    $lead->name,
                    $lead->email,
                    $lead->phone,
                    $lead->company,
                    $lead->kind,
                    $lead->budget,
                    $lead->brief,
                    $lead->stageName(),
                    $lead->next_call_on?->toDateString(),
                    $lead->notes()->where('is_event', false)->pluck('body')->implode("\n"),
                    $lead->came_from,
                    $lead->source_page,
                    $lead->created_at->displayTz()->format('Y-m-d H:i'),
                ]));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Every text field here comes from the public contact form. A value
     * starting with = + - @ (or a tab/CR) is executed as a formula when the
     * CSV is opened in Excel/Sheets ("CSV injection"), so prefix it with an
     * apostrophe to force it to be read as plain text.
     */
    public static function csvSafe(?string $value): ?string
    {
        if ($value !== null && $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }

    private function filtered(Request $request): Builder
    {
        $status = $request->query('status');
        $term = trim((string) $request->query('q'));

        return Lead::query()
            ->when(array_key_exists((string) $status, Lead::STAGES), fn ($q) => $q->where('status', $status))
            ->when($status === 'due', fn ($q) => $q->callDue())
            ->when($term !== '', function ($q) use ($term) {
                $q->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', Like::contains($term))
                        ->orWhere('email', 'like', Like::contains($term))
                        ->orWhere('phone', 'like', Like::contains($term))
                        ->orWhere('company', 'like', Like::contains($term));
                });
            });
    }

    public function show(Lead $lead): View
    {
        if ($lead->isUnread()) {
            $lead->forceFill(['read_at' => now()])->save();
        }

        return view('admin.leads.show', ['lead' => $lead->load('notes.user', 'quotes')]);
    }

    /** Each card on the lead's page saves only its own fields. */
    public function update(Request $request, Lead $lead): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', 'required', Rule::in(array_keys(Lead::STAGES))],
            'phone' => ['sometimes', 'nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s.]{8,}$/'],
            'next_call_on' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ], ['phone.regex' => 'Enter a phone number, e.g. 98765 43210.']);

        $lead->fill($data);

        if ($lead->isDirty('status')) {
            $this->log($request, $lead, 'Moved to '.$lead->stageName());
        }
        if ($lead->isDirty('next_call_on')) {
            $this->log($request, $lead, $lead->next_call_on ? 'Next call set for '.$lead->next_call_on->format('d M Y') : 'Next call cleared');
        }

        $lead->save();

        return back()->with('admin_success', 'Lead saved.');
    }

    public function storeNote(Request $request, Lead $lead): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:3000']]);

        $lead->notes()->create([...$data, 'user_id' => $request->user()->id]);

        return back()->with('admin_success', 'Note added.');
    }

    public function destroyNote(Lead $lead, LeadNote $note): RedirectResponse
    {
        $note->delete();

        return back()->with('admin_success', 'Note deleted.');
    }

    private function log(Request $request, Lead $lead, string $body): void
    {
        $lead->notes()->create(['body' => $body, 'user_id' => $request->user()->id, 'is_event' => true]);
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return redirect()
            ->route('admin.leads.index')
            ->with('admin_success', 'Lead deleted.');
    }
}
