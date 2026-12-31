{{-- Questions that open. $pairs: list of [question, answer]. --}}
<section class="pad tint"><div class="in ask"><h2>{{ $heading }}</h2><div>
  @foreach ($pairs as [$question, $answer])
    <details @if ($loop->first) open @endif><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
  @endforeach
</div></div></section>
