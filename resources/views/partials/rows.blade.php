{{-- Rows of a spec table from "Name | Text" lines. --}}
<dl class="specs {{ $class ?? '' }}">
  @foreach ($rows as [$name, $text])
    <div><dt>{{ $name }}</dt><dd>{{ $text }}</dd></div>
  @endforeach
</dl>
