@php($meta = \App\Support\Seo::for($seo ?? null))
<!doctype html>
<html lang="en-IN">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $meta->title }}</title>
    <meta name="description" content="{{ $meta->description }}" />
    <meta name="robots" content="{{ $meta->robots }}" />
    <link rel="canonical" href="{{ $meta->canonical }}" />
    @foreach ($meta->openGraph() as $name => $value)
      <meta property="{{ $name }}" content="{{ $value }}" />
    @endforeach
    <meta name="twitter:card" content="summary_large_image" />
    @foreach ($meta->verification() as $name => $value)
      <meta name="{{ $name }}" content="{{ $value }}" />
    @endforeach
    <meta name="theme-color" content="@yield('theme', '#f3f4f6')" />
    <link rel="icon" href="{{ asset('site/img/mark.svg') }}" type="image/svg+xml" />
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}" />
    <link rel="alternate" type="application/rss+xml" title="{{ $site->site_name }}, Journal" href="{{ route('blog.feed') }}" />
    <link rel="preload" href="/block/geist.woff2" as="font" type="font/woff2" crossorigin />
    @stack('head')
    @vite('resources/css/site.css')
    <script type="application/ld+json">{!! $meta->jsonLd() !!}</script>
    @include('partials.tracking-head')
  </head>
  <body>
    @include('partials.tracking-body-start')
    <a class="skip" href="#main">Skip to content</a>
    @include('partials.header')

    <main id="main">
      @yield('content')
    </main>

    @if ($closing ?? true)
      @include('partials.closing')
    @endif
    @include('partials.footer')

    @if (\App\Support\Draft::previewing())
      <p class="draft-bar" role="status">Preview. Visitors can’t open this page.</p>
    @endif

    @vite('resources/js/site.js')
    @stack('scripts')
    @include('partials.tracking-body')
  </body>
</html>
