{{-- Shared body for error pages that can safely use the full site layout
     (404 / 419 / 429). Expects $code, $heading, $message. 500 and 503 do NOT
     use this: they must render even when the database is down. --}}
@php($seo = ['title' => $heading, 'description' => $message, 'noindex' => true])
@extends('layouts.app')

@section('content')
  <section class="head lost"><div class="in">
    <p class="code" aria-hidden="true">{{ $code }}</p>
    <h1>{{ $heading }}</h1>
    <p class="big">{{ $message }}</p>
    <div class="row">
      <a class="btn y" href="{{ route('home') }}">Back to the lane</a>
      <a class="btn o" href="{{ route('contact') }}">Contact us</a>
    </div>
    <nav class="try" aria-label="Popular pages">
      @foreach ($menu as $link)<a href="{{ $link['url'] }}">{{ $link['label'] }}</a>@endforeach
    </nav>
  </div></section>
@endsection
