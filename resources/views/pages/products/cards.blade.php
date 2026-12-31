<div class="cards three">
  @foreach ($products as $item)
    <a class="card" href="{{ route('products.show', $item) }}">
      <img src="{{ asset(config('studio.product_cards')[$item->slug] ?? $item->coverUrl() ?? 'block/t_site.webp') }}" alt="" loading="lazy" width="1200" height="900" />
      <b>{{ $item->name }}</b><em>{{ $item->tagline ?: $item->summary }}</em>
    </a>
  @endforeach
</div>
