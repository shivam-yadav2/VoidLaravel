@extends('layouts.app')

@section('content')
  <section class="head"><div class="in">
    <h1>{{ $copy->services_title }}</h1>
    <p class="big">{{ $copy->services_text }}</p>
  </div></section>

  <div id="svc">
    @foreach ($copy->list('layers') as $layer)
      <article style="--c:{{ $layer['color'] }};--t:{{ $layer['ink'] }}">
        <img src="{{ asset($layer['image']) }}" alt="" @unless ($loop->first) loading="lazy" @endunless width="1200" height="900" />
        <div>
          <small>{{ $layer['sign'] }}</small>
          <h2>{{ $layer['title'] }}</h2>
          <p>{{ $layer['text'] }}</p>
          <ul>@foreach ($layer['points'] as $point)<li>{{ $point }}</li>@endforeach</ul>
        </div>
      </article>
    @endforeach
  </div>

  {{-- Extra services from Admin → Feature cards. Hidden when there are none. --}}
  @if ($cards->isNotEmpty())
    <section class="does"><div class="in">
      <h2>{{ $copy->services_more_title }}</h2>
      <ul>@foreach ($cards as $card)<li><h3>{{ $card->title }}</h3><p>{{ $card->description }}</p></li>@endforeach</ul>
    </div></section>
  @endif

  <section class="how"><div class="in">
    <h2>{{ $copy->services_how_title }}</h2>
    @include('partials.stages')
  </div></section>

  @if ($badges->isNotEmpty())
    <section class="tech"><div class="in">
      <h2>{{ $copy->services_tech_title }}</h2>
      <dl>@foreach ($badges as $badge)<div><dt>{{ $badge->title }}</dt><dd>{{ $badge->subtitle }}</dd></div>@endforeach</dl>
    </div></section>
  @endif
@endsection
