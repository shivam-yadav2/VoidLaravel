@extends('layouts.app')

@push('head')
  <link rel="preload" href="{{ asset('block/mark_c.webp') }}" as="image" fetchpriority="high" />
@endpush

@section('content')
  {{-- Three pictures of the mark, each lit from another side. The pointer mixes them (resources/js/about.js). --}}
  <section class="mark" id="mark">
    <img src="{{ asset('block/mark_c.webp') }}" alt="The Voidlayer mark, cut from one block of metal" />
    <img src="{{ asset('block/mark_l.webp') }}" alt="" class="add" />
    <img src="{{ asset('block/mark_r.webp') }}" alt="" class="add" />
    <div class="in"><h1>{{ $copy->about_title }}</h1></div>
  </section>

  <section class="say"><div class="in"><p id="why">{{ $copy->about_say }}</p></div></section>

  <section class="pad">
    <div class="in duo">@foreach ($copy->lines('about_story') as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>
    <div class="in">@include('partials.rows', ['rows' => $copy->pairs('about_facts')])</div>
  </section>
@endsection

@push('scripts')
  @vite('resources/js/about.js')
@endpush
