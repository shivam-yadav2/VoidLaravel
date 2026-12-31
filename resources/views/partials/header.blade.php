<header><div class="in">
  <a class="logo" href="{{ route('home') }}" aria-label="Voidlayer, home">@include('partials.logo')</a>
  <nav id="nav" aria-label="Main">
    @foreach ($menu as $link)
      <a href="{{ $link['url'] }}" @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
    @endforeach
  </nav>
  <a class="btn" href="{{ route('contact') }}">Start a project</a>
  <button type="button" id="menu" aria-expanded="false" aria-controls="nav">Menu</button>
</div></header>
