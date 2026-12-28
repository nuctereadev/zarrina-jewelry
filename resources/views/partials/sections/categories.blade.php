@php($lnk = fn ($l) => str_starts_with(trim((string) $l), '/#') ? '#'.substr(trim((string) $l), 2) : url(trim((string) $l) ?: '/'))
<section id="cats"><div class="wrap">
<div class="sec-head"><div><span class="tag">{{ setting('cats_tag') }}</span><h2 style="margin-top:14px">{!! hl(setting('cats_title')) !!}</h2></div>
<div class="side"><p>{{ setting('cats_lead') }}</p><a class="link" href="{{ $lnk(setting('cats_link_url', '/#best')) }}">{{ setting('cats_link', 'مشاهده همه جواهرات ←') }}</a></div></div>
<div class="cat-grid" id="catGrid">
@foreach ($categories as $cat)
<a class="cat {{ $cat->style }}" href="{{ route('category', $cat) }}"><span class="num">{{ $cat->number }}</span><img src="{{ asset('images/'.$cat->image.'.jpg') }}" alt="{{ $cat->name }}" loading="lazy"><div class="cap"><div><h3>{{ $cat->name }}</h3><p>{{ $cat->subtitle }}</p></div><span class="go">←</span></div></a>
@endforeach
</div>
<div class="rail-nav" data-auto="1"></div>
</div></section>
