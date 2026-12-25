@extends('layouts.app')

@push('head')
  <link rel="preload" as="image" href="{{ asset('site/img/lane.webp') }}" media="(orientation: landscape)" fetchpriority="high" />
  <link rel="preload" as="image" href="{{ asset('site/img/lane-phone.webp') }}" media="(orientation: portrait)" fetchpriority="high" />
@endpush

@section('content')
  {{-- The still picture and the text are there from the first moment. The 3D
       lane (resources/js/lane.js) loads after them and takes the picture's place. --}}
  <section id="lane" aria-label="The lane: a walk past our work">
    <div class="stage">
      <canvas id="gl" role="img" aria-label="A 3D market lane of painted shopfronts. Each shop shows one website."></canvas>
      <picture id="still">
        <source srcset="{{ asset('site/img/lane-phone.webp') }}" media="(orientation: portrait)" />
        <img src="{{ asset('site/img/lane.webp') }}" alt="A 3D market lane of painted shopfronts, with the Voidlayer studio first" />
      </picture>

      {{-- On a phone these are slides you swipe through, one for each shop
           (see "the lane on a phone" in site.css and home.js). On a wider
           screen this wrapper does nothing. --}}
      <div id="slides">
        <div id="hero">
          <h1>{{ $copy->home_title }}</h1>
          <div class="dock">
            <p>{{ $copy->home_text }}</p>
            <div class="row">
              <a class="btn y" id="walk" href="{{ route('work.index') }}">{{ $copy->home_walk }}</a>
              <a class="btn o" href="{{ route('contact') }}">Start a project</a>
            </div>
          </div>
        </div>

        <div id="card">
          @foreach ($stops as $i => $work)
            <article data-stop="{{ $i }}" style="--c:{{ $lane['shops'][$i]['color'] }};--t:{{ $lane['shops'][$i]['ink'] }}" hidden>
              <small>{{ $work->trade }}</small>
              <h2 style="{{ $work->fontStyle() }}">{{ $work->signName() }}</h2>
              <p>{{ $work->line }}</p>
              <a class="btn y" href="{{ route('work.show', $work) }}">Go inside</a>
            </article>
          @endforeach
        </div>

        {{-- The empty shop. Without JavaScript this is a normal form that opens
             the contact page with the shop's details filled in. --}}
        <form id="own" action="{{ route('contact') }}" method="GET">
          <h2>{{ $copy->home_own_title }}</h2>
          <label for="own-name">Shop name<input id="own-name" name="company" maxlength="18" placeholder="Your shop here" autocomplete="off" /></label>
          <label for="own-trade">What you sell
            <select id="own-trade" name="trade">
              @foreach (config('lane.trades') as $trade => $idea)
                <option data-idea="{{ $idea }}">{{ $trade }}</option>
              @endforeach
            </select>
          </label>
          <fieldset>
            <legend>Wall paint</legend>
            <div id="own-paint">
              @foreach (['#ff5a36' => 'Brick red', '#2f4bd8' => 'Neel blue', '#ffc21a' => 'Haldi yellow', '#e0206f' => 'Rani pink', '#149c7a' => 'Parrot green', '#ffffff' => 'Limewash white'] as $hex => $name)
                <button type="button" aria-label="{{ $name }}" title="{{ $name }}" data-c="{{ $hex }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"><i style="--c:{{ $hex }}"></i></button>
              @endforeach
            </div>
          </fieldset>
          <button class="btn y" type="submit">{{ $copy->home_own_button }}</button>
        </form>
      </div>

      <div id="clock"><span id="hour">{{ $lane['shops'][0]['hour'] }}</span><button type="button" id="lights" aria-pressed="false"><i></i><span>Night</span></button></div>

      <div id="rail" role="group" aria-label="Shops">
        @foreach ($lane['shops'] as $i => $shop)
          <button type="button" data-i="{{ $i }}" style="--c:{{ $shop['color'] }};--t:{{ $shop['ink'] }}"><span>{{ $shop['name'] }}</span></button>
        @endforeach
      </div>

      <div id="load" hidden><span>Opening the lane</span><i><b></b></i></div>
    </div>
  </section>

  <section id="layers" aria-labelledby="lh">
    <div class="stage">
      <div class="stack" id="stack" aria-hidden="true">
        @foreach (config('studio.layers') as $layer)
          <img src="{{ asset($layer['image']) }}" alt="" style="z-index:{{ 9 - $loop->index }}" width="1200" height="900" loading="lazy" />
        @endforeach
      </div>
      <div class="side">
        <h2 id="lh">{{ $copy->home_layers_title }}</h2>
        <div id="lay">
          @foreach ($copy->list('layers') as $i => $layer)
            <div class="ly">
              <button type="button" aria-expanded="false" aria-controls="lb{{ $i }}">{{ $layer['short'] }}<span>{{ strtolower($layer['sign']) }}</span></button>
              <div class="bd" id="lb{{ $i }}"><div>
                <p>{{ $layer['text'] }}</p>
                <ul>@foreach ($layer['points'] as $point)<li>{{ $point }}</li>@endforeach</ul>
              </div></div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  @if ($product)
    @php $isSolar = $product->slug === 'solaros'; @endphp
    <section class="solar" id="products" aria-labelledby="sh1">
      <div class="in two">
        <div>
          <h2 id="sh1">{{ $isSolar ? $copy->home_solar_title : $product->name.' is the shop we run ourselves' }}</h2>
          <p class="big">
            {{ $isSolar ? $copy->home_solar_text : $product->summary }}
          </p>
          <div class="row">
            <a class="btn k" href="{{ route('products.show', $product) }}">See how it works</a>
            @if ($product->product_url)
              <a class="btn ol" href="{{ $product->product_url }}">{{ $product->ctaLabel() }}</a>
            @endif
          </div>
        </div>
        @if ($isSolar)
          <img src="{{ asset('site/img/L6.webp') }}" alt="A rooftop with solar panels, an inverter and a phone" loading="lazy" width="1200" height="900" />
        @elseif ($product->coverUrl())
          <img class="shot" src="{{ $product->coverUrl() }}" alt="{{ $product->cover_image_alt ?: $product->name }}" loading="lazy" />
        @endif
      </div>
    </section>
  @endif

  <section class="how" aria-labelledby="hh">
    <div class="in">
      <h2 id="hh">{{ $copy->home_how_title }}</h2>
      @include('partials.stages')
      <div class="deals">
        @foreach ($copy->list('deals') as $deal)
          <article><h3>{{ $deal['title'] }}</h3><p>{{ $deal['text'] }}</p><p class="for">{{ $deal['for'] }}</p></article>
        @endforeach
      </div>
    </div>
  </section>

  @if ($reels->isNotEmpty())
    <section class="reels" aria-labelledby="rh">
      <div class="in">
        <h2 id="rh">{{ $copy->home_reels_title }}</h2>
        <p class="big">{{ $copy->home_reels_text }}</p>
      </div>
      <div class="film" id="film" tabindex="0" role="region" aria-label="Reels">
        @foreach ($reels as $reel)
          <figure>@include('partials.reel')<figcaption>{{ $reel->label ?: $reel->work->name }}</figcaption></figure>
        @endforeach
      </div>
    </section>
  @endif

  {{-- Real client quotes from Admin → Testimonials. Hidden until there is one. --}}
  @if ($testimonials->isNotEmpty())
    <section class="words" aria-labelledby="wh">
      <div class="in">
        <h2 id="wh">{{ $copy->home_words_title }}</h2>
        <ul>
          @foreach ($testimonials as $quote)
            <li>
              <blockquote>{{ $quote->quote }}</blockquote>
              <p>
                @if ($quote->photoUrl())<img src="{{ $quote->photoUrl() }}" alt="" width="52" height="52" loading="lazy" />@endif
                <span><b>{{ $quote->client_name }}</b>{{ implode(', ', array_filter([$quote->client_role, $quote->client_company])) }}</span>
              </p>
            </li>
          @endforeach
        </ul>
      </div>
    </section>
  @endif

  @if ($faqs->isNotEmpty())
    <section class="faq" aria-labelledby="fh">
      <div class="in two">
        <h2 id="fh">{{ $copy->home_faq_title }}</h2>
        <div>
          @foreach ($faqs as $faq)
            <details @if ($loop->first) open @endif><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <script type="application/json" id="lane-data">{!! json_encode($lane, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endsection

@push('scripts')
  @vite('resources/js/home.js')
@endpush
