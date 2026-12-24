@extends('layouts.app')

{{-- Any product from Admin → Products. A product can have its own designed
     page instead: resources/views/pages/products/custom/{slug}.blade.php. --}}
@php($video = $product->video())

@section('content')
  <section class="head sun"><div class="in two">
    <div>
      <h1>{{ $product->name }}</h1>
      <p class="big">{{ $product->tagline ?: $product->summary }}</p>
      <div class="row">
        @if ($product->product_url)<a class="btn k" href="{{ $product->product_url }}">{{ $product->ctaLabel() }}</a>@endif
        <a class="btn ol" href="{{ route('contact') }}">Ask for a demo</a>
      </div>
    </div>
    @if ($product->coverUrl())
      <img class="shot" src="{{ $product->coverUrl() }}" alt="{{ $product->cover_image_alt ?: $product->name }}" />
    @endif
  </div></section>

  @if ($video)
    <section class="clip"><div class="in">
      @if ($video['type'] === 'file')
        <video controls playsinline preload="none" @if ($product->coverUrl()) poster="{{ $product->coverUrl() }}" @endif src="{{ $video['src'] }}"></video>
      @else
        {{-- The player is only created on click, so nothing loads from YouTube or Vimeo before that. --}}
        <button type="button" class="embed" data-embed-src="{{ $video['src'] }}" data-title="{{ $product->name }} video">
          @if ($product->coverUrl())<img src="{{ $product->coverUrl() }}" alt="" loading="lazy" />@endif
          <span class="btn y">Play the video</span>
        </button>
      @endif
    </div></section>
  @endif

  @if ($product->featureList())
    <section class="mods"><div class="in two">
      <h2>What is inside</h2>
      <ul id="mods">@foreach ($product->featureList() as $feature)<li>{{ $feature }}</li>@endforeach</ul>
    </div></section>
  @endif

  @if ($product->images->isNotEmpty())
    <section class="stills" aria-label="Screens">
      @foreach ($product->images as $image)
        <img src="{{ $image->url() }}" alt="{{ $image->alt ?: $product->name.' screenshot' }}" loading="lazy" />
      @endforeach
    </section>
  @endif

  <section class="read"><div class="in">
    <div class="prose">
      @if ($product->description)
        {{-- Written by a signed-in admin, stored and shown as HTML. --}}
        {!! $product->description !!}
      @else
        <p>{{ $product->summary }}</p>
      @endif
    </div>
    @if ($product->techList())
      <aside class="card"><h2>Built with</h2><p>{{ implode(', ', $product->techList()) }}</p></aside>
    @endif
  </div></section>

  @if ($more->isNotEmpty())
    <section class="posts more"><div class="in">
      <h2>More products</h2>
      @foreach ($more as $item)
        <a class="post" href="{{ route('products.show', $item) }}"><b>{{ $item->name }}</b><span>{{ $item->category }}</span></a>
      @endforeach
    </div></section>
  @endif
@endsection
