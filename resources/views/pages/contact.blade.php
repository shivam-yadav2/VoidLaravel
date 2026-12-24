@extends('layouts.app')

@php
  // Show the reCAPTCHA box only when the server will check it: both keys set.
  $recaptchaOn = $site->recaptcha_site_key && $site->recaptcha_secret_key;
  $value = fn (string $field) => old($field, $prefill[$field] ?? '');
  $kind = $value('kind') ?: \App\Models\Lead::KINDS[0];
  $budgets = \App\Models\Lead::BUDGETS;
  $budgets = [end($budgets), ...array_slice($budgets, 0, -1)]; // "Not sure yet" first
@endphp

@section('content')
  <section class="head"><div class="in">
    <h1>{{ $copy->contact_title }}</h1>
    <p class="big">{{ $copy->contact_text }}</p>
  </div></section>

  <section class="ask"><div class="in two">
    <form class="ask-form" id="contact-form" method="POST" action="{{ route('contact.store') }}">
      @csrf

      @if (session('contact_success'))
        <p class="note good" role="status">{{ session('contact_success') }}</p>
      @elseif (session('contact_error'))
        <p class="note bad" role="alert">{{ session('contact_error') }}</p>
      @elseif ($errors->any())
        <p class="note bad" role="alert">Something is missing. Please check the fields marked below.</p>
      @endif

      <fieldset>
        <legend>What are you building?</legend>
        <div class="chips">
          @foreach (\App\Models\Lead::KINDS as $i => $option)
            <label for="k{{ $i }}"><input type="radio" name="kind" id="k{{ $i }}" value="{{ $option }}" @checked($kind === $option) /><span>{{ $option }}</span></label>
          @endforeach
        </div>
        @error('kind')<span class="err">{{ $message }}</span>@enderror
      </fieldset>

      <div class="g2">
        <label for="f-name">Your name
          <input id="f-name" name="name" value="{{ $value('name') }}" required maxlength="120" autocomplete="name" @error('name') aria-invalid="true" aria-describedby="e-name" @enderror />
          @error('name')<span class="err" id="e-name">{{ $message }}</span>@enderror
        </label>
        <label for="f-mail">Email
          <input id="f-mail" name="email" type="email" value="{{ $value('email') }}" required maxlength="190" autocomplete="email" @error('email') aria-invalid="true" aria-describedby="e-mail" @enderror />
          @error('email')<span class="err" id="e-mail">{{ $message }}</span>@enderror
        </label>
        <label for="f-tel">Phone or WhatsApp
          <input id="f-tel" name="phone" type="tel" value="{{ $value('phone') }}" maxlength="30" autocomplete="tel" @error('phone') aria-invalid="true" aria-describedby="e-tel" @enderror />
          @error('phone')<span class="err" id="e-tel">{{ $message }}</span>@enderror
        </label>
        <label for="f-co">Business name
          <input id="f-co" name="company" value="{{ $value('company') }}" maxlength="150" autocomplete="organization" />
          @error('company')<span class="err">{{ $message }}</span>@enderror
        </label>
        <label for="f-bud" class="wide">Budget
          <select id="f-bud" name="budget">
            @foreach ($budgets as $option)
              <option @selected($value('budget') === $option)>{{ $option }}</option>
            @endforeach
          </select>
          @error('budget')<span class="err">{{ $message }}</span>@enderror
        </label>
      </div>

      <label for="f-msg">What should it do?
        <textarea id="f-msg" name="brief" rows="5" required maxlength="5000" @error('brief') aria-invalid="true" aria-describedby="e-msg" @enderror>{{ $value('brief') }}</textarea>
        @error('brief')<span class="err" id="e-msg">{{ $message }}</span>@enderror
      </label>

      {{-- Honeypot: people never see it, bots fill it in. --}}
      <div class="hp" aria-hidden="true"><label for="f-web">Website<input id="f-web" name="website" tabindex="-1" autocomplete="off" /></label></div>

      @if ($recaptchaOn)
        <div>
          <div class="g-recaptcha" data-sitekey="{{ $site->recaptcha_site_key }}"></div>
          @error('g-recaptcha-response')<span class="err">{{ $message }}</span>@enderror
        </div>
      @endif

      <button class="btn y" type="submit" data-busy="Sending">Send my message</button>
      <p class="small">We never share your details. See the <a href="{{ route('page.show', 'privacy-policy') }}">privacy policy</a>.</p>
    </form>

    <aside class="card">
      <h2>{{ $copy->contact_aside_title }}</h2>
      <dl>
        @if ($site->has('contact_phone'))
          <div><dt>Phone and WhatsApp</dt><dd><a href="{{ $site->social_whatsapp ?: 'tel:'.$site->contact_phone_link }}">{{ $site->contact_phone }}</a></dd></div>
        @endif
        <div><dt>Email</dt><dd><a href="mailto:{{ $site->contact_email }}">{{ $site->contact_email }}</a></dd></div>
        <div><dt>Open</dt><dd>{{ $site->contact_hours }}</dd></div>
        <div><dt>Studio</dt><dd>{{ $site->contact_address }}</dd></div>
      </dl>
    </aside>
  </div></section>
@endsection

@if ($recaptchaOn)
  @push('scripts')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  @endpush
@endif
