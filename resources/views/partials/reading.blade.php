{{-- A long text with its list of sections. Expects $article from App\Support\Article, $label. --}}
<div class="in read {{ count($article['headings']) > 1 ? '' : 'solo' }}">
  @if (count($article['headings']) > 1)
    <nav class="toc" aria-label="{{ $label }}"><ol>@foreach ($article['headings'] as $id => $heading)<li><a href="#{{ $id }}">{{ $heading }}</a></li>@endforeach</ol></nav>
  @endif
  <div class="prose">
    {{-- Written by a signed-in admin, stored and shown as HTML. --}}
    {!! $article['html'] !!}
    @isset($share)
      <p class="share">Share this guide on
        <a href="https://wa.me/?text={{ urlencode($share['title'].' '.$share['url']) }}" target="_blank" rel="noopener">WhatsApp</a>,
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($share['url']) }}" target="_blank" rel="noopener">LinkedIn</a> or
        <a href="https://x.com/intent/tweet?url={{ urlencode($share['url']) }}&text={{ urlencode($share['title']) }}" target="_blank" rel="noopener">X</a>
      </p>
    @endisset
  </div>
</div>

@push('scripts')
  @vite('resources/js/read.js')
@endpush
