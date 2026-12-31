@extends('layouts.app')

@push('head')
  <link rel="preload" href="{{ asset('block/l_glass.webp') }}" as="image" fetchpriority="high" />
@endpush

@section('content')
  {{-- Each switch adds or removes a part of the object (resources/js/services.js). --}}
  <section class="cfg">
    <div class="rig"><div class="obj" id="rig" aria-hidden="true">
      @include('partials.layers')
      <svg class="plan sig" viewBox="0 0 1400 1060"><g transform="matrix(388.75 136.1 272.21 -194.38 700 530)"><circle/><circle/><circle/></g></svg>
    </div></div>
    <div class="list">
      <div class="svc intro"><h1>{{ $copy->services_title }}</h1><p class="lead">{{ $copy->services_text }}</p></div>
      @foreach ($services as $service)
        <article class="svc" id="{{ $service['key'] }}" data-k="{{ $service['key'] }}">
          <h2>{{ $service['title'] }}</h2>
          <p class="lead">{{ $service['text'] }}</p>
          <ul>@foreach ($service['points'] as $point)<li>{{ $point }}</li>@endforeach</ul>
          <label class="sw"><input type="checkbox" checked /><i></i><span>In my project</span></label>
        </article>
      @endforeach
      <div class="svc sum"><h2>Your project</h2><p class="lead" id="sumt">All seven parts, made by one team.</p><a class="btn" href="{{ route('contact') }}" id="sumb">Start with everything</a></div>
    </div>
  </section>

  <section class="pad"><div class="in">
    <div class="head"><h2>{{ $copy->services_tools_title }}</h2></div>
    @include('partials.rows', ['rows' => $copy->pairs('services_tools'), 'class' => 'tools'])
  </div></section>
@endsection

@push('scripts')
  @vite('resources/js/services.js')
@endpush
