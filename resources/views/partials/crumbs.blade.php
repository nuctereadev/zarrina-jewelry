<nav class="crumbs" aria-label="مسیر صفحه">
@foreach ($crumbs as $i => $crumb)
  @if (! empty($crumb['url']))
    <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
  @else
    <span>{{ $crumb['label'] }}</span>
  @endif
  @if (! $loop->last)<i>/</i>@endif
@endforeach
</nav>
