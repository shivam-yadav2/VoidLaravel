@extends('layouts.app')

@section('content')
  <section class="in top">
    <a class="back" href="{{ route('work.index') }}">Work</a>
    <h1>{{ $work->name }}</h1>
    <p class="lead">{{ $work->intro() }}</p>
    <div class="row">
      @if ($work->site_url)<a class="btn" href="{{ $work->site_url }}" target="_blank" rel="noopener">Open the site</a>@endif
      <a class="go" href="{{ route('contact', ['like' => $work->slug]) }}">I want one like this</a>
    </div>
  </section>

  <section class="in">
    @if ($work->videoUrl())
      <div class="clip" style="aspect-ratio: 16/10"><video controls muted playsinline preload="none" poster="{{ $work->posterUrl() }}" src="{{ $work->videoUrl('medium') }}"></video></div>
    @elseif ($work->posterUrl())
      <img class="shot" src="{{ $work->posterUrl() }}" alt="{{ $work->name }}, home page" />
    @endif
  </section>

  <section class="in read solo"><div class="prose">
    @if ($work->idea)<p>{{ $work->idea }}</p>@endif
    @if ($work->is_concept)<p>{{ $work->name }} is a sample brand of our own.</p>@endif
    @if ($work->highlightList())
      <h2>What a visitor can do</h2>
      <ul>@foreach ($work->highlightList() as [$title, $text])<li><strong>{{ $title }}.</strong> {{ $text }}</li>@endforeach</ul>
    @endif
    @if ($work->builtList())<h2>Built with</h2><p>{{ implode(', ', $work->builtList()) }}</p>@endif
  </div></section>

  @if ($work->images->isNotEmpty())
    <section class="in tail stills" aria-label="Screens">
      @foreach ($work->images as $image)<img class="shot" src="{{ $image->url() }}" alt="{{ $image->label ?: 'A screen from '.$work->name }}" loading="lazy" width="1280" height="800" />@endforeach
    </section>
  @endif
@endsection
