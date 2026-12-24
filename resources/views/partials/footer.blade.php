<footer class="foot">
  <div class="in">
    <div class="cta">
      <h2>The lane has room for one more</h2>
      <a class="btn y" href="{{ route('contact') }}">Start a project</a>
    </div>
    <div class="cols">
      <div>
        <h3>Visit</h3>
        <address>{{ $site->contact_address }}<br />{{ $site->contact_hours }}</address>
      </div>
      <div>
        <h3>Talk</h3>
        <a href="mailto:{{ $site->contact_email }}">{{ $site->contact_email }}</a>
        @if ($site->has('contact_phone'))
          <a href="{{ $site->social_whatsapp ?: 'tel:'.$site->contact_phone_link }}">{{ $site->contact_phone }}</a>
        @endif
      </div>
      <div>
        <h3>Look around</h3>
        @foreach ($menu as $link)
          <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
        @endforeach
      </div>
      <div>
        <h3>Follow</h3>
        @foreach (['social_instagram' => 'Instagram', 'social_linkedin' => 'LinkedIn', 'social_facebook' => 'Facebook', 'social_twitter' => 'X'] as $key => $label)
          @if ($site->has($key))
            <a href="{{ $site->$key }}" target="_blank" rel="noopener noreferrer">{{ $label }}</a>
          @endif
        @endforeach
      </div>
    </div>
  </div>
  <p class="sign" aria-hidden="true">VOIDLAYER</p>
  <div class="in legal">
    <span>&copy; {{ date('Y') }} {{ $site->site_name }}. Portfolio brands are samples.</span>
    @foreach ($footerPages as $footerPage)
      <a href="{{ route('page.show', $footerPage) }}">{{ $footerPage->title }}</a>
    @endforeach
  </div>
</footer>
