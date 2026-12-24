@extends('admin.layout')

@php
  use App\Http\Controllers\Admin\WorkController as WC;
  use App\Support\UploadLimit;
  $imageLimit = UploadLimit::human(UploadLimit::fileKb(WC::IMAGE_KB));
  $videoLimit = UploadLimit::human(UploadLimit::fileKb(WC::VIDEO_KB));
@endphp

@section('title', $work->exists ? 'Edit project' : 'New project')

@section('content')
  <a href="{{ route('admin.work.index') }}" class="adm-back">&larr; Back to work</a>

  <div class="adm-page-head">
    <div>
      <h1>{{ $work->exists ? 'Edit project' : 'New project' }}</h1>
      @if ($work->exists)<p class="adm-muted">/work/{{ $work->slug }}</p>@endif
    </div>
    @if ($work->exists && $work->is_published)
      <a href="{{ route('work.show', $work) }}" target="_blank" rel="noopener" class="adm-btn">View project &nearr;</a>
    @endif
  </div>

  <form method="POST" enctype="multipart/form-data"
        action="{{ $work->exists ? route('admin.work.update', $work) : route('admin.work.store') }}">
    @csrf
    @if ($work->exists) @method('PUT') @endif

    <div class="adm-detail">
      <div class="adm-detail__main">
        <div class="adm-card">
          <div class="adm-grid-2">
            <div class="adm-field">
              <label for="name">Name</label>
              <input id="name" name="name" type="text" maxlength="120" value="{{ old('name', $work->name) }}" required />
            </div>
            <div class="adm-field">
              <label for="native_name">Name in its own script <span class="adm-muted">(optional)</span></label>
              <input id="native_name" name="native_name" type="text" maxlength="120" value="{{ old('native_name', $work->native_name) }}" placeholder="e.g. दंतकथा" />
            </div>
            <div class="adm-field">
              <label for="trade">Trade</label>
              <input id="trade" name="trade" type="text" maxlength="120" value="{{ old('trade', $work->trade) }}" placeholder="e.g. Dental clinic" required />
            </div>
            <div class="adm-field">
              <label for="slug">URL slug</label>
              <input id="slug" name="slug" type="text" value="{{ old('slug', $work->slug) }}" placeholder="auto-generated from the name" />
            </div>
          </div>
          <div class="adm-field">
            <label for="line">One line</label>
            <input id="line" name="line" type="text" maxlength="255" value="{{ old('line', $work->line) }}" placeholder="One tooth in seven rooms, gum to polish." required />
            <span class="adm-help">Shown on the homepage lane and on the work page.</span>
          </div>
          <div class="adm-field">
            <label for="idea">The idea</label>
            <textarea id="idea" name="idea" rows="5" maxlength="2000">{{ old('idea', $work->idea) }}</textarea>
            <span class="adm-help">The first two sentences are shown large.</span>
          </div>
          <div class="adm-field">
            <label for="highlights">What a visitor can do</label>
            <textarea id="highlights" name="highlights" rows="5" placeholder="Book it | The look you made travels into the visit form.">{{ old('highlights', $work->highlights) }}</textarea>
            <span class="adm-help">One per line: a title, then |, then a sentence. Four look best.</span>
          </div>
          <div class="adm-field">
            <label for="built_with">Built with</label>
            <textarea id="built_with" name="built_with" rows="3" placeholder="One item per line">{{ old('built_with', $work->built_with) }}</textarea>
          </div>
        </div>

        @if ($work->exists && $work->media->isNotEmpty())
          <div class="adm-card">
            <h2 class="adm-label">Screens and reels</h2>
            <div class="adm-gallery">
              @foreach ($work->media as $item)
                <div class="adm-gallery__item">
                  @if ($picture = $item->type === 'image' ? $item->url() : $item->posterUrl())
                    <img src="{{ $picture }}" alt="" loading="lazy" />
                  @endif
                  <input type="text" name="media_label[{{ $item->id }}]" value="{{ old("media_label.{$item->id}", $item->label) }}" placeholder="{{ $item->type === 'image' ? 'Alt text' : 'Reel title' }}" aria-label="{{ $item->type === 'image' ? 'Alt text' : 'Reel title' }}, item {{ $loop->iteration }}" />
                  <div class="adm-gallery__row">
                    <label>Order <input type="number" min="0" name="media_order[{{ $item->id }}]" value="{{ old("media_order.{$item->id}", $item->sort_order) }}" /></label>
                    <label class="adm-check"><input type="checkbox" name="remove_media[]" value="{{ $item->id }}" /> <span>Remove</span></label>
                  </div>
                  @if ($item->type === 'reel')
                    <label class="adm-check"><input type="radio" name="main_reel" value="{{ $item->id }}" @checked($item->is_main) /> <span>Show on the project page</span></label>
                  @endif
                </div>
              @endforeach
            </div>
          </div>
        @endif

        <div class="adm-card">
          <h2 class="adm-label">Add screens or a reel</h2>
          <div class="adm-field">
            <label for="new_images">Screenshots</label>
            <input id="new_images" name="new_images[]" type="file" accept="image/*" multiple />
            <span class="adm-help">1600×1000px (16:10). Max {{ $imageLimit }} each.</span>
          </div>
          <div class="adm-grid-2">
            <div class="adm-field">
              <label for="new_reel">Vertical reel</label>
              <input id="new_reel" name="new_reel" type="file" accept="video/mp4,video/webm" />
              <span class="adm-help">9:16 MP4 or WebM, max {{ $videoLimit }}. Also shown in the homepage reel strip.</span>
            </div>
            <div class="adm-field">
              <label for="new_reel_poster">Reel cover picture</label>
              <input id="new_reel_poster" name="new_reel_poster" type="file" accept="image/*" />
            </div>
          </div>
          <div class="adm-field">
            <label for="new_reel_label">Reel title</label>
            <input id="new_reel_label" name="new_reel_label" type="text" maxlength="120" value="{{ old('new_reel_label') }}" placeholder="Phera, bridal wear" />
          </div>
        </div>
      </div>

      <aside class="adm-detail__side">
        <div class="adm-card">
          <h2 class="adm-label">Publish</h2>
          <label class="adm-check">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $work->is_published)) />
            <span>Published</span>
          </label>
          <label class="adm-check">
            <input type="checkbox" name="is_concept" value="1" @checked(old('is_concept', $work->is_concept)) />
            <span>Sample brand (our own concept)</span>
          </label>
          <span class="adm-help">Leave this off for a real client. When it is on, the page says the brand is a sample.</span>
          <div class="adm-field">
            <label for="sort_order">Order</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $work->sort_order ?? 0) }}" />
            <span class="adm-help">Lower numbers come first on the lane and on the work page.</span>
          </div>
          <button type="submit" class="adm-btn adm-btn--primary adm-btn--block">{{ $work->exists ? 'Save project' : 'Create project' }}</button>
        </div>

        <div class="adm-card">
          <h2 class="adm-label">3D shop on the lane</h2>
          <div class="adm-field">
            <label for="shop">Shop</label>
            <select id="shop" name="shop">
              <option value="">None, show on the work page only</option>
              @foreach (config('lane.shops') as $key => $shop)
                <option value="{{ $key }}" @selected(old('shop', $work->shop) === $key) @disabled($takenShops->has($key))>{{ $shop['sign'] }}{{ $takenShops->has($key) ? ' (used by '.$takenShops[$key].')' : '' }}</option>
              @endforeach
            </select>
            <span class="adm-help">The painted sign is part of the 3D model, so each shop fits the project it was made for. A new project needs a new model to stand on the lane.</span>
          </div>
        </div>

        <div class="adm-card">
          <h2 class="adm-label">Look</h2>
          <div class="adm-grid-2">
            <div class="adm-field">
              <label for="color">Background</label>
              <input id="color" name="color" type="color" style="height: 44px; padding: 4px" value="{{ old('color', $work->color) }}" />
            </div>
            <div class="adm-field">
              <label for="ink">Text on it</label>
              <input id="ink" name="ink" type="color" style="height: 44px; padding: 4px" value="{{ old('ink', $work->ink) }}" />
            </div>
          </div>
          <div class="adm-field">
            <label for="font">Lettering</label>
            <select id="font" name="font">
              @foreach (array_keys(\App\Models\Work::FONTS) as $font)
                <option @selected(old('font', $work->font) === $font)>{{ $font }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="adm-card">
          <h2 class="adm-label">Site</h2>
          <div class="adm-field">
            <label for="site_url">Live link</label>
            <input id="site_url" name="site_url" type="url" value="{{ old('site_url', $work->site_url) }}" placeholder="https://…" />
            <span class="adm-help">Adds an “Open the site” button. Leave blank if visitors can't open it yet.</span>
          </div>
          <div class="adm-field">
            <label for="video_file">Screen recording</label>
            @if ($work->videoUrl())
              <div class="adm-image-preview"><video src="{{ $work->videoUrl('small') }}" @if ($work->posterUrl()) poster="{{ $work->posterUrl() }}" @endif controls muted preload="none" style="width:100%; border-radius:10px"></video></div>
            @endif
            <input id="video_file" name="video_file" type="file" accept="video/mp4,video/webm" />
            <span class="adm-help">16:10, no sound, about 20 seconds. Keep it near 1 MB so the page stays fast. Max {{ $videoLimit }}.</span>
          </div>
          <div class="adm-field">
            <label for="poster_file">Cover picture</label>
            @if ($work->posterUrl())
              <div class="adm-image-preview"><img src="{{ $work->posterUrl() }}" alt="Current cover" /></div>
            @endif
            <input id="poster_file" name="poster_file" type="file" accept="image/*" />
            <span class="adm-help">16:10. Shown until the recording plays, and when the page is shared. Max {{ $imageLimit }}.</span>
          </div>
        </div>

        <div class="adm-card">
          <h2 class="adm-label">SEO</h2>
          <div class="adm-field">
            <label for="meta_title">Meta title</label>
            <input id="meta_title" name="meta_title" type="text" value="{{ old('meta_title', $work->meta_title) }}" placeholder="Defaults to name and trade" />
          </div>
          <div class="adm-field">
            <label for="meta_description">Meta description</label>
            <textarea id="meta_description" name="meta_description" rows="3" placeholder="Defaults to the one line and the idea">{{ old('meta_description', $work->meta_description) }}</textarea>
          </div>
        </div>
      </aside>
    </div>
  </form>

  @if ($work->exists)
    <form method="POST" action="{{ route('admin.work.destroy', $work) }}" class="adm-danger-form"
          onsubmit="return confirm('Delete this project with its screens and videos permanently?');">
      @csrf
      @method('DELETE')
      <button type="submit" class="adm-btn adm-btn--danger">Delete project</button>
    </form>
  @endif
@endsection
