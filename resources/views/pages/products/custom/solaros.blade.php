@extends('layouts.app')

{{-- SolarOS has its own designed page. Name, link and SEO come from Admin → Products. --}}
@section('content')
  <section class="head sun"><div class="in two"><div><h1>SolarOS</h1><p class="big">ERP, CRM and customer portal for solar EPC companies. One workspace holds the lead, the project, the money and the service call.</p><div class="row"><a class="btn k" href="{{ $product->product_url ?: 'https://solaros.voidlayer.in' }}">Visit SolarOS</a><a class="btn ol" href="{{ route('contact', ['kind' => 'SolarOS demo']) }}">Ask for a demo</a></div></div><img src="{{ asset('site/img/L6.webp') }}" alt="A rooftop with solar panels, an inverter and a phone" width="1200" height="900"></div></section>

  <section class="live"><div class="in"><div class="two"><div><h2>Live, and in daily use</h2><p class="big">These are real screens from the SolarOS site. Open it to see the plans and book a walkthrough.</p><a class="btn y" href="{{ $product->product_url ?: 'https://solaros.voidlayer.in' }}">Open the SolarOS site</a></div><img class="art" src="{{ asset('site/img/sos-art.webp') }}" alt="A solar panel standing on a glass slab with the word SolarOS" width="900" height="900" loading="lazy"></div><div class="scr"><img src="{{ asset('site/img/sos-home.webp') }}" alt="SolarOS home page: run your solar business from lead to lifetime service" width="1500" height="937" loading="lazy"><img src="{{ asset('site/img/sos-features.webp') }}" alt="SolarOS features: eight modules from CRM to after-sales service" width="1000" height="625" loading="lazy"><img src="{{ asset('site/img/sos-flow.webp') }}" alt="SolarOS lifecycle: capture, plan, execute, serve" width="1000" height="625" loading="lazy"></div></div></section>

  <section class="flow"><div class="in"><h2>One rooftop, start to finish</h2><div id="flow">
      @foreach (config('studio.solaros.stages') as $stage)
        <div style="--c:{{ $stage['color'] }}"><h3>{{ $stage['title'] }}</h3><ul>@foreach ($stage['points'] as $point)<li>{{ $point }}</li>@endforeach</ul></div>
      @endforeach
    </div></div></section>

  <section class="mods"><div class="in two"><h2>What is inside</h2><ul id="mods">@foreach (config('studio.solaros.modules') as $module)<li>{{ $module }}</li>@endforeach</ul></div></section>

  <section class="faq"><div class="in two"><h2>Before you switch</h2><div><details open><summary>Can we start with our existing data?</summary><p>Yes. Onboarding maps your current spreadsheets and processes into SolarOS.</p></details>
      <details><summary>Can several companies share one platform?</summary><p>Yes. Each company has its own records, branding, users and permissions.</p></details>
      <details><summary>What do our customers see?</summary><p>Project status, payments, invoices, warranties, documents and requests, on the web and on Android.</p></details>
      <details><summary>Are plans flexible?</summary><p>Yes. Packages control projects, users and modules, and custom enterprise packages are available on request.</p></details></div></div></section>
@endsection
