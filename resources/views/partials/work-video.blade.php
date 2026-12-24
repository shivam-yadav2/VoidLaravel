{{-- Plays while it is on screen; nothing is downloaded before that. --}}
@if ($work->videoUrl())
  <video muted loop playsinline preload="none" width="960" height="600" aria-hidden="true" tabindex="-1"
         {{ $eager ? 'poster' : 'data-poster' }}="{{ $work->posterUrl() }}"
         data-src="{{ $work->videoUrl($size) }}" data-src-small="{{ $work->videoUrl('small') }}"></video>
@elseif ($work->posterUrl())
  <img src="{{ $work->posterUrl() }}" alt="" width="960" height="600" @unless ($eager) loading="lazy" @endunless />
@endif
