@extends('admin.layout')

@section('title', 'Report')

@section('content')
  <div class="adm-page-head">
    <div>
      <h1>Report</h1>
      <p class="adm-muted">Last {{ $days }} days. Your team's own visits and bots are left out.</p>
    </div>
    <div class="adm-tabs" style="margin: 0">
      @foreach (\App\Http\Controllers\Admin\ReportController::RANGES as $range => $label)
        <a href="{{ route('admin.report', ['days' => $range]) }}" class="adm-tab {{ $range === $days ? 'is-active' : '' }}">{{ $label }}</a>
      @endforeach
    </div>
  </div>

  @php $total = $visits->sum(); $top = max(1, $visits->max()); $won = $leads->where('status', 'won')->count(); @endphp

  <div class="adm-stat-grid">
    @foreach ([
      ['Visits', number_format($total)],
      ['Leads', $leads->count()],
      ['Leads per 100 visits', $total ? round($leads->count() / $total * 100, 1) : '0'],
      ['Won', $won],
    ] as [$label, $value])
      <div class="adm-stat-card">
        <span class="adm-stat-card__label">{{ $label }}</span>
        <span class="adm-stat-card__value">{{ $value }}</span>
      </div>
    @endforeach
  </div>

  <div class="adm-card">
    <h2 class="adm-label">Visits a day</h2>
    @if ($total === 0)
      <p class="adm-muted">No visits counted yet. Counting began when this version went live.</p>
    @else
      <div class="adm-chart" role="img" aria-label="Visits a day, {{ $total }} in total, at most {{ $top }} on one day">
        <span class="adm-chart__max">{{ $top }}</span>
        @foreach ($visits as $day => $n)
          <i style="--h: {{ round($n / $top * 100, 1) }}%" data-tip="{{ \Illuminate\Support\Carbon::parse($day)->format('d M') }}: {{ $n }}"></i>
        @endforeach
      </div>
      <div class="adm-chart__days">
        <span>{{ \Illuminate\Support\Carbon::parse($visits->keys()->first())->format('d M') }}</span>
        <span>Today</span>
      </div>
      <details class="adm-chart__table">
        <summary>See the numbers</summary>
        <table class="adm-table">
          <thead><tr><th>Day</th><th>Visits</th></tr></thead>
          <tbody>
            @foreach ($visits->reverse() as $day => $n)
              <tr><td>{{ \Illuminate\Support\Carbon::parse($day)->format('D, d M Y') }}</td><td>{{ $n }}</td></tr>
            @endforeach
          </tbody>
        </table>
      </details>
    @endif
  </div>

  <div class="adm-columns">
    <div class="adm-card">
      <h2 class="adm-label">Most viewed projects</h2>
      @include('admin.bars', ['rows' => $projects, 'none' => 'No project pages opened yet.'])
    </div>
    <div class="adm-card">
      <h2 class="adm-label">Page a lead was on before writing</h2>
      @include('admin.bars', ['rows' => $leadPages, 'none' => 'No leads in these days.'])
    </div>
    <div class="adm-card">
      <h2 class="adm-label">Where visits come from</h2>
      @include('admin.bars', ['rows' => $sources, 'none' => 'No visits yet.'])
      <p class="adm-help">Add ?utm_source=instagram to a link you share to see it here by name.</p>
    </div>
    <div class="adm-card">
      <h2 class="adm-label">Where leads come from</h2>
      @include('admin.bars', ['rows' => $leadSources, 'none' => 'No leads in these days.'])
    </div>
    <div class="adm-card">
      <h2 class="adm-label">Other pages</h2>
      @include('admin.bars', ['rows' => $pages, 'none' => 'No pages opened yet.'])
    </div>
    <div class="adm-card">
      <h2 class="adm-label">Where these leads stand</h2>
      @include('admin.bars', ['rows' => $stages, 'none' => 'No leads in these days.'])
    </div>
  </div>
@endsection
