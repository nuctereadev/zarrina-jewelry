@php
  $lnk = fn ($l) => str_starts_with(trim((string) $l), '/#') ? '#'.substr(trim((string) $l), 2) : url(trim((string) $l) ?: '/');
  $zodiac = $showcases->get('zodiac');
  $zp = $zodiac?->product;
@endphp
<section id="new"><div class="wrap">
<div class="sec-head"><div><span class="tag">{{ setting('new_tag') }}</span><h2 style="margin-top:14px">{!! hl(setting('new_title')) !!}</h2></div>
<div class="side"><p>{{ setting('new_lead') }}</p><a class="link" href="{{ $lnk(setting('new_link', '/#gifts')) }}">{{ setting('new_link_label', 'همه تازه‌ها ←') }}</a></div></div>
<div class="split">
<div>
<div class="rail" id="newRail">
@foreach ($fresh as $product)
<x-product-card :product="$product" />
@endforeach
</div>
<div class="rail-nav" data-for="newRail"></div>
<div class="brand-cards" id="brandCards">
@foreach ($brands as $brand)
<article class="brand-card"><div><div class="lat">{{ $brand->latin }}</div><h4>{{ $brand->name }}</h4><p>{{ $brand->tagline }}</p><div class="thumbs">
@foreach (($brand->thumbs ?? []) as $thumb)
<img src="{{ asset('images/'.$thumb.'.jpg') }}" alt="{{ $brand->name }}" loading="lazy">
@endforeach
</div></div><a class="go" href="{{ route('brand', $brand) }}" aria-label="{{ $brand->name }}">←</a></article>
@endforeach
</div>
</div>
@if ($zp)
<aside class="vbanner"><small>{{ $zodiac->kicker }}</small><h3>{{ $zodiac->title ?: $zp->name }}</h3>
<img src="{{ asset('images/'.$zp->image.'.jpg') }}" alt="{{ $zp->name }}" loading="lazy">
<div class="lat">{{ $zodiac->latin ?: $zp->name }}</div>
<div class="pr">{{ toman($zp->price) }} <small>تومان</small></div>
<a class="btn light" href="{{ route('product', $zp) }}">مشاهده و خرید ←</a></aside>
@endif
</div>
</div></section>
