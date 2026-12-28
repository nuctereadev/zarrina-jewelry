@php($lnk = fn ($l) => str_starts_with(trim((string) $l), '/#') ? '#'.substr(trim((string) $l), 2) : url(trim((string) $l) ?: '/'))
<section id="brands"><div class="wrap">
<div class="sec-head"><div><span class="tag">{{ setting('brands_tag') }}</span><h2 class="fit" style="margin-top:14px;--fit:15.9">{!! hl(setting('brands_title')) !!}</h2></div>
<div class="side"><p>{{ setting('brands_lead') }}</p><a class="link" href="{{ $lnk(setting('brands_link', '/#budget')) }}">{{ setting('brands_link_label', 'همه برندها ←') }}</a></div></div>
<div class="big2">
@foreach (['big_1', 'big_2'] as $slot)
@php($big = $showcases->get($slot))
@if ($big && $big->product)
@php($bp = $big->product)
<article class="big-card"><div><small>{{ $big->kicker }}</small><h3>{{ $big->title ?: $bp->name }}</h3><div class="pr">{{ toman($bp->price) }} <small>تومان</small></div><a class="btn light" href="{{ route('product', $bp) }}">مشاهده و خرید ←</a></div><img src="{{ asset('images/'.$bp->image.'.jpg') }}" alt="{{ $bp->name }}" loading="lazy"></article>
@endif
@endforeach
</div>
</div></section>
