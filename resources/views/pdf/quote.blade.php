@php
  use App\Models\Quote;
  $fonts = resource_path('fonts/pdf');
  $business = $site->quote_business_name ?: $site->site_name;
  $address = $site->quote_address ?: $site->contact_address;
  $rows = fn (?string $text) => array_filter(array_map('trim', preg_split('/\R/', (string) $text)));
@endphp
{{-- Drawn by Dompdf: tables for layout, no flexbox or grid. --}}
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Quotation {{ $quote->number }}</title>
    <style>
      @font-face { font-family: Anek; src: url('{{ $fonts }}/AnekLatin-Regular.ttf'); }
      @font-face { font-family: Anek; font-weight: bold; src: url('{{ $fonts }}/AnekLatin-Bold.ttf'); }
      @font-face { font-family: Bungee; src: url('{{ $fonts }}/Bungee-Regular.ttf'); }
      @page { margin: 0 0 64px; }
      body { margin: 0; font: 11pt/1.4 Anek; color: #161a4d; }
      table { width: 100%; border-collapse: collapse; }
      td, th { vertical-align: top; text-align: left; padding: 0; }
      .right { text-align: right; }
      .muted { color: #5b608c; }
      .sign { font-family: Bungee; font-weight: normal; text-transform: uppercase; line-height: 1.05; }
      .top { background: #ffc21a; color: #2741d0; }
      .top td { padding: 30px 48px 24px; vertical-align: middle; }
      .top .name { font-size: 21pt; }
      .awning td { height: 17px; border-radius: 0 0 14px 14px; }
      .page { padding: 30px 48px 0; }
      h1 { font-size: 23pt; color: #2741d0; margin: 26px 0 16px; }
      .items th { color: #5b608c; font-weight: normal; padding: 0 0 7px; border-bottom: 2px solid #161a4d; }
      .items td { padding: 12px 0; border-bottom: 1px solid #d8dcf2; }
      .items tr { page-break-inside: avoid; }
      .num { width: 88px; text-align: right !important; white-space: nowrap; }
      .sums { width: 300px; margin: 14px 0 0 auto; page-break-inside: avoid; }
      .sums td { padding: 4px 0; }
      .sums .gap td { height: 6px; padding: 0; }
      .sums .total td { background: #2741d0; color: #fff; padding: 11px 14px 9px; font-size: 14pt; font-weight: bold; }
      .notes { margin-top: 32px; page-break-inside: avoid; }
      .notes td { width: 50%; padding-right: 28px; }
      .notes p { margin: 0 0 5px; }
      .notes b { display: block; font-size: 12pt; margin-bottom: 5px; }
      .foot { position: fixed; bottom: -44px; left: 48px; right: 48px; color: #5b608c; font-size: 9.5pt; }
    </style>
  </head>
  <body>
    <div class="foot">
      <table><tr>
        <td>{{ $business }}</td>
        <td class="right">{{ $site->contact_phone }} &nbsp; {{ $site->contact_email }} &nbsp; {{ preg_replace('#^https?://#', '', url('/')) }}</td>
      </tr></table>
    </div>

    <table class="top"><tr>
      <td style="width: 52px; padding-right: 0"><img src="{{ public_path('site/img/mark.svg') }}" width="52" alt="" /></td>
      <td class="sign name" style="padding-left: 16px">{{ $business }}</td>
      <td class="right"><b>Quotation {{ $quote->number }}</b><br />{{ ($quote->created_at ?? now())->displayTz()->format('d M Y') }}</td>
    </tr></table>
    <table class="awning"><tr>
      @for ($i = 0; $i < 22; $i++)<td style="background: {{ $i % 2 ? '#2741d0' : '#ff5a36' }}"></td>@endfor
    </tr></table>

    <div class="page">
      <table><tr>
        <td style="width: 55%">
          <span class="muted">For</span><br />
          <b>{{ $quote->client_name }}</b>
          @if ($quote->client_company)<br />{{ $quote->client_company }}@endif
          @foreach (array_filter([$quote->client_phone, $quote->client_email]) as $line)<br />{{ $line }}@endforeach
          @if ($quote->client_gstin)<br />GSTIN {{ $quote->client_gstin }}@endif
        </td>
        <td>
          <span class="muted">From</span><br />
          <b>{{ $business }}</b>
          @foreach ($rows($address) as $line)<br />{{ $line }}@endforeach
          @if ($site->quote_gstin)<br />GSTIN {{ $site->quote_gstin }}@endif
          @if ($quote->valid_until)<br /><span class="muted">Valid until</span> {{ $quote->valid_until->format('d M Y') }}@endif
        </td>
      </tr></table>

      <h1 class="sign">{{ $quote->title }}</h1>

      <table class="items">
        <thead><tr><th>Item</th><th class="num">Qty</th><th class="num">Rate</th><th class="num">Amount</th></tr></thead>
        <tbody>
          @foreach ($quote->items as $item)
            <tr>
              <td><b>{{ $item['title'] }}</b>@if ($item['detail'])<br /><span class="muted">{!! nl2br(e($item['detail'])) !!}</span>@endif</td>
              <td class="num">{{ (float) $item['qty'] }}</td>
              <td class="num">{{ Quote::inr($item['rate']) }}</td>
              <td class="num">{{ Quote::inr($item['qty'] * $item['rate']) }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <table class="sums">
        @if ($quote->discount || $quote->gst_rate)
          <tr><td class="muted">Items</td><td class="right">{{ Quote::inr($quote->subtotal()) }}</td></tr>
        @endif
        @if ($quote->discount)
          <tr><td class="muted">Discount</td><td class="right">{{ Quote::inr(-$quote->discount) }}</td></tr>
        @endif
        @if ($quote->gst_rate)
          <tr><td class="muted">GST {{ $quote->gst_rate }}%</td><td class="right">{{ Quote::inr($quote->gst()) }}</td></tr>
        @endif
        <tr class="gap"><td colspan="2"></td></tr>
        <tr class="total"><td>Total</td><td class="right">{{ Quote::inr($quote->total()) }}</td></tr>
      </table>

      <table class="notes"><tr>
        @if ($terms = $rows($quote->terms))
          <td><b>Terms</b>@foreach ($terms as $line)<p>{{ $line }}</p>@endforeach</td>
        @endif
        @if ($payment = $rows($site->quote_payment))
          <td><b>How to pay</b>@foreach ($payment as $line)<p>{{ $line }}</p>@endforeach</td>
        @endif
      </tr></table>
    </div>
  </body>
</html>
