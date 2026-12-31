@extends('layouts.app')

@section('content')
  <article class="art">
    <div class="bar" id="bar"></div>
    <div class="in top">
      <a class="back" href="{{ route('blog.index') }}">Journal</a>
      <h1>{{ $post->heading() }}</h1>
      @if ($post->standfirst)<p class="lead">{{ $post->standfirst }}</p>@endif
      @php($published = ($post->published_at ?? now())->displayTz())
      <p class="by"><time datetime="{{ $published->toDateString() }}">{{ $published->format('j F Y') }}</time>, {{ $post->readingMinutes() }} minute read</p>
    </div>
    <div class="in"><img class="cover" src="{{ $post->coverUrl() }}" alt="{{ $post->featured_image ? $post->featured_image_alt : '' }}" width="1200" height="900" fetchpriority="high" /></div>
    @include('partials.reading', ['label' => 'In this guide', 'share' => ['title' => $post->title, 'url' => route('blog.show', $post)]])
  </article>

  @if ($related->isNotEmpty())
    <div class="in"><div class="more"><h2>Keep reading</h2><div class="cards three">
      @foreach ($related as $item)
        <a class="card" href="{{ route('blog.show', $item) }}"><img src="{{ $item->coverUrl() }}" alt="" loading="lazy" width="1200" height="900" /><b>{{ $item->heading() }}</b><span>{{ $item->readingMinutes() }} minute read</span></a>
      @endforeach
    </div></div></div>
  @endif
@endsection
