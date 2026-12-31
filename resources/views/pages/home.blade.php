@extends('layouts.app')

@push('head')
  <link rel="preload" href="{{ asset('block/l_glass.webp') }}" as="image" fetchpriority="high" />
@endpush

@section('content')
  {{-- The object opens into six layers while you scroll (resources/js/home/object.js). --}}
  <section id="inside" aria-label="Six layers of good software">
    <div class="stage">
      <div class="hero" id="hero">
        <h1>{{ $copy->home_title }}</h1>
        <p class="lead">{{ $copy->home_text }}</p>
        <div class="row"><a class="btn" href="{{ route('contact') }}">Start a project</a><a class="go down" href="#make" id="look">See inside</a></div>
      </div>
      <div class="obj" id="obj" role="img" aria-label="A machined aluminium object with a glass top. As you scroll it opens into six layers.">
        <img class="sh" src="{{ asset('block/shadow.webp') }}" alt="" />
        @include('partials.layers')
      </div>
      <ol class="parts" id="parts">
        <li class="all" aria-hidden="true"><button type="button" tabindex="-1">Six layers</button><div><p>One team makes all of them, so they fit. Keep scrolling to go through each one.</p></div></li>
        @foreach ($copy->list('layers') as $layer)
          <li><button type="button">{{ $layer['title'] }}</button><div><p><b>{{ $layer['name'] }}</b>{{ $layer['text'] }}</p></div></li>
        @endforeach
      </ol>
    </div>
  </section>

  <section class="say"><div class="in"><p id="say">{{ $copy->home_say }}</p></div></section>

  <section class="pad" id="make"><div class="in">
    <div class="head"><h2>{{ $copy->home_make_title }}</h2></div>
    <div class="grid">
      @foreach ($copy->list('tiles') as $tile)
        @if ($tile['pic'] === 'seek')
          <article class="tile w" @unless ($solaros) style="grid-column: 1 / -1" @endunless><h3>{{ $tile['title'] }}</h3><p>{{ $tile['text'] }}</p>
            <div class="seek" id="seek" aria-hidden="true"><div><svg viewBox="0 0 20 20"><circle cx="8.5" cy="8.5" r="6"/><path d="M13 13l5 5"/></svg><em>gyms near me</em></div><div class="rows"><div class="me"><i></i><span></span></div><div><i></i><span></span></div><div><i></i><span></span></div></div></div>
          </article>
        @elseif ($tile['pic'] === 'solar')
          @if ($solaros)
            <article class="tile w solar" id="solar"><h3>{{ $tile['title'] }}</h3><p>{{ $tile['text'] }}</p><a class="go" href="{{ route('products.show', $solaros) }}">See SolarOS</a><strong aria-hidden="true">SolarOS</strong></article>
          @endif
        @else
          <article class="tile live {{ $tile['wide'] ? 'w' : '' }}" style="{{ $tile['style'] }}"><h3>{{ $tile['title'] }}</h3><p>{{ $tile['text'] }}</p>
            <div class="pic" id="p-{{ $tile['pic'] }}" aria-hidden="true"><img src="{{ asset("block/t_{$tile['pic']}.webp") }}" alt="" loading="lazy" width="1200" height="1000" />@if ($tile['pic'] === 'site')<div class="screen" id="screen"></div>@else<canvas @if ($tile['pic'] === 'care') style="mix-blend-mode: multiply" @endif></canvas>@endif</div>
          </article>
        @endif
      @endforeach
    </div>
    <p class="allsv"><a class="go" href="{{ route('services') }}">Choose your own layers in Services</a></p>
  </div></section>

  <section id="yours" aria-labelledby="yh"><div class="fin lt" id="fin">
    <div class="in">
      <h2 id="yh">{{ $copy->home_yours_title }}</h2>
      <p class="lead">{{ $copy->home_yours_text }}</p>
      <fieldset class="pick" id="pick"><legend>Pick a colour</legend><div><b id="pname">Silver</b></div></fieldset>
    </div>
  </div></section>

  <section class="pad"><div class="in">
    <div class="head"><h2>{{ $copy->home_light_title }}</h2><p class="lead">{{ $copy->home_light_text }}</p></div>
    <div class="scale">
      <p class="kb" id="kb" aria-live="off">0<small>KB</small></p>
      <div class="bars" id="race">
        <fieldset class="net" id="net"><legend>Connection</legend>
          @foreach (['1.6' => 'Slow 4G', '9' => '4G', '50' => 'Wi-Fi'] as $speed => $name)
            <label><input type="radio" name="net" value="{{ $speed }}" @checked($loop->first) /><span>{{ $name }}</span></label>
          @endforeach
        </fieldset>
        <div class="us"><p>This page<span id="t1"></span></p><i style="--b: 100"></i></div>
        <div><p>A typical home page<span id="t2"></span></p><i style="--b: 100"></i></div>
        <p class="fine">Download time worked out from file size alone, at <span id="mbps">1.6</span> megabits a second. Typical page: 2,362 KB, the median mobile home page in the HTTP Archive Web Almanac 2025.</p>
      </div>
    </div>
  </div></section>

  {{-- Drawn, tried, built, switched on (resources/js/home/steps.js). --}}
  <section class="dark" id="how"><div class="stage">
    <h2>{{ $copy->home_how_title }}</h2>
    <div class="obj" id="make3" aria-hidden="true">
      <div class="glow"></div>
      @include('partials.blueprint')
      @include('partials.layers', ['lazy' => true])
      <svg class="plan tap" viewBox="0 0 1400 1060"><g transform="matrix(388.75 136.1 272.21 -194.38 700.0 336.8)"><circle r=".1"/><circle r=".1"/></g></svg>
    </div>
    <ol class="parts" id="steps">
      @foreach ($copy->list('stages') as $stage)
        <li><button type="button">{{ $stage['title'] }}</button><div><p>{{ $stage['text'] }}</p></div></li>
      @endforeach
    </ol>
  </div></section>

  <section class="pad" id="specs"><div class="in">
    <div class="head"><h2>{{ $copy->home_specs_title }}</h2></div>
    @include('partials.rows', ['rows' => $copy->pairs('home_specs')])
    <div class="two">
      @foreach ($copy->list('deals') as $deal)
        <article><h3>{{ $deal['title'] }}</h3><p>{{ $deal['text'] }}</p><p><b>{{ $deal['for'] }}</b></p></article>
      @endforeach
    </div>
    <div class="show"><div><h3>{{ $copy->home_show_title }}</h3><p>{{ $copy->home_show_text }}</p></div><a class="btn" href="{{ route('contact', ['kind' => 'See your work']) }}">{{ $copy->home_show_button }}</a></div>
  </div></section>

  {{-- Real client quotes from Admin → Testimonials. Hidden until there is one. --}}
  @if ($testimonials->isNotEmpty())
    <section class="pad words" style="padding-top: 0"><div class="in">
      <div class="head"><h2>{{ $copy->home_words_title }}</h2></div>
      <ul>
        @foreach ($testimonials as $quote)
          <li>
            <blockquote>{{ $quote->quote }}</blockquote>
            <p>
              @if ($quote->photoUrl())<img src="{{ $quote->photoUrl() }}" alt="" width="48" height="48" loading="lazy" />@endif
              <span><b>{{ $quote->client_name }}</b>{{ implode(', ', array_filter([$quote->client_role, $quote->client_company])) }}</span>
            </p>
          </li>
        @endforeach
      </ul>
    </div></section>
  @endif
@endsection

@push('scripts')
  @vite('resources/js/home.js')
@endpush
