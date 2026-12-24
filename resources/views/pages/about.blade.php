@extends('layouts.app')

@section('content')
  <section class="head"><div class="in"><h1>{{ $copy->about_title }}</h1></div></section>

  <section class="story"><div class="in two">
    <p class="lead">{{ $copy->about_lead }}</p>
    <div>
      @foreach ($copy->lines('about_story') as $paragraph)<p>{{ $paragraph }}</p>@endforeach
    </div>
  </div></section>

  @if ($values->isNotEmpty())
    <section class="vals"><div class="in">
      <h2>{{ $copy->about_values_title }}</h2>
      <ul>@foreach ($values as $value)<li><h3>{{ $value->title }}</h3><p>{{ $value->description }}</p></li>@endforeach</ul>
    </div></section>
  @endif

  {{-- Numbers from Admin → Stats. Hidden when there are none. --}}
  @if ($stats->isNotEmpty())
    <section class="nums"><div class="in">
      <dl>@foreach ($stats as $stat)<div><dt>{{ $stat->label }}</dt><dd>{{ $stat->value }}</dd></div>@endforeach</dl>
    </div></section>
  @endif
@endsection
