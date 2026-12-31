@extends('admin.layout')

@section('title', 'SEO, pages')

@section('content')
  <div class="adm-page-head">
    <div>
      <h1>Pages</h1>
      <p class="adm-muted">Title, sharing, Tag Manager and structured data of every page. Open one to change it.</p>
    </div>
    <div class="adm-head-actions">
      <div class="adm-search"><input type="search" id="find" placeholder="Find a page" aria-label="Find a page" /></div>
      <a href="{{ route('admin.seo.check') }}" class="adm-btn adm-btn--primary">Check all pages</a>
    </div>
  </div>

  @foreach ($groups as $name => $items)
    <section class="adm-card" data-group>
      <h2 class="adm-label">{{ $name }}</h2>
      <div class="adm-table-wrap">
        <table class="adm-table adm-table--stack">
          <thead><tr><th>Page</th><th>In Google</th><th>Set here</th></tr></thead>
          <tbody>
            @foreach ($items as ['page' => $page, 'row' => $row, 'title' => $title, 'description' => $description])
              @php
                $long = mb_strlen($title) > 65;
                $short = mb_strlen($description) < 70;
              @endphp
              <tr data-text="{{ Str::lower($page->label.' '.$title.' '.$page->url) }}">
                <td class="is-wide" style="width: 27%">
                  <a href="{{ route('admin.seo.edit', $page->key) }}" class="adm-link">{{ $page->label }}</a>
                  <div class="adm-muted adm-small adm-cut">{{ parse_url($page->url, PHP_URL_PATH) ?: '/' }}</div>
                </td>
                <td class="is-wide">
                  {{ $title }}
                  <div class="adm-muted adm-small">{{ Str::limit($description, 120) }}</div>
                </td>
                <td class="adm-badges">
                  @unless ($page->live)<span class="adm-badge">Draft</span>@endunless
                  @if ($row->noindex)<span class="adm-badge adm-badge--lost">Hidden from Google</span>@endif
                  @if ($long)<span class="adm-badge adm-badge--new" title="{{ mb_strlen($title) }} characters">Long title</span>@endif
                  @if ($short)<span class="adm-badge adm-badge--new" title="{{ mb_strlen($description) }} characters">Short description</span>@endif
                  @if ($row->gtm_mode !== 'site')<span class="adm-badge adm-badge--sent">{{ $row->gtm_mode === 'none' ? 'No GTM' : 'Own GTM' }}</span>@endif
                  @if ($row->schema_blocks || $row->schema_custom)<span class="adm-badge adm-badge--sent">Own schema</span>@endif
                  @if ($row->head_code || $row->body_start_code || $row->body_end_code)<span class="adm-badge adm-badge--sent">Own code</span>@endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>
  @endforeach
@endsection

@push('scripts')
  <script>
    document.getElementById('find').addEventListener('input', function () {
      var word = this.value.trim().toLowerCase();
      document.querySelectorAll('[data-text]').forEach(function (row) { row.hidden = !row.dataset.text.includes(word); });
      document.querySelectorAll('[data-group]').forEach(function (g) { g.hidden = !g.querySelector('[data-text]:not([hidden])'); });
    });
  </script>
@endpush
