@extends('admin.layout')

@section('title', 'SEO, '.$page->label)

@php
  $host = parse_url($page->url, PHP_URL_HOST);
  $trail = implode(' › ', array_filter(explode('/', (string) parse_url($page->url, PHP_URL_PATH))));
  $v = fn (string $field) => old($field, $row->$field);
  $on = fn (string $field) => session()->hasOldInput() ? old($field) : $row->$field;
  $tabs = ['search' => 'Search result', 'sharing' => 'Sharing', 'tracking' => 'Tracking', 'schema' => 'Schema', 'advanced' => 'Advanced'];
  $wrong = [
    'sharing' => ['og_title', 'og_description', 'og_image'],
    'tracking' => ['gtm_mode', 'gtm_ids', 'head_code', 'body_start_code', 'body_end_code'],
    'schema' => ['schema_blocks', 'schema_custom'],
    'advanced' => ['canonical'],
  ];
  $open = collect($wrong)->keys()->first(fn ($tab) => $errors->hasAny($wrong[$tab]));
@endphp

@section('content')
  <a href="{{ route('admin.seo.index') }}" class="adm-back">&larr; All pages</a>

  <div class="adm-page-head">
    <div>
      <h1>{{ $page->label }}</h1>
      <p class="adm-muted">{{ $page->url }}</p>
    </div>
    <a href="{{ $page->url }}" target="_blank" rel="noopener" class="adm-btn">{{ $page->live ? 'View page' : 'Preview draft' }} &nearr;</a>
  </div>

  <div class="adm-tabs" role="tablist" id="tabs" data-open="{{ $open }}">
    @foreach ($tabs as $id => $label)
      <button type="button" role="tab" class="adm-tab" aria-controls="t-{{ $id }}" data-tab="{{ $id }}">{{ $label }}</button>
    @endforeach
  </div>

  <form method="POST" action="{{ route('admin.seo.update', $page->key) }}" enctype="multipart/form-data" id="seo"
        data-title="{{ $page->defaultTitle }}" data-description="{{ $page->defaultDescription }}" data-ending="{{ $ending }}"
        data-url="{{ $page->url }}" data-label="{{ $page->label }}" data-image="{{ $page->images[0] ?? '' }}" data-preview="{{ route('admin.seo.schema') }}">
    @csrf
    @method('PUT')
    <input type="hidden" name="tab" id="tab" value="search" />

    {{-- Search result --}}
    <div class="adm-pane" id="t-search" role="tabpanel">
      <div class="adm-detail">
        <div class="adm-card">
          <div class="adm-field">
            <label for="meta_title">Title <output class="adm-count" data-for="meta_title" data-min="30" data-max="60"></output></label>
            <input id="meta_title" name="meta_title" type="text" maxlength="255" value="{{ old('meta_title', $title) }}" placeholder="{{ $page->defaultTitle }}" />
            <span class="adm-help">The blue line in Google. Say what the page is about in the words people search. Leave blank for the usual one.</span>
          </div>
          <div class="adm-field">
            <label for="meta_description">Description <output class="adm-count" data-for="meta_description" data-min="70" data-max="160"></output></label>
            <textarea id="meta_description" name="meta_description" rows="3" maxlength="500" placeholder="{{ $page->defaultDescription }}">{{ old('meta_description', $description) }}</textarea>
            <span class="adm-help">One or two sentences that make someone choose this result.</span>
          </div>
          <div class="adm-field">
            <label for="focus_phrase">What should people find it for?</label>
            <input id="focus_phrase" name="focus_phrase" type="text" maxlength="120" value="{{ $v('focus_phrase') }}" placeholder="custom erp software lucknow" />
            <span class="adm-help">Only for the list on the right. Visitors never see it.</span>
          </div>
        </div>
        <div>
          <div class="adm-card">
            <h2 class="adm-label">In Google</h2>
            <div class="adm-serp">
              <p class="adm-serp__site"><img src="{{ asset('site/img/mark.svg') }}" alt="" /><span>{{ $site->site_name }}<small>{{ $host }}{{ $trail ? ' › '.$trail : '' }}</small></span></p>
              <p class="adm-serp__title" id="p-title"></p>
              <p class="adm-serp__text" id="p-text"></p>
            </div>
          </div>
          <div class="adm-card">
            <h2 class="adm-label">What to improve</h2>
            <ul class="adm-checks" id="checks"></ul>
          </div>
        </div>
      </div>
    </div>

    {{-- Sharing --}}
    <div class="adm-pane" id="t-sharing" role="tabpanel">
      <div class="adm-detail">
        <div class="adm-card">
          <div class="adm-field">
            <label for="og_title">Title when shared</label>
            <input id="og_title" name="og_title" type="text" maxlength="255" value="{{ $v('og_title') }}" placeholder="Same as the search title" />
          </div>
          <div class="adm-field">
            <label for="og_description">Text when shared</label>
            <textarea id="og_description" name="og_description" rows="2" maxlength="500" placeholder="Same as the search description">{{ $v('og_description') }}</textarea>
          </div>
          <div class="adm-field">
            <label for="og_image">Picture when shared</label>
            <input id="og_image" name="og_image" type="file" accept="image/jpeg,image/png,image/webp" />
            <span class="adm-help">1200×630px, JPG or PNG, up to 2 MB. Leave blank to use the page’s own picture.</span>
          </div>
          @if ($row->og_image)
            <label class="adm-check"><input type="checkbox" name="remove_og_image" value="1" /> <span>Remove my picture</span></label>
          @endif
        </div>
        <div class="adm-card">
          <h2 class="adm-label">On WhatsApp, LinkedIn and Facebook</h2>
          <div class="adm-share">
            <img id="s-image" src="{{ $row->og_image ? Storage::url($row->og_image) : ($page->images[0] ?? asset($site->site_og_image)) }}" alt="" />
            <div><b id="s-title"></b><span id="s-text"></span><small>{{ $host }}</small></div>
          </div>
        </div>
      </div>
    </div>

    {{-- Tracking --}}
    <div class="adm-pane" id="t-tracking" role="tabpanel">
      <div class="adm-card">
        <h2 class="adm-label">Google Tag Manager on this page</h2>
        <div class="adm-options">
          @foreach (\App\Models\SeoMeta::GTM_MODES as $mode => $name)
            <label class="adm-check"><input type="radio" name="gtm_mode" value="{{ $mode }}" @checked($v('gtm_mode') === $mode) /> <span>{{ $name }}@if ($mode === 'site')<small>{{ $site->gtm_id ?: 'None yet. Add it under Tracking.' }}</small>@endif</span></label>
          @endforeach
        </div>
        <div class="adm-field" id="own-gtm">
          <label for="gtm_ids">This page’s container</label>
          <input id="gtm_ids" name="gtm_ids" type="text" value="{{ $v('gtm_ids') }}" placeholder="GTM-ABC1234" />
          <span class="adm-help">More than one: put a comma between them. Pasting Google’s whole snippet works too.</span>
        </div>
        <p class="adm-help">{{ $site->tracking_wait ? 'Containers load after the visitor accepts cookies. Change that under Tracking.' : 'Containers load at once, without asking the visitor. Change that under Tracking.' }} The site sends these events to Tag Manager: <code>generate_lead</code> when the contact form is sent.</p>
      </div>
      <div class="adm-card">
        <h2 class="adm-label">Code on this page only</h2>
        <p class="adm-help adm-label">For a conversion tag, a chat box or a test. It comes after the code for the whole site and runs at once, so only paste code you trust.</p>
        @foreach (['head_code' => 'Inside <head>', 'body_start_code' => 'Right after <body>', 'body_end_code' => 'Before </body>'] as $field => $name)
          <div class="adm-field">
            <label for="{{ $field }}">{{ $name }}</label>
            <textarea id="{{ $field }}" name="{{ $field }}" rows="4" class="adm-code" spellcheck="false">{{ $v($field) }}</textarea>
          </div>
        @endforeach
      </div>
    </div>

    {{-- Schema maker --}}
    <div class="adm-pane" id="t-schema" role="tabpanel">
      <div class="adm-detail adm-detail--even">
        <div>
          <div class="adm-card">
            <h2 class="adm-label">Written for you</h2>
            <p class="adm-help adm-label" id="auto">Reading the page…</p>
            <label class="adm-check"><input type="checkbox" name="schema_auto" value="1" @checked($on('schema_auto')) /> <span>Keep these up to date for me</span></label>
          </div>

          <div id="blocks"></div>
          <input type="hidden" name="schema_blocks" id="schema_blocks" value="{{ session()->hasOldInput() ? old('schema_blocks') : json_encode($row->schema_blocks ?: []) }}" />

          <div class="adm-card">
            <h2 class="adm-label">Add a block</h2>
            <div class="adm-inline-form adm-field">
              <select id="add-type" aria-label="Kind of block">
                @foreach ($types as $type => $info)<option value="{{ $type }}">{{ $info['label'] }}</option>@endforeach
              </select>
              <button type="button" class="adm-btn" id="add">Add</button>
            </div>
            <p class="adm-help" id="add-help"></p>
          </div>

          <div class="adm-card">
            <div class="adm-field">
              <label for="schema_custom">Your own JSON-LD</label>
              <textarea id="schema_custom" name="schema_custom" rows="6" class="adm-code" spellcheck="false" placeholder='{ "@type": "Service", "name": "…" }'>{{ $v('schema_custom') }}</textarea>
              <span class="adm-help" id="custom-help">For anything the blocks above don’t cover. The script tag may stay around it.</span>
            </div>
          </div>
        </div>
        <div class="adm-card adm-stick">
          <div class="adm-page-head">
            <h2>What you add to the page</h2>
            <button type="button" class="adm-btn adm-btn--sm" id="copy">Copy</button>
          </div>
          <pre class="adm-pre" id="json"></pre>
          <p class="adm-help">After saving, test the live page: <a class="adm-link" target="_blank" rel="noopener" href="https://search.google.com/test/rich-results?url={{ urlencode($page->url) }}">Google’s test</a> or <a class="adm-link" target="_blank" rel="noopener" href="https://validator.schema.org/#url={{ urlencode($page->url) }}">schema.org validator</a>.</p>
        </div>
      </div>
    </div>

    {{-- Advanced --}}
    <div class="adm-pane" id="t-advanced" role="tabpanel">
      <div class="adm-card">
        <div class="adm-options">
          <label class="adm-check"><input type="checkbox" name="noindex" value="1" @checked($on('noindex')) /> <span>Hide from search engines<small>Adds noindex and takes the page out of the sitemap. The page still opens for anyone with the link.</small></span></label>
          <label class="adm-check"><input type="checkbox" name="nofollow" value="1" @checked($on('nofollow')) /> <span>Don’t follow links on this page<small>Adds nofollow. Rarely needed.</small></span></label>
          <label class="adm-check"><input type="checkbox" name="in_sitemap" value="1" @checked($on('in_sitemap')) /> <span>List in the sitemap</span></label>
        </div>
        <div class="adm-field">
          <label for="canonical">Canonical address</label>
          <input id="canonical" name="canonical" type="url" value="{{ $v('canonical') }}" placeholder="{{ $page->url }}" />
          <span class="adm-help">Leave blank. Fill it in only when the same text also lives at another address and that one should rank.</span>
        </div>
      </div>
    </div>

    <div class="adm-save"><button type="submit" class="adm-btn adm-btn--primary">Save</button></div>
  </form>
  <script type="application/json" id="types">{!! json_encode($types, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@push('scripts')
  <script src="{{ asset('assets/js/admin-seo.js') }}?v={{ @filemtime(public_path('assets/js/admin-seo.js')) }}"></script>
@endpush
