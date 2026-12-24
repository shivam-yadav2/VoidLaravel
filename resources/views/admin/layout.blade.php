<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <link rel="icon" href="{{ asset('site/img/mark.svg') }}" />
    <title>@yield('title', 'Admin') · {{ $site->site_name }}</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Anek+Latin:wght@400..700&family=Bungee&display=swap" />
    {{-- Not built by Vite, so the file's own mtime tells browsers it changed. --}}
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v={{ @filemtime(public_path('assets/css/admin.css')) }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/admin-forms.css') }}?v={{ @filemtime(public_path('assets/css/admin-forms.css')) }}" />
  </head>
  <body>
    @auth

      <div class="adm-mobile-bar">
        <button type="button" class="adm-mobile-toggle" data-sidebar-toggle aria-label="Toggle menu">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <a href="{{ route('admin.dashboard') }}" class="adm-brand">
          <img src="{{ asset('site/img/mark.svg') }}" alt="" />
          <span>{{ $site->site_name }}</span>
        </a>
      </div>

      <div class="adm-sidebar-overlay" data-sidebar-overlay data-sidebar-toggle></div>

      <aside class="adm-sidebar" data-sidebar>
        <a href="{{ route('admin.dashboard') }}" class="adm-brand">
          <img src="{{ asset('site/img/mark.svg') }}" alt="" />
          <span>{{ $site->site_name }}</span>
        </a>
        <div class="adm-awning" aria-hidden="true"></div>

        @include('admin.partials.nav')

        <div class="adm-sidebar__footer">
          <a href="{{ url('/') }}" target="_blank" rel="noopener" class="adm-sidebar__link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
            View site
          </a>

          <div class="adm-sidebar__user">
            <span class="adm-user">{{ auth()->user()->email }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
              @csrf
              <button type="submit" class="adm-sidebar__link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                Log out
              </button>
            </form>
          </div>
        </div>
      </aside>
    @endauth

    <main class="adm-main {{ auth()->check() ? '' : 'adm-main--bare' }}">
      @if (request()->boolean('upload_too_large'))
        <div class="adm-alert adm-alert--error">
          Nothing was saved: the files you uploaded were larger than this server accepts in one go
          ({{ \App\Support\UploadLimit::postHuman() }} in total). Upload fewer or smaller files — for product videos, a YouTube or Vimeo link avoids the limit entirely.
        </div>
      @endif
      @if (session('admin_success'))
        <div class="adm-alert adm-alert--success">{{ session('admin_success') }}</div>
      @endif
      @if (session('admin_error'))
        <div class="adm-alert adm-alert--error">{{ session('admin_error') }}</div>
      @endif
      @if ($errors->any() && ! request()->routeIs('login'))
        <div class="adm-alert adm-alert--error">
          <strong>Please fix the following:</strong>
          <ul class="adm-error-list">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </main>

    @auth
      <script>
        document.querySelectorAll('[data-sidebar-toggle]').forEach(function (el) {
          el.addEventListener('click', function () {
            document.querySelector('[data-sidebar]').classList.toggle('is-open');
            document.querySelector('[data-sidebar-overlay]').classList.toggle('is-open');
            document.body.classList.toggle('adm-no-scroll');
          });
        });
      </script>
    @endauth

    @stack('scripts')
  </body>
</html>
