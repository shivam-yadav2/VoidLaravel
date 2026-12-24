@php
  $shutter = $shop ? $shutters[$shop] : null;
  $live = $shop && (! $work || $work->is_published);
@endphp
<li class="adm-shop" @if ($work) draggable="true" data-sort="1" @endif @if ($live) data-live="1" @endif>
  @if ($work)<input type="hidden" name="order[]" value="{{ $work->id }}" />@endif

  <div class="adm-shop__head">
    <strong>{{ $name }}</strong>
    <span class="adm-muted adm-small" data-hour></span>
  </div>

  @if ($shutter)
    <div class="adm-shutter" aria-hidden="true"></div>
  @elseif ($work->posterUrl())
    <img src="{{ $work->posterUrl() }}" alt="" class="adm-shutter" draggable="false" />
  @else
    <div class="adm-shutter adm-shutter--none"></div>
  @endif

  <div class="adm-shop__row">
    @if ($work)
      <span>
        <button type="button" class="adm-btn adm-btn--sm" data-move="back" aria-label="Move {{ $name }} earlier">&larr;</button>
        <button type="button" class="adm-btn adm-btn--sm" data-move="on" aria-label="Move {{ $name }} later">&rarr;</button>
      </span>
      @unless ($work->is_published)<span class="adm-badge">Draft</span>@endunless
      <a href="{{ route('admin.work.edit', $work) }}" class="adm-link adm-small">Edit project</a>
    @else
      <span class="adm-muted adm-small">{{ $note }}</span>
    @endif
  </div>

  @if ($shutter)
    <div class="adm-field">
      <label for="words-{{ $shop }}">Shutter words</label>
      <textarea id="words-{{ $shop }}" name="shutters[{{ $shop }}][words]" rows="{{ max(2, count($shutter['paint'])) }}" maxlength="200" placeholder="{{ implode("\n", config("lane.shops.{$shop}.paint") ?? config("lane.{$shop}.paint")) }}">{{ old("shutters.{$shop}.words", implode("\n", $shutter['paint'])) }}</textarea>
      @error("shutters.{$shop}.words")<span class="adm-field-error">{{ $message }}</span>@enderror
    </div>
    <div class="adm-shop__colors">
      <label>Shutter <input type="color" name="shutters[{{ $shop }}][color]" value="{{ old("shutters.{$shop}.color", $shutter['sh'][0]) }}" /></label>
      <label>Letters <input type="color" name="shutters[{{ $shop }}][ink]" value="{{ old("shutters.{$shop}.ink", $shutter['sh'][1]) }}" /></label>
    </div>
  @else
    <p class="adm-help">No 3D shop, so it shows on the work page only.</p>
  @endif
</li>
