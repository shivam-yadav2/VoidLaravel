@extends('layouts.app')

@section('content')
  <article>
    <section class="head"><div class="in">
      <nav class="crumbs" aria-label="Breadcrumb">
        <a href="{{ route('blog.index') }}">Journal</a>
        @if ($post->category)<a href="{{ route('blog.category', $post->category) }}">{{ $post->category->name }}</a>@endif
      </nav>
      <h1 class="long">{{ $post->title }}</h1>
      <p class="by">
        @php $published = ($post->published_at ?? now())->displayTz(); @endphp
        <time datetime="{{ $published->toDateString() }}">{{ $published->format('d F Y') }}</time>,
        {{ $post->readingMinutes() }} minute read{{ $post->author ? ', by '.$post->author->name : '' }}
      </p>
    </div></section>

    <section class="read"><div class="in">
      @if ($post->imageUrl())
        <img class="lead-img" src="{{ $post->imageUrl() }}" alt="{{ $post->featured_image_alt ?: $post->title }}" />
      @endif
      <div class="prose">
        {{-- Written by a signed-in admin, stored and shown as HTML. --}}
        {!! $post->content !!}
      </div>
      <aside class="card">
        <h2>Have a shop like this?</h2>
        <p>Tell us how it runs today. We reply within one business day.</p>
        <a class="btn k" href="{{ route('contact') }}">Start a project</a>
        <p class="share">Share on
          <a href="https://wa.me/?text={{ urlencode($post->title.' '.route('blog.show', $post)) }}" target="_blank" rel="noopener">WhatsApp</a>,
          <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('blog.show', $post)) }}" target="_blank" rel="noopener">LinkedIn</a> or
          <a href="https://x.com/intent/tweet?url={{ urlencode(route('blog.show', $post)) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener">X</a>
        </p>
      </aside>
    </div></section>
  </article>

  @if ($related->isNotEmpty())
    <section class="posts more"><div class="in">
      <h2>Keep reading</h2>
      @foreach ($related as $item)
        <a class="post" href="{{ route('blog.show', $item) }}"><b>{{ $item->title }}</b><span>{{ $item->category?->name ?? $item->published_at->displayTz()->format('d M Y') }}</span></a>
      @endforeach
    </div></section>
  @endif
@endsection
