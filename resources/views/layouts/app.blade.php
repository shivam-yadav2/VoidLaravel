<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#2741d0" />
    <link rel="icon" href="{{ asset('site/img/mark.svg') }}" type="image/svg+xml" />
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}" />
    @include('partials.seo')

    {{-- Browsers only download the families a page actually uses. The ones
         after Bungee Shade are the lettering of the portfolio brands
         (App\Models\Work::FONTS). --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Anek+Latin:wdth,wght@75..125,400..800&family=Bungee&family=Bungee+Shade&family=Caprasimo&family=Cormorant+Garamond:wght@700&family=Kalnia:wght@700&family=Modak&family=Rozha+One&family=Yatra+One&display=swap" />

    @stack('head')
    @vite(['resources/css/site.css', 'resources/js/site.js'])

    @include('partials.tracking-head')
  </head>
  <body>
    <a class="skip" href="#main">Skip to content</a>
    @include('partials.header')

    <main id="main">
      @yield('content')
    </main>

    @include('partials.footer')

    @if (\App\Support\Draft::previewing())
      <p class="draft-bar" role="status">Draft preview. Visitors can't open this page yet.</p>
    @endif

    @stack('scripts')

    @include('partials.tracking-body')
  </body>
</html>
