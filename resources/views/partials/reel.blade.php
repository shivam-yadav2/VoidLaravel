{{-- A vertical reel. The video is only fetched when someone presses play. --}}
<button type="button" class="fr" data-reel="{{ $reel->url() }}" aria-label="Play the {{ $reel->label ?: 'project' }} reel">
  @if ($reel->posterUrl())
    <img src="{{ $reel->posterUrl() }}" alt="" loading="lazy" width="608" height="1080" />
  @endif
</button>
