@extends('layouts.app')

@section('content')
  <section class="head"><div class="in">
    <h1>{{ $activeCategory?->name ?? 'Journal' }}</h1>
    <p class="big">{{ $activeCategory?->description ?: 'Plain guides to running a business on better software.' }}</p>
  </div></section>

  <section class="posts"><div class="in">
    <div class="finder">
      <nav class="chips" aria-label="Topics">
        <a href="{{ route('blog.index') }}" @unless ($activeCategory) aria-current="page" @endunless>All</a>
        @foreach ($categories->where('posts_count', '>', 0) as $category)
          <a href="{{ route('blog.category', $category) }}" @if ($activeCategory?->id === $category->id) aria-current="page" @endif>{{ $category->name }}</a>
        @endforeach
      </nav>
      <form method="GET" action="{{ route('blog.index') }}" role="search">
        <input type="search" name="q" value="{{ $q }}" maxlength="100" placeholder="Search the journal" aria-label="Search the journal" />
        <button class="btn k" type="submit">Search</button>
      </form>
    </div>

    @forelse ($posts as $post)
      <a class="post" href="{{ route('blog.show', $post) }}"><b>{{ $post->title }}</b><span>{{ $post->category?->name ?? $post->published_at->displayTz()->format('d M Y') }}</span></a>
    @empty
      <p class="big">{{ $q ? 'Nothing matches that search. Try another word.' : 'The first post is on its way.' }}</p>
    @endforelse

    @if ($posts->hasPages())
      <nav class="pager" aria-label="Pages">
        @if ($posts->previousPageUrl())<a class="btn ol" rel="prev" href="{{ $posts->previousPageUrl() }}">Newer</a>@endif
        <span>Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
        @if ($posts->nextPageUrl())<a class="btn ol" rel="next" href="{{ $posts->nextPageUrl() }}">Older</a>@endif
      </nav>
    @endif
  </div></section>
@endsection
