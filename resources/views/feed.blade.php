<?php echo '<?xml version="1.0" encoding="UTF-8"?>'."\n"; ?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
  <channel>
    <title>{{ $site->site_name }}, {{ $copy->journal_title }}</title>
    <link>{{ route('blog.index') }}</link>
    <description>{{ $copy->journal_text }}</description>
    <language>en-in</language>
    <atom:link href="{{ route('blog.feed') }}" rel="self" type="application/rss+xml" />
@foreach ($posts as $post)
    <item>
      <title>{{ $post->title }}</title>
      <link>{{ route('blog.show', $post) }}</link>
      <guid isPermaLink="true">{{ route('blog.show', $post) }}</guid>
      <pubDate>{{ $post->published_at->toRssString() }}</pubDate>
@if ($post->category)
      <category>{{ $post->category->name }}</category>
@endif
      <description>{{ $post->excerpt ?: $post->metaDescription() }}</description>
    </item>
@endforeach
  </channel>
</rss>
