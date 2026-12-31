{{-- Tag Manager for browsers without JavaScript. Left out while visitors are asked first: they could not answer. --}}
@if ($meta->gtm && ! $meta->asks)
  @foreach ($meta->gtm as $container)
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $container }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  @endforeach
@endif
{!! $meta->code('body_start') !!}
