@extends('layouts.app')

@section('content')
  <section class="head"><div class="in">
    <h1>{{ $copy->work_title }}</h1>
    <p class="big">{{ $copy->work_text ?: $intro }}</p>
  </div></section>

  <section class="wall" aria-label="Projects">
    @foreach ($works as $work)
      <a href="{{ route('work.show', $work) }}" style="{{ $work->colorStyle() }}">
        <h2 style="{{ $work->fontStyle() }}">{{ $work->signName() }}</h2>
        <p>{{ $work->intro() }}</p>
        <div class="scr">@include('partials.work-video', ['size' => 'medium', 'eager' => $loop->index < 2])</div>
      </a>
    @endforeach
  </section>

  @if ($works->isEmpty())
    <section><div class="in"><p class="big">The shutters are still down. <a href="{{ route('contact') }}">Ask us what we are working on.</a></p></div></section>
  @endif
@endsection
