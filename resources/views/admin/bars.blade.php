{{-- One list of names with a bar each. $rows: name => number, largest first. --}}
@if ($rows->sum() === 0)
  <p class="adm-muted">{{ $none }}</p>
@else
  <ul class="adm-bars">
    @foreach ($rows as $name => $n)
      <li style="--w: {{ round($n / max(1, $rows->max()) * 100, 1) }}%">
        <span class="adm-bars__name" title="{{ $name }}">{{ $name }}</span>
        <span class="adm-bars__n">{{ number_format($n) }}</span>
      </li>
    @endforeach
  </ul>
@endif
