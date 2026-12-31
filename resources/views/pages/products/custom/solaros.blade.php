@extends('layouts.app')

@push('head')
  <link rel="preload" href="{{ asset('block/sol_dawn_t.webp') }}" as="image" media="(orientation:portrait)" fetchpriority="high" />
  <link rel="preload" href="{{ asset('block/sol_dawn.webp') }}" as="image" media="(orientation:landscape)" fetchpriority="high" />
@endpush

@section('content')
  {{-- One roof, one day: scrolling moves the sun (resources/js/solaros.js). --}}
  <section id="day" aria-label="{{ $product->name }}, one rooftop from morning to night"><div class="fin lt" id="sky">
    @foreach (['dawn', 'noon', 'late', 'night'] as $hour)
      <div class="lay"><picture><source media="(orientation:portrait)" srcset="{{ asset("block/sol_{$hour}_t.webp") }}" /><img alt="" src="{{ asset("block/sol_{$hour}.webp") }}" /></picture></div>
    @endforeach
    <div class="in">
      <div class="say2 on"><h1>{{ $product->name }}</h1><p class="lead">{{ $copy->solaros_text }}</p></div>
      @foreach ($copy->list('solaros.stages') as $stage)
        <div class="say2"><h2>{{ $stage['title'] }}</h2><ol>@foreach ($stage['points'] as $point)<li>{{ $point }}</li>@endforeach</ol></div>
      @endforeach
      <div class="acts">
        @if ($product->product_url)<a class="btn" href="{{ $product->product_url }}">{{ $product->ctaLabel() }}</a>@endif
        <a class="btn alt" href="{{ route('contact', ['kind' => 'SolarOS demo']) }}">Ask for a demo</a>
      </div>
    </div>
  </div></section>

  <section class="pad"><div class="in inside"><h2>{{ $copy->solaros_modules_title }}</h2><ul class="lit" id="lit">@foreach ($copy->lines('solaros_modules') as $module)<li>{{ $module }}</li>@endforeach</ul></div></section>

  @include('partials.questions', ['heading' => $copy->solaros_faq_title, 'pairs' => $copy->pairs('solaros_faq')])
@endsection

@push('scripts')
  @vite('resources/js/solaros.js')
@endpush
