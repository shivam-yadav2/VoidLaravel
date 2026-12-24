@extends('layouts.app')

{{-- SolarOS has its own designed page. Name, link and SEO come from Admin → Products. --}}
@section('content')
  <section class="head sun"><div class="in two"><div><h1>{{ $product->name }}</h1><p class="big">{{ $copy->solaros_text }}</p><div class="row"><a class="btn k" href="{{ $product->product_url ?: 'https://solaros.voidlayer.in' }}">Visit SolarOS</a><a class="btn ol" href="{{ route('contact', ['kind' => 'SolarOS demo']) }}">Ask for a demo</a></div></div><img src="{{ asset('site/img/L6.webp') }}" alt="A rooftop with solar panels, an inverter and a phone" width="1200" height="900"></div></section>

  <section class="live"><div class="in"><div class="two"><div><h2>{{ $copy->solaros_live_title }}</h2><p class="big">{{ $copy->solaros_live_text }}</p><a class="btn y" href="{{ $product->product_url ?: 'https://solaros.voidlayer.in' }}">Open the SolarOS site</a></div><img class="art" src="{{ asset('site/img/sos-art.webp') }}" alt="A solar panel standing on a glass slab with the word SolarOS" width="900" height="900" loading="lazy"></div><div class="scr"><img src="{{ asset('site/img/sos-home.webp') }}" alt="SolarOS home page: run your solar business from lead to lifetime service" width="1500" height="937" loading="lazy"><img src="{{ asset('site/img/sos-features.webp') }}" alt="SolarOS features: eight modules from CRM to after-sales service" width="1000" height="625" loading="lazy"><img src="{{ asset('site/img/sos-flow.webp') }}" alt="SolarOS lifecycle: capture, plan, execute, serve" width="1000" height="625" loading="lazy"></div></div></section>

  <section class="flow"><div class="in"><h2>{{ $copy->solaros_flow_title }}</h2><div id="flow">
      @foreach ($copy->list('solaros.stages') as $stage)
        <div style="--c:{{ $stage['color'] }}"><h3>{{ $stage['title'] }}</h3><ul>@foreach ($stage['points'] as $point)<li>{{ $point }}</li>@endforeach</ul></div>
      @endforeach
    </div></div></section>

  <section class="mods"><div class="in two"><h2>{{ $copy->solaros_modules_title }}</h2><ul id="mods">@foreach ($copy->lines('solaros_modules') as $module)<li>{{ $module }}</li>@endforeach</ul></div></section>

  <section class="faq"><div class="in two"><h2>{{ $copy->solaros_faq_title }}</h2><div>
      @foreach ($copy->pairs('solaros_faq') as [$question, $answer])
        <details @if ($loop->first) open @endif><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
      @endforeach
    </div></div></section>
@endsection
