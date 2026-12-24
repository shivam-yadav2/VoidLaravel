<ol class="stages">
  @foreach (config('studio.stages') as $stage)
    <li><h3>{{ $stage['title'] }}</h3><p>{{ $stage['text'] }}</p></li>
  @endforeach
</ol>
