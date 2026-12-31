{{-- Shared body for error pages that can safely use the full site layout
     (404 / 419 / 429). Expects $heading, $message. 500 and 503 do NOT use
     this: they must render even when the database is down. --}}
@php($seo = ['title' => $heading, 'description' => $message, 'noindex' => true])
@extends('layouts.app')

@section('content')
  <section class="in lost">
    <h1>{{ $heading }}</h1>
    <p class="lead">{{ $message }}</p>
    <div class="row"><a class="btn" href="{{ route('home') }}">Go to the home page</a><a class="go" href="{{ route('contact') }}">Contact us</a></div>
    <nav aria-label="Popular pages">@foreach ($menu as $link)<a href="{{ $link['url'] }}">{{ $link['label'] }}</a>@endforeach</nav>
  </section>
@endsection
