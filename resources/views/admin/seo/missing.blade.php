@extends('admin.layout')

@section('title', 'Missing pages')

@section('content')
  <div class="adm-page-head">
    <div>
      <h1>Missing pages</h1>
      <p class="adm-muted">Addresses people or search engines opened that don’t exist. Send the useful ones to a real page; the rest can be ignored.</p>
    </div>
    @if ($missing->isNotEmpty())
      <form method="POST" action="{{ route('admin.seo.missing.destroy') }}" onsubmit="return confirm('Clear the whole list?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="adm-btn">Clear the list</button>
      </form>
    @endif
  </div>

  @if ($missing->isEmpty())
    <div class="adm-empty"><p>Nothing is missing.</p><p class="adm-muted">When someone opens a broken link, it shows up here.</p></div>
  @else
    <datalist id="pages">@foreach ($pages as $page)<option value="{{ parse_url($page->url, PHP_URL_PATH) ?: '/' }}">{{ $page->label }}</option>@endforeach</datalist>
    <div class="adm-table-wrap">
      <table class="adm-table adm-table--stack">
        <thead><tr><th>Address</th><th>Opened</th><th>Send visitors to</th><th></th></tr></thead>
        <tbody>
          @foreach ($missing as $item)
            <tr>
              <td class="is-wide">
                <strong class="adm-break">{{ $item->path }}</strong>
                @if ($item->referrer)<div class="adm-muted adm-small adm-break">Linked from {{ $item->referrer }}</div>@endif
              </td>
              <td class="adm-muted adm-small">{{ $item->hits }} {{ Str::plural('time', $item->hits) }}, last {{ $item->last_seen_at?->diffForHumans() }}</td>
              <td class="is-wide">
                <form method="POST" action="{{ route('admin.redirects.store') }}" class="adm-inline-form">
                  @csrf
                  <input type="hidden" name="from_path" value="{{ $item->path }}" />
                  <input type="hidden" name="status_code" value="301" />
                  <input type="hidden" name="is_active" value="1" />
                  <input type="text" name="to_path" list="pages" placeholder="/services" aria-label="Send {{ $item->path }} to" required />
                  <button type="submit" class="adm-btn adm-btn--sm">Redirect</button>
                </form>
              </td>
              <td class="adm-right">
                <form method="POST" action="{{ route('admin.seo.missing.destroy', $item) }}">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="adm-btn adm-btn--sm">Ignore</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="adm-pagination">{{ $missing->links() }}</div>
  @endif
@endsection
