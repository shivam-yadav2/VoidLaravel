@extends('layouts.app')

@section('content')
  <section class="in top"><h1>Products</h1><p class="lead">Our own software: designed, built and run by the same team.</p></section>
  <section class="in tail">
    @if ($products->isEmpty())
      <p class="lead">The next one is being built. <a href="{{ route('contact') }}">Tell us what you need</a> and get early access.</p>
    @else
      @include('pages.products.cards')
    @endif
  </section>
@endsection
