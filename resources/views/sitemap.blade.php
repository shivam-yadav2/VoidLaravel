<?php echo '<?xml version="1.0" encoding="UTF-8"?>'."\n"; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($pages as $page)
  <url>
    <loc>{{ $page->url }}</loc>
@if ($page->model)
    <lastmod>{{ $page->model->updated_at?->toAtomString() }}</lastmod>
@endif
@foreach ($page->images as $image)
    <image:image><image:loc>{{ $image }}</image:loc></image:image>
@endforeach
  </url>
@endforeach
</urlset>
