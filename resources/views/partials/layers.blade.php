{{-- The object: six pictures of one 3D model from the same camera, bottom to top. --}}
@foreach (['body', 'cells', 'engine', 'board', 'keys', 'glass'] as $layer)
<img src="{{ asset("block/l_{$layer}.webp") }}" alt="" width="1400" height="1060" @if ($lazy ?? false) loading="lazy" @endif />
@endforeach
