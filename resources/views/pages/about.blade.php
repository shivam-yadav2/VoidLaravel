@extends('layouts.app')

@section('content')
  <section class="head"><div class="in"><h1>One small, senior team, start to finish</h1></div></section>

  <section class="story"><div class="in two">
    <p class="lead">Voidlayer started because good businesses were running on spreadsheets, notebooks and somebody's memory.</p>
    <div>
      <p>So we began building software that fits how people already work. One team takes a project from the first conversation to the day it goes live, and the same team supports it afterwards.</p>
      <p>The same businesses often have a beautiful shop and a website that looks like everyone else's. That is why there is a lane on our home page. The shopfront and the back office belong together, and we build both.</p>
    </div>
  </div></section>

  @if ($values->isNotEmpty())
    <section class="vals"><div class="in">
      <h2>How we like to work</h2>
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
