@extends('layouts.app')

{{-- Any product from Admin → Products. A product can have its own designed
     page instead: resources/views/pages/products/custom/{slug}.blade.php. --}}
@php($video = $product->video())

@section('content')
  <section class="in top">
    <h1>{{ $product->name }}</h1>
    <p class="lead">{{ $product->tagline ?: $product->summary }}</p>
    <div class="row">
      @if ($product->product_url)<a class="btn" href="{{ $product->product_url }}">{{ $product->ctaLabel() }}</a>@endif
      <a class="go" href="{{ route('contact') }}">Ask for a demo</a>
    </div>
  </section>

  <section class="in tail">
    @if ($video && $video['type'] === 'file')
      <div class="clip"><video controls playsinline preload="none" @if ($product->coverUrl()) poster="{{ $product->coverUrl() }}" @endif src="{{ $video['src'] }}"></video></div>
    @elseif ($video)
      <button type="button" class="clip" data-embed="{{ $video['src'] }}" data-title="{{ $product->name }} video">
        @if ($product->coverUrl())<img src="{{ $product->coverUrl() }}" alt="" />@endif
        <span class="btn">Play the video</span>
      </button>
    @elseif ($product->coverUrl())
      <img class="shot" src="{{ $product->coverUrl() }}" alt="{{ $product->cover_image_alt ?: $product->name }}" />
    @endif
  </section>

  @if ($product->featureList())
    <section class="pad tint"><div class="in inside"><h2>What is inside</h2><ul class="lit">@foreach ($product->featureList() as $feature)<li>{{ $feature }}</li>@endforeach</ul></div></section>
  @endif

  <section class="in read solo"><div class="prose">
    @if ($product->description)
      {{-- Written by a signed-in admin, stored and shown as HTML. --}}
      {!! $product->description !!}
    @else
      <p>{{ $product->summary }}</p>
    @endif
    @if ($product->techList())<p>Built with {{ implode(', ', $product->techList()) }}.</p>@endif
  </div></section>

  @if ($product->images->isNotEmpty())
    <section class="in tail stills" aria-label="Screens">
      @foreach ($product->images as $image)<img class="shot" src="{{ $image->url() }}" alt="{{ $image->alt ?: $product->name.' screenshot' }}" loading="lazy" />@endforeach
    </section>
  @endif

  @if ($more->isNotEmpty())
    <div class="in"><div class="more"><h2>More products</h2>@include('pages.products.cards', ['products' => $more])</div></div>
  @endif
@endsection
