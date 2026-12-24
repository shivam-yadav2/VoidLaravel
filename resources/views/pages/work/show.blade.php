@extends('layouts.app')

@php
  [$lead, $rest] = $work->ideaParts();
  $reel = $work->mainReel();
@endphp

@section('content')
  <section class="chero" style="{{ $work->colorStyle() }}"><div class="in">
    <h1 style="{{ $work->fontStyle() }}">{{ $work->signName() }}</h1>
    <p class="big">{{ $work->intro(withArticle: true) }}</p>
    <div class="row">
      @if ($work->site_url)
        <a class="btn k" href="{{ $work->site_url }}" target="_blank" rel="noopener">Open the site</a>
      @else
        <a class="btn k" href="{{ route('contact', ['like' => $work->slug]) }}">I want one like this</a>
      @endif
    </div>
    <div class="browser">
      <span><i style="--k:#ff5a36"></i><i style="--k:#ffc21a"></i><i style="--k:#35c2b0"></i>{{ $work->name }}</span>
      @include('partials.work-video', ['size' => 'full', 'eager' => true])
    </div>
  </div></section>

  @if ($lead)
    <section class="idea"><div class="in two">
      <p class="lead">{{ $lead }}</p>
      <div class="big">
        @if ($rest)<p>{{ $rest }}</p>@endif
        @if ($work->is_concept)
          <p>{{ $work->name }} is a sample brand. The design is ours, and a real shop would bring its own name, products and prices.</p>
        @endif
      </div>
    </div></section>
  @endif

  @if ($work->images->isNotEmpty())
    <section class="stills" aria-label="Screens">
      @foreach ($work->images as $image)
        <img src="{{ $image->url() }}" alt="{{ $image->label ?: 'A screen from the '.$work->name.' site' }}" loading="lazy" width="1280" height="800" />
      @endforeach
    </section>
  @endif

  @if ($work->highlightList())
    <section class="does"><div class="in">
      <h2>What a visitor can do</h2>
      <ul>
        @foreach ($work->highlightList() as [$title, $text])
          <li><h3>{{ $title }}</h3><p>{{ $text }}</p></li>
        @endforeach
      </ul>
    </div></section>
  @endif

  @if ($reel)
    <section class="creel"><div class="in two">
      <div class="film">@include('partials.reel')</div>
      <div><h2>The reel that goes with it</h2><p class="big">Cut from the finished site and ready to post on opening day.</p></div>
    </div></section>
  @endif

  <section class="made"><div class="in">
    @if ($work->builtList())
      <h3>Built with</h3>
      <ul>@foreach ($work->builtList() as $item)<li>{{ $item }}</li>@endforeach</ul>
    @endif
    <a class="btn y" href="{{ route('contact', ['like' => $work->slug]) }}">I want one like this</a>
  </div></section>

  @if ($next)
    <a class="next" href="{{ route('work.show', $next) }}" style="{{ $next->colorStyle() }}"><span>Next shop</span><b style="{{ $next->fontStyle() }}">{{ $next->signName() }}</b></a>
  @endif
@endsection
