@extends('layouts.app', ['closing' => false])

@php
  // Show the reCAPTCHA box only when the server will check it: both keys set.
  $recaptchaOn = $site->recaptcha_site_key && $site->recaptcha_secret_key;
  $value = fn (string $field) => old($field, $prefill[$field] ?? '');
  $sent = session('contact_success');
  $fields = [
      ['name', 'Your name', 'type=text required maxlength=120 autocomplete=name'],
      ['company', 'Business name', 'type=text maxlength=150 autocomplete=organization'],
      ['email', 'Email', 'type=email required maxlength=190 autocomplete=email'],
      ['phone', 'Phone or WhatsApp', 'type=tel maxlength=30 autocomplete=tel'],
  ];
@endphp

@section('content')
  <section class="talkto in">
    @unless ($sent)
      <div class="top"><h1>{{ $copy->contact_title }}</h1><p class="lead">{{ $copy->contact_text }}</p></div>
    @endunless

    {{-- Every answer adds a layer; sending closes the block (resources/js/contact.js). --}}
    <div class="bench"><div class="obj" id="bench" aria-hidden="true">
      <img class="sh" src="{{ asset('block/shadow.webp') }}" alt="" />
      @include('partials.layers')
    </div></div>

    @if ($sent)
      <div class="done" id="done" tabindex="-1" role="status" data-kind="{{ $sent }}"><h1>{{ $copy->contact_thanks_title }}</h1><p class="lead">{{ $copy->contact_thanks_text }}</p></div>
    @else
      <form id="contact-form" method="POST" action="{{ route('contact.store') }}" novalidate>
        @csrf
        @if (session('contact_error'))
          <p class="errs" role="alert">{{ session('contact_error') }}</p>
        @elseif ($errors->any())
          <p class="errs" role="alert">Something is missing. Please check the fields marked below.</p>
        @endif
        @if ($parts)
          <p class="picked">Your pick from Services: {{ implode(', ', $parts) }}.</p>
          <input type="hidden" name="parts" value="{{ implode(',', array_keys($parts)) }}" />
        @endif

        <fieldset class="net"><legend>What are you building?</legend><b aria-hidden="true">What are you building?</b>
          @foreach (\App\Models\Lead::KINDS as $option)<label><input type="radio" name="kind" value="{{ $option }}" @checked($value('kind') === $option) /><span>{{ $option }}</span></label>@endforeach
        </fieldset>
        <div class="two2">
          @foreach ($fields as [$name, $label, $attributes])
            <label class="f"><span>{{ $label }}</span><input name="{{ $name }}" value="{{ $value($name) }}" {{ $attributes }} @error($name) aria-invalid="true" @enderror />@error($name)<small>{{ $message }}</small>@enderror</label>
          @endforeach
        </div>
        <fieldset class="net"><legend>Budget</legend><b aria-hidden="true">Budget</b>
          @foreach (\App\Models\Lead::BUDGETS as $option)<label><input type="radio" name="budget" value="{{ $option }}" @checked($value('budget') === $option) /><span>{{ $option }}</span></label>@endforeach
        </fieldset>
        <label class="f"><span>What should it do?</span><textarea name="brief" rows="5" required maxlength="5000" @error('brief') aria-invalid="true" @enderror>{{ $value('brief') }}</textarea>@error('brief')<small>{{ $message }}</small>@enderror</label>

        {{-- Honeypot: people never see it, bots fill it in. --}}
        <div class="trap" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off" /></label></div>

        @if ($recaptchaOn)
          <div class="f"><div class="g-recaptcha" data-sitekey="{{ $site->recaptcha_site_key }}"></div>@error('g-recaptcha-response')<small>{{ $message }}</small>@enderror</div>
        @endif

        <p class="err" id="err" role="alert"></p>
        <button class="btn">Send my message</button>
        <p class="fine">We never share your details. See the <a href="{{ route('page.show', 'privacy-policy') }}">privacy policy</a>.</p>
      </form>
    @endif

  </section>

  <section class="in" aria-label="Other ways to reach us">
    <dl class="specs ways">
      @if ($site->has('contact_phone'))
        <div><dt>Phone and WhatsApp</dt><dd><a href="{{ $site->social_whatsapp ?: 'tel:'.$site->contact_phone_link }}">{{ $site->contact_phone }}</a></dd></div>
      @endif
      <div><dt>Email</dt><dd><a href="mailto:{{ $site->contact_email }}">{{ $site->contact_email }}</a></dd></div>
      <div><dt>Open</dt><dd>{{ $site->contact_hours }}</dd></div>
      <div><dt>Studio</dt><dd>{{ $site->contact_address }}</dd></div>
    </dl>
  </section>

  @if ($faqs->isNotEmpty())
    @include('partials.questions', ['heading' => $copy->contact_faq_title, 'pairs' => $faqs->map(fn ($faq) => [$faq->question, $faq->answer])])
  @endif
@endsection

@push('scripts')
  @vite('resources/js/contact.js')
  @if ($recaptchaOn && ! $sent)
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  @endif
@endpush
