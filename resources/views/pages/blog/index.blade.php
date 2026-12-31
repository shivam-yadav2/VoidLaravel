@extends('layouts.app')

@section('content')
  <section class="in top">
    <h1>{{ $topic?->name ?? $copy->journal_title }}</h1>
    <p class="lead">{{ $topic?->description ?: $copy->journal_text }}</p>
    <div class="find">
      <nav class="net" id="tags" aria-label="Topics">
        <a href="{{ route('blog.index') }}" @if (! $topic && $q === '') aria-current="page" @endif>All</a>
        @foreach ($topics as $item)
          <a href="{{ route('blog.category', $item) }}" @if ($item->is($topic)) aria-current="page" @endif>{{ $item->label() }}</a>
        @endforeach
      </nav>
      <form class="srch" id="find" method="GET" action="{{ route('blog.index') }}" role="search">
        <svg viewBox="0 0 20 20" aria-hidden="true"><circle cx="8.5" cy="8.5" r="6"/><path d="M13 13l5 5"/></svg>
        <input type="search" id="q" name="q" value="{{ $q }}" maxlength="100" placeholder="Search the guides" aria-label="Search the guides" />
        <button type="submit">Search</button>
      </form>
    </div>
  </section>

  <section class="in tail" id="list" aria-live="polite">
    @if ($posts->isEmpty())
      <p class="none lead">{{ $q !== '' ? 'No guide matches that yet. Try another word, or ask us directly.' : 'The first guide is on its way.' }}</p>
    @else
      <div class="cards">
        @foreach ($posts as $post)
          <a class="card {{ $loop->first ? 'big' : '' }}" href="{{ route('blog.show', $post) }}">
            <img src="{{ $post->coverUrl() }}" alt="" width="1200" height="900" @unless ($loop->first) loading="lazy" @endunless />
            <b>{{ $post->heading() }}</b><em>{{ $post->excerpt ?: $post->standfirst }}</em><span>{{ $post->readingMinutes() }} minute read</span>
          </a>
        @endforeach
      </div>
      @if ($posts->hasPages())
        <nav class="pager" aria-label="Pages">
          @if ($posts->previousPageUrl())<a class="btn" rel="prev" href="{{ $posts->previousPageUrl() }}">Newer</a>@endif
          <span>Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
          @if ($posts->nextPageUrl())<a class="btn" rel="next" href="{{ $posts->nextPageUrl() }}">Older</a>@endif
        </nav>
      @endif
    @endif
  </section>
@endsection

@push('scripts')
  @vite('resources/js/journal.js')
@endpush
