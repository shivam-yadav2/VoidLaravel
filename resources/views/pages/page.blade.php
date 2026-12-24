@extends('layouts.app')

{{-- Admin-managed page (privacy policy, terms, …). --}}
@section('content')
  <section class="head"><div class="in">
    <h1>{{ $page->title }}</h1>
    <p class="by">Last updated {{ $page->updated_at->displayTz()->format('d F Y') }}</p>
  </div></section>

  <section class="read"><div class="in">
    <div class="prose">
      {{-- Written by a signed-in admin, stored and shown as HTML. --}}
      {!! $page->content !!}
    </div>
    <aside class="card">
      <h2>Questions?</h2>
      <p>Write to <a href="mailto:{{ $site->contact_email }}">{{ $site->contact_email }}</a>. We reply within one business day.</p>
    </aside>
  </div></section>
@endsection
