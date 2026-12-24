@extends('admin.layout')

@section('title', 'The lane')

@section('content')
  <div class="adm-page-head">
    <div>
      <h1>The lane</h1>
      <p class="adm-muted">Drag a shutter to move its shop, or use the arrows. The order also applies to the work page.</p>
    </div>
    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="adm-btn">View the lane &nearr;</a>
  </div>

  @include('admin.work.tabs')

  <form method="POST" action="{{ route('admin.work.lane.update') }}" id="lane" data-hours='@json($hours)'>
    @csrf
    @method('PUT')

    <ol class="adm-lane">
      @include('admin.work.shop', ['shop' => 'void', 'name' => $site->site_name, 'work' => null, 'note' => 'Always first'])
      @foreach ($works as $work)
        @include('admin.work.shop', ['shop' => $work->shop, 'name' => $work->name, 'work' => $work, 'note' => null])
      @endforeach
      @include('admin.work.shop', ['shop' => 'empty', 'name' => 'The empty shop', 'work' => null, 'note' => 'Always last'])
    </ol>

    <div class="adm-save"><button type="submit" class="adm-btn adm-btn--primary">Save the lane</button></div>
  </form>
@endsection

@push('scripts')
  <script>
    (function () {
      const list = document.querySelector('.adm-lane'),
        hours = JSON.parse(document.getElementById('lane').dataset.hours);

      // Which hour each shop stands in: morning at the first, night at the last.
      function clock() {
        const stops = [...list.children].filter((li) => li.dataset.live);
        [...list.children].forEach((li) => {
          const i = stops.indexOf(li);
          li.querySelector('[data-hour]').textContent = i < 0 ? '' : hours[Math.round((i * (hours.length - 1)) / Math.max(1, stops.length - 1))];
        });
      }

      function paint(li) {
        const words = li.querySelector('textarea');
        if (!words) return;
        const [color, ink] = li.querySelectorAll('[type=color]'),
          shutter = li.querySelector('.adm-shutter'),
          lines = (words.value.trim() || words.placeholder).split('\n').map((l) => l.trim()).filter(Boolean);
        shutter.style.setProperty('--sh', color.value);
        shutter.style.setProperty('--ink', ink.value);
        shutter.classList.toggle('is-big', lines.length < 3);
        shutter.replaceChildren(...lines.map((line, i) => {
          const span = document.createElement('span');
          span.textContent = line;
          // Same fit as on the real shutter: long lines shrink to the width.
          span.style.setProperty('--fit', Math.min(1, (lines.length < 3 && !i ? 7 : 14) / line.length));
          return span;
        }));
      }

      function move(li, before) {
        list.insertBefore(li, before);
        clock();
      }

      list.addEventListener('input', (e) => paint(e.target.closest('li')));
      list.addEventListener('click', (e) => {
        const button = e.target.closest('[data-move]');
        if (!button) return;
        const li = button.closest('li'),
          to = button.dataset.move === 'back' ? li.previousElementSibling : li.nextElementSibling;
        if (!to || !to.draggable) return;
        move(li, button.dataset.move === 'back' ? to : to.nextElementSibling);
        button.focus();
      });

      let held = null;
      list.addEventListener('dragstart', (e) => {
        if (e.target.nodeName !== 'LI') return;
        held = e.target;
        held.classList.add('is-held');
        e.dataTransfer.effectAllowed = 'move';
      });
      list.addEventListener('dragover', (e) => {
        const over = e.target.closest('li');
        if (!held) return;
        e.preventDefault();
        if (!over || over === held || !over.draggable) return;
        const after = held.compareDocumentPosition(over) & Node.DOCUMENT_POSITION_FOLLOWING;
        move(held, after ? over.nextElementSibling : over);
      });
      list.addEventListener('drop', (e) => e.preventDefault());
      list.addEventListener('dragend', () => {
        held?.classList.remove('is-held');
        held = null;
      });
      // Selecting text in a field must not pick the card up.
      list.addEventListener('focusin', (e) => e.target.matches('textarea') && e.target.closest('li').dataset.sort && (e.target.closest('li').draggable = false));
      list.addEventListener('focusout', (e) => e.target.closest('li').dataset.sort && (e.target.closest('li').draggable = true));

      [...list.children].forEach(paint);
      clock();
    })();
  </script>
@endpush
