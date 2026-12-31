{{-- Each item: route (or [route, screen]), active when, label, icon. Editors don't see what they can't
     open: a link that ends in "forbidden" only reads as a bug. --}}
@php
    $groups = [
        '' => [
            ['admin.dashboard', 'admin.dashboard', 'Dashboard', '<rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>'],
            ['admin.leads.index', 'admin.leads.*', 'Leads', '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11Z"/>'],
            ['admin.quotes.index', 'admin.quotes.*', 'Quotations', '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M9 11h6"/><path d="M9 14h6"/><path d="M10 11c4 0 4 5 0 5l3 3"/>'],
            ['admin.report', 'admin.report', 'Report', '<path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20H2"/>'],
        ],
        'Website' => [
            ['admin.text.edit', 'admin.text.*', 'Website text', '<path d="M4 7V5h16v2"/><path d="M12 5v14"/><path d="M9 19h6"/>'],
            ['admin.pages.index', 'admin.pages.*', 'Pages', '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M9 13h6"/><path d="M9 17h6"/>'],
            ['admin.products.index', 'admin.products.*', 'Products', '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.27 6.96 12 12.01l8.73-5.05"/><path d="M12 22.08V12"/>'],
            ['admin.work.index', 'admin.work.*', 'Work', '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/>'],
            ['admin.testimonials.index', 'admin.testimonials.*', 'Testimonials', '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/>'],
            ['admin.faqs.index', 'admin.faqs.*', 'FAQs', '<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 0 1 5 0c0 1.5-2.5 2-2.5 3.5"/><path d="M12 17h.01"/>'],
            ['admin.media.index', 'admin.media.*', 'Media library', '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>'],
        ],
        'Blog' => [
            ['admin.posts.index', 'admin.posts.*', 'Posts', '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9Z"/><path d="M14 3v6h6"/><path d="M9 13h6"/><path d="M9 17h4"/>'],
            ['admin.categories.index', 'admin.categories.*', 'Categories', '<path d="M20.59 13.41 12 22l-9-9 8.59-8.59A2 2 0 0 1 13 4h6a1 1 0 0 1 1 1v6a2 2 0 0 1-.41 1.41Z"/><circle cx="16.5" cy="7.5" r="1.5"/>'],
        ],
        ...(auth()->user()->isAdmin() ? ['SEO' => [
            ['admin.seo.index', ['admin.seo.index', 'admin.seo.edit'], 'Pages and schema', '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>'],
            [['admin.seo.settings', 'tracking'], [], 'Tracking', '<path d="M3 17l5-6 4 3 6-8"/><path d="M14 6h4v4"/><path d="M3 21h18"/>'],
            [['admin.seo.settings', 'business'], [], 'Business details', '<path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>'],
            [['admin.seo.settings', 'google'], [], 'Google and robots', '<path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6l8-3Z"/><path d="m9 12 2 2 4-4"/>'],
            ['admin.redirects.index', 'admin.redirects.*', 'Redirects', '<path d="M4 7h11a4 4 0 0 1 0 8H8"/><path d="m11 12-3 3 3 3"/>'],
            ['admin.seo.missing', 'admin.seo.missing', 'Missing pages', '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="m10 12 4 5"/><path d="m14 12-4 5"/>'],
            ['admin.seo.check', 'admin.seo.check', 'SEO check', '<path d="M9 6h12"/><path d="M9 12h12"/><path d="M9 18h12"/><path d="m3 6 1 1 2-2"/><path d="m3 12 1 1 2-2"/><path d="m3 18 1 1 2-2"/>'],
        ]] : []),
        'Setup' => [
            ...(auth()->user()->isAdmin() ? [
                ['admin.settings.edit', 'admin.settings.*', 'Settings', '<path d="M4 6h10"/><circle cx="17" cy="6" r="2"/><path d="M4 12h4"/><circle cx="11" cy="12" r="2"/><path d="M15 12h5"/><path d="M4 18h10"/><circle cx="17" cy="18" r="2"/>'],
                ['admin.users.index', 'admin.users.*', 'Team', '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
            ] : []),
            ['admin.security', 'admin.security*', 'Security', '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>'],
        ],
    ];
    $unread = \App\Models\Lead::whereNull('read_at')->count();
@endphp

<nav class="adm-nav" aria-label="Admin">
  @foreach ($groups as $heading => $items)
    @if ($heading)<span class="adm-nav__heading">{{ $heading }}</span>@endif
    @foreach ($items as [$route, $match, $label, $icon])
      @php
        [$name, $screen] = [...(array) $route, null];
        $active = $screen ? request()->routeIs($name) && request()->route('screen') === $screen : request()->routeIs($match);
      @endphp
      <a href="{{ route($name, $screen ?? []) }}" @if ($active) class="is-active" aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg>
        {{ $label }}
        @if ($route === 'admin.leads.index' && $unread)<span class="adm-nav__count" title="Unread">{{ $unread }}</span>@endif
      </a>
    @endforeach
  @endforeach
</nav>
