<div class="adm-tabs">
  <a href="{{ route('admin.work.index') }}" class="adm-tab {{ request()->routeIs('admin.work.index') ? 'is-active' : '' }}">Projects</a>
  <a href="{{ route('admin.work.lane') }}" class="adm-tab {{ request()->routeIs('admin.work.lane') ? 'is-active' : '' }}">Lane order and shutters</a>
</div>
