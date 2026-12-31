{{-- The last scene of a page: lights come up on the object (resources/js/talk.js). --}}
<section id="talk">
  <img src="{{ asset('block/dark.webp') }}" alt="" loading="lazy" width="1760" height="990" />
  <div class="off" id="off"></div><div class="beam"></div><canvas id="motes"></canvas>
  <div class="in">
    <h2>{{ $copy->closing_title }}</h2>
    <div class="row"><a class="btn" href="{{ route('contact') }}">Start a project</a><a class="go" href="mailto:{{ $site->contact_email }}">{{ $site->contact_email }}</a></div>
  </div>
</section>
