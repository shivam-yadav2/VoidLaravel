@extends('admin.layout')

@section('title', 'Lead · '.$lead->name)

@section('content')
  <a href="{{ route('admin.leads.index') }}" class="adm-back">&larr; Back to leads</a>

  <div class="adm-detail">
    <div class="adm-detail__main">
      <div class="adm-card">
        <div class="adm-detail__head">
          <div>
            <h1>{{ $lead->name }}</h1>
            <p class="adm-muted">
              {{ $lead->created_at->displayTz()->format('d M Y, H:i T') }} · {{ $lead->created_at->diffForHumans() }}
            </p>
          </div>
          <span class="adm-badge adm-badge--{{ $lead->status }}">{{ $lead->stageName() }}</span>
        </div>

        <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="adm-stages">
          @csrf
          @method('PATCH')
          @foreach (\App\Models\Lead::STAGES as $stage => $name)
            <button type="submit" name="status" value="{{ $stage }}" class="adm-stage {{ $lead->status === $stage ? 'is-current' : '' }}" @if ($lead->status === $stage) aria-current="step" @endif>{{ $name }}</button>
          @endforeach
        </form>

        <h2 class="adm-label">Message</h2>
        <p class="adm-brief">{{ $lead->brief }}</p>
      </div>

      <div class="adm-card">
        <h2 class="adm-label">Notes</h2>
        <form method="POST" action="{{ route('admin.leads.notes.store', $lead) }}">
          @csrf
          <div class="adm-field">
            <label for="body">What happened?</label>
            <textarea id="body" name="body" rows="3" maxlength="3000" required placeholder="Spoke for 10 minutes. Wants the site before Diwali.">{{ old('body') }}</textarea>
            @error('body')<span class="adm-field-error">{{ $message }}</span>@enderror
          </div>
          <button type="submit" class="adm-btn adm-btn--primary">Add note</button>
        </form>

        @if ($lead->notes->isNotEmpty())
        <ul class="adm-notes">
          @foreach ($lead->notes as $note)
            <li class="{{ $note->is_event ? 'is-event' : '' }}">
              <p>{{ $note->body }}</p>
              <span class="adm-muted adm-small">
                {{ $note->user?->name ?? 'Removed account' }}, {{ $note->created_at->displayTz()->format('d M Y, H:i') }}
              </span>
              @unless ($note->is_event)
                <form method="POST" action="{{ route('admin.leads.notes.destroy', [$lead, $note]) }}" onsubmit="return confirm('Delete this note?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="adm-link adm-small">Delete</button>
                </form>
              @endunless
            </li>
          @endforeach
        </ul>
        @endif
      </div>
    </div>

    <aside class="adm-detail__side">
      <div class="adm-card">
        <h2 class="adm-label">Reply</h2>
        @if ($lead->whatsappUrl())
          <a href="{{ $lead->whatsappUrl() }}" target="_blank" rel="noopener" class="adm-btn adm-btn--whatsapp adm-btn--block">WhatsApp</a>
          <a href="tel:+{{ $lead->phoneDigits() }}" class="adm-btn adm-btn--block">Call</a>
        @endif
        <a href="mailto:{{ $lead->email }}?subject={{ rawurlencode('Re: your enquiry, '.$site->site_name) }}" class="adm-btn adm-btn--block">Email</a>

        <form method="POST" action="{{ route('admin.leads.update', $lead) }}">
          @csrf
          @method('PATCH')
          <div class="adm-field">
            <label for="phone">Phone or WhatsApp</label>
            <input id="phone" name="phone" type="tel" maxlength="30" value="{{ old('phone', $lead->phone) }}" placeholder="98765 43210" />
            @error('phone')<span class="adm-field-error">{{ $message }}</span>@enderror
          </div>
          <div class="adm-field">
            <label for="next_call_on">Next call</label>
            <input id="next_call_on" name="next_call_on" type="date" value="{{ old('next_call_on', $lead->next_call_on?->toDateString()) }}" />
            @if ($lead->isCallDue())<span class="adm-help adm-due">This call is due.</span>@endif
          </div>
          <button type="submit" class="adm-btn adm-btn--primary adm-btn--block">Save</button>
        </form>
      </div>

      <div class="adm-card">
        <h2 class="adm-label">Quotations</h2>
        @if ($lead->quotes->isNotEmpty())
          <ul class="adm-simple-list" style="margin-bottom: 14px">
            @foreach ($lead->quotes as $quote)
              <li>
                <span><a href="{{ route('admin.quotes.edit', $quote) }}" class="adm-link">{{ $quote->number }}</a><br />{{ \App\Models\Quote::inr($quote->total()) }}</span>
                <span class="adm-badge adm-badge--{{ $quote->status }}">{{ $quote->statusName() }}</span>
              </li>
            @endforeach
          </ul>
        @endif
        <a href="{{ route('admin.quotes.create', ['lead' => $lead]) }}" class="adm-btn adm-btn--block">Make a quotation</a>
      </div>

      <div class="adm-card">
        <h2 class="adm-label">Details</h2>
        <dl class="adm-dl">
          <dt>Email</dt>
          <dd><a href="mailto:{{ $lead->email }}" class="adm-link">{{ $lead->email }}</a></dd>
          <dt>Company</dt>
          <dd>{{ $lead->company ?: '—' }}</dd>
          <dt>Looking for</dt>
          <dd>{{ $lead->kind ?: '—' }}</dd>
          <dt>Budget</dt>
          <dd>{{ $lead->budget ?: '—' }}</dd>
          <dt>Came from</dt>
          <dd>{{ $lead->came_from ?: '—' }}@if ($lead->source_page), by way of <a href="{{ url($lead->source_page) }}" target="_blank" rel="noopener" class="adm-link">{{ $lead->source_page }}</a>@endif</dd>
          <dt>IP</dt>
          <dd class="adm-muted adm-small">{{ $lead->ip_address ?: '—' }}</dd>
        </dl>
        <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" class="adm-danger-form"
              onsubmit="return confirm('Delete this lead and its notes permanently? This cannot be undone.');">
          @csrf
          @method('DELETE')
          <button type="submit" class="adm-btn adm-btn--danger adm-btn--block">Delete lead</button>
        </form>
      </div>
    </aside>
  </div>
@endsection
