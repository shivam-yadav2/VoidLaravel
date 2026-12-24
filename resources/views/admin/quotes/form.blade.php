@extends('admin.layout')

@php
  use App\Models\Quote;
  $items = old('items', $quote->items);
@endphp

@section('title', $quote->exists ? $quote->number : 'New quotation')

@section('content')
  <a href="{{ $quote->lead ? route('admin.leads.show', $quote->lead) : route('admin.quotes.index') }}" class="adm-back">&larr; {{ $quote->lead ? 'Back to '.$quote->lead->name : 'Back to quotations' }}</a>

  <div class="adm-page-head">
    <div>
      <h1>{{ $quote->exists ? $quote->number : 'New quotation' }}</h1>
      @if ($quote->exists)
        <p class="adm-muted">
          {{ Quote::inr($quote->total()) }} for {{ $quote->client_name }}.
          @if ($quote->viewed_at) Opened by the client on {{ $quote->viewed_at->displayTz()->format('d M, H:i') }}.
          @elseif ($quote->status === Quote::SENT) Not opened yet. @endif
        </p>
      @endif
    </div>
    @if ($quote->exists)
      <a href="{{ route('admin.quotes.pdf', $quote) }}" class="adm-btn">Download PDF</a>
    @endif
  </div>

  <div class="adm-detail">
    <form method="POST" action="{{ $quote->exists ? route('admin.quotes.update', $quote) : route('admin.quotes.store') }}" class="adm-detail__main" id="quote">
      @csrf
      @if ($quote->exists) @method('PUT') @endif
      <input type="hidden" name="lead_id" value="{{ old('lead_id', $quote->lead_id) }}" />

      <div class="adm-card">
        <h2 class="adm-label">What it is for</h2>
        <div class="adm-field">
          <label for="title">Project</label>
          <input id="title" name="title" type="text" maxlength="160" value="{{ old('title', $quote->title) }}" placeholder="Website for a bridal wear store" required />
        </div>

        <div data-items>
          @foreach ($items as $i => $item)
            @include('admin.quotes.item', ['i' => $i, 'item' => $item])
          @endforeach
        </div>
        <button type="button" class="adm-btn" data-add>Add an item</button>
      </div>

      <div class="adm-card">
        <div class="adm-grid-2">
          <div>
            <div class="adm-field">
              <label for="discount">Discount, ₹</label>
              <input id="discount" name="discount" type="number" min="0" step="any" value="{{ old('discount', $quote->discount ?: '') }}" placeholder="0" />
            </div>
            <div class="adm-field">
              <label for="gst_rate">GST</label>
              <select id="gst_rate" name="gst_rate">
                @foreach (array_unique([...Quote::GST_RATES, $quote->gst_rate]) as $rate)
                  <option value="{{ $rate }}" @selected((float) old('gst_rate', $quote->gst_rate) === (float) $rate)>{{ $rate ? (float) $rate.'%' : 'No GST' }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <dl class="adm-sums" aria-live="polite">
            <dt>Items</dt><dd data-sum="items"></dd>
            <dt>Discount</dt><dd data-sum="discount"></dd>
            <dt>GST</dt><dd data-sum="gst"></dd>
            <dt>Total</dt><dd data-sum="total"></dd>
          </dl>
        </div>
      </div>

      <div class="adm-card">
        <h2 class="adm-label">Client</h2>
        <div class="adm-grid-2">
          <div class="adm-field">
            <label for="client_name">Name</label>
            <input id="client_name" name="client_name" type="text" maxlength="120" value="{{ old('client_name', $quote->client_name) }}" required />
            <span class="adm-help">In English letters: the PDF can't print Hindi.</span>
          </div>
          <div class="adm-field">
            <label for="client_company">Company</label>
            <input id="client_company" name="client_company" type="text" maxlength="150" value="{{ old('client_company', $quote->client_company) }}" />
          </div>
          <div class="adm-field">
            <label for="client_phone">Phone or WhatsApp</label>
            <input id="client_phone" name="client_phone" type="tel" maxlength="30" value="{{ old('client_phone', $quote->client_phone) }}" />
          </div>
          <div class="adm-field">
            <label for="client_email">Email</label>
            <input id="client_email" name="client_email" type="email" maxlength="190" value="{{ old('client_email', $quote->client_email) }}" />
          </div>
          <div class="adm-field">
            <label for="client_gstin">Client's GSTIN <span class="adm-muted">(optional)</span></label>
            <input id="client_gstin" name="client_gstin" type="text" maxlength="20" value="{{ old('client_gstin', $quote->client_gstin) }}" />
          </div>
          <div class="adm-field">
            <label for="valid_until">Valid until</label>
            <input id="valid_until" name="valid_until" type="date" value="{{ old('valid_until', $quote->valid_until?->toDateString()) }}" />
          </div>
          <div class="adm-field adm-field--full">
            <label for="terms">Terms</label>
            <textarea id="terms" name="terms" rows="4" maxlength="3000">{{ old('terms', $quote->terms) }}</textarea>
            <span class="adm-help">One per line.@if (auth()->user()->isAdmin()) Your usual terms, GSTIN and payment details are in <a href="{{ route('admin.settings.edit') }}#quotes" class="adm-link">Settings</a>.@endif</span>
          </div>
        </div>
      </div>

      <div class="adm-save"><button type="submit" class="adm-btn adm-btn--primary">{{ $quote->exists ? 'Save quotation' : 'Make the quotation' }}</button></div>
    </form>

    <aside class="adm-detail__side">
      @if ($quote->exists)
        <div class="adm-card">
          <h2 class="adm-label">Send it</h2>
          @if ($quote->whatsappUrl())
            <a href="{{ $quote->whatsappUrl() }}" target="_blank" rel="noopener" class="adm-btn adm-btn--whatsapp adm-btn--block" data-sends>WhatsApp</a>
          @endif
          @if ($quote->mailtoUrl())
            <a href="{{ $quote->mailtoUrl() }}" class="adm-btn adm-btn--block" data-sends>Email</a>
          @endif
          <div class="adm-field">
            <label for="link">Client's link to the PDF</label>
            <input id="link" type="text" readonly value="{{ $quote->url() }}" onclick="this.select()" />
            <span class="adm-help">Anyone with this link can open the quotation. Later edits show up in the same link.</span>
          </div>
        </div>

        <div class="adm-card">
          <h2 class="adm-label">Status</h2>
          <form method="POST" action="{{ route('admin.quotes.status', $quote) }}" class="adm-stages adm-stages--stack" id="status">
            @csrf
            @method('PATCH')
            @foreach (Quote::STATUSES as $key => $label)
              <button type="submit" name="status" value="{{ $key }}" class="adm-stage {{ $quote->status === $key ? 'is-current' : '' }}" @if ($quote->status === $key) aria-current="step" @endif>{{ $label }}</button>
            @endforeach
          </form>
          <p class="adm-help">{{ $quote->lead ? 'Sent moves the lead to “Quote sent”, accepted moves it to “Won”.' : 'This quotation has no lead.' }}</p>
          <form method="POST" action="{{ route('admin.quotes.destroy', $quote) }}" class="adm-danger-form" onsubmit="return confirm('Delete this quotation? The client\'s link stops working.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="adm-btn adm-btn--danger adm-btn--block">Delete quotation</button>
          </form>
        </div>
      @else
        <div class="adm-card">
          <h2 class="adm-label">What happens next</h2>
          <p class="adm-muted">Once it is made you get a PDF to download, a WhatsApp button with the link already typed, and you can see when the client opens it.</p>
        </div>
      @endif
    </aside>
  </div>

  <template id="item">@include('admin.quotes.item', ['i' => 'NEW', 'item' => []])</template>
@endsection

@push('scripts')
  <script>
    (function () {
      const form = document.getElementById('quote'),
        list = form.querySelector('[data-items]'),
        rupees = (n) => n.toLocaleString('en-IN', { style: 'currency', currency: 'INR', minimumFractionDigits: Number.isInteger(n) ? 0 : 2 });
      let next = list.children.length + 100;

      function sum() {
        let items = 0;
        for (const row of list.children) {
          const amount = row.querySelector('[data-qty]').value * row.querySelector('[data-rate]').value;
          row.querySelector('[data-amount]').textContent = rupees(amount);
          row.querySelector('[data-remove]').hidden = list.children.length === 1;
          items += amount;
        }
        const discount = +form.discount.value || 0,
          after = Math.max(0, items - discount),
          gst = (after * form.gst_rate.value) / 100;
        for (const [key, value] of Object.entries({ items, discount: -discount || 0, gst, total: after + gst }))
          form.querySelector(`[data-sum=${key}]`).textContent = rupees(value);
      }

      form.addEventListener('input', sum);
      form.querySelector('[data-add]').addEventListener('click', () => {
        const row = document.getElementById('item').content.firstElementChild.cloneNode(true);
        row.querySelectorAll('[name]').forEach((field) => (field.name = field.name.replace('NEW', next)));
        next++;
        list.append(row);
        row.querySelector('input').focus();
        sum();
      });
      list.addEventListener('click', (e) => {
        if (!e.target.matches('[data-remove]')) return;
        e.target.closest('.adm-item').remove();
        sum();
      });
      sum();

      // Opening WhatsApp or the mail app counts as sending a draft.
      const status = document.getElementById('status');
      if (status?.querySelector('.is-current').value === 'draft')
        document.querySelectorAll('[data-sends]').forEach((link) =>
          link.addEventListener('click', () => setTimeout(() => status.querySelector('[value=sent]').click(), 400)),
        );
    })();
  </script>
@endpush
