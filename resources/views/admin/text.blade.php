@extends('admin.layout')

@section('title', 'Website text')

@section('content')
  <div class="adm-page-head">
    <div>
      <h1>Website text</h1>
      <p class="adm-muted">The words on the fixed pages. Clear a field to bring its original text back.</p>
    </div>
    @if ($tabs[$tab]['route'])
      <a href="{{ route($tabs[$tab]['route']) }}" target="_blank" rel="noopener" class="adm-btn">View page &nearr;</a>
    @endif
  </div>

  <div class="adm-tabs">
    @foreach ($tabs as $key => $item)
      <a href="{{ route('admin.text.edit', $key) }}" class="adm-tab {{ $key === $tab ? 'is-active' : '' }}">{{ $item['label'] }}</a>
    @endforeach
  </div>

  <form method="POST" action="{{ route('admin.text.update', $tab) }}">
    @csrf
    @method('PUT')

    @foreach ($sections as $heading => $fields)
      <div class="adm-card">
        <h2 class="adm-label">{{ $heading }}</h2>
        <div class="adm-grid-2">
          @foreach ($fields as $key => $field)
            @php $text = old("copy.{$key}", $copy->$key); @endphp
            <div class="adm-field {{ $field['type'] === 'text' ? '' : 'adm-field--full' }}">
              <label for="c-{{ $key }}">{{ $field['label'] }}</label>
              @if ($field['type'] === 'text')
                <input id="c-{{ $key }}" name="copy[{{ $key }}]" type="text" maxlength="255" value="{{ $text }}" placeholder="{{ $field['default'] }}" />
              @else
                <textarea id="c-{{ $key }}" name="copy[{{ $key }}]" maxlength="3000" rows="{{ $field['type'] === 'textarea' ? 3 : max(4, substr_count($text, "\n") + 2) }}" placeholder="{{ $field['default'] }}">{{ $text }}</textarea>
              @endif
              @if ($help = $field['help'] ?? ['lines' => 'One per line.', 'pairs' => 'One per line: the question, then |, then the answer.'][$field['type']] ?? null)
                <span class="adm-help">{{ $help }}</span>
              @endif
              @error("copy.{$key}")<span class="adm-field-error">{{ $message }}</span>@enderror
            </div>
          @endforeach
        </div>
      </div>
    @endforeach

    <div class="adm-save"><button type="submit" class="adm-btn adm-btn--primary">Save text</button></div>
  </form>
@endsection
