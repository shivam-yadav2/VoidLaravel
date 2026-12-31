@extends('admin.layout')

@section('title', 'SEO check')

@section('content')
  <div class="adm-page-head">
    <div>
      <h1>SEO check</h1>
      <p class="adm-muted">Opens all {{ $pages->count() }} pages in this browser, follows every link between them and lists what to fix.</p>
    </div>
    <button type="button" class="adm-btn adm-btn--primary" id="run">Check now</button>
  </div>

  <div class="adm-card" id="sum" hidden>
    <h2 id="sum-title" role="status"></h2>
    <div class="adm-progress"><i id="bar"></i></div>
  </div>
  <div id="out"></div>
  <script type="application/json" id="pages">{!! json_encode($pages, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@push('scripts')
  <script src="{{ asset('assets/js/admin-check.js') }}?v={{ @filemtime(public_path('assets/js/admin-check.js')) }}"></script>
@endpush
