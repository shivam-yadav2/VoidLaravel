@extends('admin.layout')

@section('title', $heading)

@section('content')
  <div class="adm-page-head">
    <div>
      <h1>{{ $heading }}</h1>
      <p class="adm-muted">{{ $intro }}</p>
    </div>
  </div>

  <form method="POST" action="{{ $screen === 'settings' ? route('admin.settings.update') : route('admin.seo.settings.update', $screen) }}">
    @csrf
    @method('PUT')

    @foreach ($groups as $groupKey => $group)
      <div class="adm-card" id="{{ $groupKey }}">
        <h2 class="adm-label">{{ $group['label'] }}</h2>

        <div class="adm-grid-2">
          @foreach ($group['fields'] as $key => $field)
            <div class="adm-field {{ in_array($field['type'], ['textarea', 'code'], true) ? 'adm-field--full' : '' }}">
              <label for="s-{{ $key }}">{{ $field['label'] }}</label>

              @if ($field['type'] === 'textarea')
                <textarea id="s-{{ $key }}" name="{{ $key }}" rows="{{ min(12, max(3, substr_count((string) $site->get($key), "\n") + 2)) }}">{{ old($key, $site->get($key)) }}</textarea>
              @elseif ($field['type'] === 'code')
                <textarea id="s-{{ $key }}" name="{{ $key }}" class="adm-code" spellcheck="false" rows="{{ min(16, max(4, substr_count((string) $site->get($key), "\n") + 2)) }}">{{ old($key, $site->get($key)) }}</textarea>
              @elseif ($field['type'] === 'select')
                <select id="s-{{ $key }}" name="{{ $key }}">
                  @foreach ($field['options'] as $option => $name)<option value="{{ $option }}" @selected(old($key, $site->get($key)) === $option)>{{ $name }}</option>@endforeach
                </select>
              @elseif ($field['type'] === 'toggle')
                <input type="hidden" name="{{ $key }}" value="0" />
                <div class="adm-check"><input id="s-{{ $key }}" type="checkbox" name="{{ $key }}" value="1" @checked(old($key, $site->get($key))) /> <span>On</span></div>
              @else
                <input
                  id="s-{{ $key }}"
                  name="{{ $key }}"
                  type="{{ $field['type'] === 'url' ? 'url' : ($field['type'] === 'email' ? 'email' : 'text') }}"
                  value="{{ old($key, $site->get($key)) }}"
                />
              @endif

              @isset($field['help'])
                <span class="adm-help">{{ $field['help'] }}</span>
              @endisset
              @error($key)<span class="adm-field-error">{{ $message }}</span>@enderror
            </div>
          @endforeach
        </div>
        @if ($groupKey === 'search')
          <p class="adm-help"><a href="{{ url('/robots.txt') }}" target="_blank" rel="noopener" class="adm-link">robots.txt</a>, <a href="{{ url('/sitemap.xml') }}" target="_blank" rel="noopener" class="adm-link">sitemap.xml</a> and <a href="{{ url('/llms.txt') }}" target="_blank" rel="noopener" class="adm-link">llms.txt</a> (a plain list of pages for AI search) are written for you. Give Google the sitemap address once, in Search Console.</p>
        @endif
        @if ($groupKey === 'emails')
          @if (in_array($mailer, ['log', 'array'], true))
            <p class="adm-help adm-due">Emails are not being sent yet: this server has no mail account. Add the MAIL_* lines to .env, see DEPLOYMENT.md.</p>
          @endif
          <button type="submit" form="test-mail" class="adm-btn">Send a test email</button>
          <span class="adm-help">Save first if you changed the address.</span>
        @endif
      </div>
    @endforeach

    <div class="adm-save"><button type="submit" class="adm-btn adm-btn--primary">Save settings</button></div>
  </form>
  @if ($screen === 'settings')<form method="POST" action="{{ route('admin.settings.test-mail') }}" id="test-mail">@csrf</form>@endif
@endsection
