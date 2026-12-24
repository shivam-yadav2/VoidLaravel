@extends('layouts.app')

@section('content')
  <section class="head sun"><div class="in">
    <h1>Shops we run ourselves</h1>
    <p class="big">Our own software: designed, built and operated by the same team.</p>
  </div></section>

  @forelse ($products as $product)
    <section class="prod" id="{{ $product->slug }}"><div class="in two">
      <div>
        <small>{{ implode(', ', array_filter([$product->category, $product->statusLabel()])) }}</small>
        <h2>{{ $product->name }}</h2>
        <p class="big">{{ $product->summary }}</p>
        <div class="row">
          <a class="btn k" href="{{ route('products.show', $product) }}">See how it works</a>
          @if ($product->product_url)<a class="btn ol" href="{{ $product->product_url }}">{{ $product->ctaLabel() }}</a>@endif
        </div>
      </div>
      @if ($cover = $product->coverUrl() ?? $product->images->first()?->url())
        <img class="shot" src="{{ $cover }}" alt="{{ $product->cover_image_alt ?: $product->name }}" loading="lazy" />
      @endif
    </div></section>
  @empty
    <section><div class="in">
      <h2>The next one is being built</h2>
      <p class="big">Want early access or a demo? Tell us what you need.</p>
      <a class="btn y" href="{{ route('contact') }}">Talk to us</a>
    </div></section>
  @endforelse
@endsection
