@extends('admin.layout')

@section('title', 'Work')

@section('content')
  <div class="adm-page-head">
    <div>
      <h1>Work</h1>
      <p class="adm-muted">{{ $works->count() }} total · {{ $works->where('is_published', true)->count() }} published — shown on the homepage lane and at <a href="{{ route('work.index') }}" target="_blank" rel="noopener" class="adm-link">/work</a></p>
    </div>
    <div class="adm-head-actions">
      <a href="{{ route('admin.work.create') }}" class="adm-btn adm-btn--primary">New project</a>
    </div>
  </div>

  @if ($works->isEmpty())
    <div class="adm-empty">
      <p>No projects yet.</p>
      <p class="adm-muted">Until one is published, the lane shows only your own shop and the empty one.</p>
    </div>
  @else
    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead>
          <tr><th></th><th>Project</th><th>Trade</th><th>Status</th><th>3D shop</th><th>Media</th><th>Order</th><th></th></tr>
        </thead>
        <tbody>
          @foreach ($works as $work)
            <tr>
              <td style="width: 88px">
                @if ($work->posterUrl())
                  <img src="{{ $work->posterUrl() }}" alt="" loading="lazy" style="width: 72px; height: 45px; object-fit: cover; border-radius: 6px;" />
                @endif
              </td>
              <td>
                <a href="{{ route('admin.work.edit', $work) }}" class="adm-link">{{ $work->name }}</a>
                <div class="adm-muted adm-small">/work/{{ $work->slug }}</div>
              </td>
              <td>{{ $work->trade }}</td>
              <td>
                <span class="adm-badge adm-badge--{{ $work->is_published ? 'contacted' : 'archived' }}">{{ $work->is_published ? 'published' : 'draft' }}</span>
                @if ($work->is_concept)<span class="adm-badge adm-badge--new">sample brand</span>@endif
              </td>
              <td class="adm-muted adm-small">{{ $work->shop ? config("lane.shops.{$work->shop}.sign") : 'none' }}</td>
              <td class="adm-muted adm-small">{{ $work->images_count }} {{ Str::plural('image', $work->images_count) }}, {{ $work->reels_count }} {{ Str::plural('reel', $work->reels_count) }}</td>
              <td class="adm-muted adm-small">{{ $work->sort_order }}</td>
              <td class="adm-right">
                @if ($work->is_published)
                  <a href="{{ route('work.show', $work) }}" target="_blank" rel="noopener" class="adm-btn adm-btn--sm">View</a>
                @endif
                <a href="{{ route('admin.work.edit', $work) }}" class="adm-btn adm-btn--sm">Edit</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
@endsection
