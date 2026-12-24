@extends('admin.layout')

@section('title', 'Quotations')

@section('content')
  <div class="adm-page-head">
    <div>
      <h1>Quotations</h1>
      <p class="adm-muted">Open one from a lead to have the client's details filled in.</p>
    </div>
    <a href="{{ route('admin.quotes.create') }}" class="adm-btn adm-btn--primary">New quotation</a>
  </div>

  <div class="adm-tabs">
    @foreach (['' => 'All'] + \App\Models\Quote::STATUSES as $key => $label)
      <a href="{{ route('admin.quotes.index', array_filter(['status' => $key])) }}" class="adm-tab {{ (string) $status === (string) $key ? 'is-active' : '' }}">{{ $label }} ({{ $key === '' ? $counts->sum() : $counts->get($key, 0) }})</a>
    @endforeach
  </div>

  @if ($quotes->isEmpty())
    <div class="adm-empty">
      <p>No quotations here.</p>
      <p class="adm-muted">Add the work and the prices, and the PDF is made for you.</p>
    </div>
  @else
    <div class="adm-table-wrap">
      <table class="adm-table adm-table--stack">
        <thead><tr><th>Number</th><th>Client</th><th>For</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
          @foreach ($quotes as $quote)
            <tr>
              <td><a href="{{ route('admin.quotes.edit', $quote) }}" class="adm-link">{{ $quote->number }}</a></td>
              <td>{{ $quote->client_name }}@if ($quote->client_company)<div class="adm-muted adm-small">{{ $quote->client_company }}</div>@endif</td>
              <td class="is-wide">{{ $quote->title }}</td>
              <td><strong>{{ \App\Models\Quote::inr($quote->total()) }}</strong></td>
              <td>
                <span class="adm-badge adm-badge--{{ $quote->status }}">{{ $quote->statusName() }}</span>
                @if ($quote->viewed_at)<div class="adm-muted adm-small">Opened {{ $quote->viewed_at->displayTz()->format('d M') }}</div>@endif
              </td>
              <td class="adm-muted adm-small">{{ $quote->created_at->displayTz()->format('d M Y') }}</td>
              <td class="adm-right"><a href="{{ route('admin.quotes.pdf', $quote) }}" class="adm-btn adm-btn--sm">PDF</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="adm-pagination">{{ $quotes->links() }}</div>
  @endif
@endsection
