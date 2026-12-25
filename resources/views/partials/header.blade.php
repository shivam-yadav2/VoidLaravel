<header class="top">
  <a class="logo" href="{{ route('home') }}" aria-label="{{ $site->site_name }}, home">
    <svg viewBox="60 84 1190 642" aria-hidden="true"><path class="v" d="M68 92H243L430 555 625 92H797L513 718H350zM330 92H530L430 320z"/><path class="l" d="M850 135Q870 92 905 92H1045L835 545H735Q690 548 655 580zM585 718Q655 562 760 562H1242Q1190 718 1100 718z"/></svg>
    <b>Voidlayer</b>
  </a>
  <nav id="nav" aria-label="Main">
    @foreach ($menu as $link)
      <a href="{{ $link['url'] }}" @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
    @endforeach
    <a class="ask-link" href="{{ route('contact') }}">Start a project</a>
  </nav>
  <a class="btn y" href="{{ route('contact') }}">Start a project</a>
  <button type="button" id="burger" aria-label="Menu" aria-expanded="false" aria-controls="nav"><i></i><i></i></button>
</header>
