@extends('layouts.app')

@section('content')
  <section class="in top"><h1>{{ $copy->work_title }}</h1><p class="lead">{{ $copy->work_text }}</p></section>
  <section class="in tail">
    @if ($works->isEmpty())
      <p class="lead">Nothing to show yet. <a href="{{ route('contact') }}">Ask us what we are working on.</a></p>
    @else
      <div class="cards">
        @foreach ($works as $work)
          <a class="card work" href="{{ route('work.show', $work) }}"><img src="{{ $work->posterUrl() ?? asset('block/t_site.webp') }}" alt="" loading="lazy" width="1600" height="1000" /><b>{{ $work->name }}</b><em>{{ $work->intro() }}</em></a>
        @endforeach
      </div>
    @endif
  </section>
@endsection
