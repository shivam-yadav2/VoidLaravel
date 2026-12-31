@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
  @php
    $hour = (int) now()->displayTz()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $todo = array_filter([
      $callsDue->count() ? $callsDue->count().' '.Str::plural('call', $callsDue->count()).' to make today' : null,
      $unreadLeads ? $unreadLeads.' new '.Str::plural('lead', $unreadLeads).' to read' : null,
    ]);
  @endphp

  <section class="adm-hero">
    <div class="adm-hero__obj" aria-hidden="true"><img src="{{ asset('block/shadow.webp') }}" alt="" /><img src="{{ asset('block/l_body.webp') }}" alt="" /><img src="{{ asset('block/l_glass.webp') }}" alt="" /></div>
    <h1>{{ $greeting }}, {{ Str::before(auth()->user()->name, ' ') }}</h1>
    <p>{{ $todo ? implode(' and ', $todo).'.' : 'All leads are read and no calls are due.' }}</p>
    <div class="adm-head-actions">
      <a href="{{ route('admin.leads.index', $callsDue->isNotEmpty() ? ['status' => 'due'] : []) }}" class="adm-btn adm-btn--primary">{{ $callsDue->isNotEmpty() ? 'See today’s calls' : 'Open leads' }}</a>
      <a href="{{ route('admin.posts.create') }}" class="adm-btn">Write a post</a>
    </div>
  </section>

  <div class="adm-stat-grid">
    @foreach ([
      ['Unread leads', $unreadLeads, route('admin.leads.index')],
      ['Leads this week', $leadsThisWeek, route('admin.leads.index')],
      ['Quotes waiting', $quoted, route('admin.leads.index', ['status' => 'quoted'])],
      ['Won so far', $won, route('admin.leads.index', ['status' => 'won'])],
    ] as [$label, $value, $url])
      <a href="{{ $url }}" class="adm-stat-card">
        <span class="adm-stat-card__label">{{ $label }}</span>
        <span class="adm-stat-card__value">{{ $value }}</span>
      </a>
    @endforeach
  </div>

  <div class="adm-detail">
    <div class="adm-detail__main">
      <div class="adm-card">
        <div class="adm-page-head">
          <h2>Latest leads</h2>
          <a href="{{ route('admin.leads.index') }}" class="adm-link">All leads</a>
        </div>

        @if ($recentLeads->isEmpty())
          <p class="adm-muted">No leads yet. Messages from the contact page land here.</p>
        @else
          <div class="adm-table-wrap">
            <table class="adm-table adm-table--stack">
              <thead><tr><th>Name</th><th>Stage</th><th>Received</th></tr></thead>
              <tbody>
                @foreach ($recentLeads as $lead)
                  <tr class="{{ $lead->isUnread() ? 'is-unread' : '' }}">
                    <td class="is-wide">
                      <a href="{{ route('admin.leads.show', $lead) }}" class="adm-link">{{ $lead->name }}</a>
                      <div class="adm-muted adm-small">{{ $lead->company ?: $lead->email }}</div>
                    </td>
                    <td><span class="adm-badge adm-badge--{{ $lead->status }}">{{ $lead->stageName() }}</span></td>
                    <td class="adm-muted adm-small">{{ $lead->created_at->diffForHumans() }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>

    <aside class="adm-detail__side">
      <div class="adm-card">
        <h2 class="adm-label">Call today</h2>
        @if ($callsDue->isEmpty())
          <p class="adm-muted">Nobody to call. Set a next call date on a lead and it shows here on that day.</p>
        @else
          <ul class="adm-simple-list">
            @foreach ($callsDue as $lead)
              <li>
                <a href="{{ route('admin.leads.show', $lead) }}" class="adm-link">{{ $lead->name }}{{ $lead->company ? ', '.$lead->company : '' }}</a>
                <span class="adm-small adm-due">{{ $lead->next_call_on->format('d M') }}</span>
              </li>
            @endforeach
          </ul>
        @endif
      </div>

      <div class="adm-card">
        <h2 class="adm-label">Most read posts</h2>
        @if ($topPosts->isEmpty())
          <p class="adm-muted">No published posts yet.</p>
        @else
          <ul class="adm-simple-list">
            @foreach ($topPosts as $post)
              <li>
                <a href="{{ route('admin.posts.edit', $post) }}" class="adm-link">{{ $post->title }}</a>
                <span class="adm-muted adm-small">{{ $post->views }} {{ Str::plural('view', $post->views) }}</span>
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    </aside>
  </div>
@endsection
