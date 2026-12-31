<footer><div class="in">
  <a class="logo" href="{{ route('home') }}" aria-label="Voidlayer, home">@include('partials.logo')</a>
  <ul>
    @foreach ($menu as $link)<li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>@endforeach
  </ul>
  <ul>
    <li><a href="{{ route('contact') }}">Contact</a></li>
    @foreach ($footerPages as $footerPage)<li><a href="{{ route('page.show', $footerPage) }}">{{ $footerPage->title }}</a></li>@endforeach
  </ul>
  <ul>
    @foreach (\Illuminate\Support\Arr::except($site->socialLinks(), 'WhatsApp') as $name => $url)
      <li><a href="{{ $url }}" target="_blank" rel="noopener">{{ $name }}</a></li>
    @endforeach
    <li>{{ $site->contact_address }}</li>
    <li>{{ $site->contact_hours }}</li>
  </ul>
  <p>© {{ date('Y') }} {{ $site->site_name }}</p>
</div></footer>
