@extends('layouts.app')

{{-- Admin-managed page (privacy policy, terms, …). --}}
@section('content')
  <article class="art legal">
    <div class="in top"><h1>{{ $page->title }}</h1><p class="by">Last updated {{ $page->updated_at->displayTz()->format('j F Y') }}</p></div>
    @include('partials.reading', ['label' => 'On this page'])
  </article>
@endsection
