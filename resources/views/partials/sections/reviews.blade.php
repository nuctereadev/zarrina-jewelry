@php
  $lnk = fn ($l) => str_starts_with(trim((string) $l), '/#') ? '#'.substr(trim((string) $l), 2) : url(trim((string) $l) ?: '/');
  $rv = $showcases->get('review_banner');
  $rp = $rv?->product;
@endphp
<section id="reviews"><div class="wrap">
<div class="sec-head"><div><span class="tag">{{ setting('reviews_tag') }}</span><h2 class="fit" style="margin-top:14px;--fit:13.7">{!! hl(setting('reviews_title')) !!}</h2></div>
<div class="side"><p>{{ setting('reviews_lead') }}</p><a class="link" href="{{ $lnk(setting('reviews_link', '/#journal')) }}">{{ setting('reviews_link_label', 'همه نظرات ←') }}</a></div></div>
<div class="split rev">
@if ($rp)
<aside class="vbanner"><small>{{ $rv->kicker }}</small><h3>{{ $rv->title ?: $rp->name }}</h3>
<img src="{{ asset('images/'.$rp->image.'.jpg') }}" alt="{{ $rp->name }}" loading="lazy">
<div class="lat">{{ $rv->latin ?: $rp->name }}</div>
<div class="pr">{{ toman($rp->price) }} <small>تومان</small></div>
<a class="btn light" href="{{ $lnk(setting('reviews_banner_cta', '/#gifts')) }}">{{ setting('reviews_banner_cta_label', 'مشاهده هدیه‌ها ←') }}</a></aside>
@endif
<div><div class="rail" id="reviewRail">
@foreach ($reviews as $review)
<article class="review"><div class="top"><div class="who"><b>{{ $review->name }}</b><span>{{ $review->date_label }}</span></div><span class="verified">✓ خرید تأییدشده</span></div>
<div class="stars">{{ $review->stars_label }}</div><p>{{ $review->text }}</p>
@if ($review->product)
<a class="bought" href="{{ route('product', $review->product) }}"><img src="{{ asset('images/'.$review->product->image.'.jpg') }}" alt="{{ $review->product->name }}" loading="lazy">{{ $review->product->name }}<span style="margin-inline-start:auto">←</span></a>
@endif
</article>
@endforeach
</div><div class="rail-nav" data-for="reviewRail"></div></div>
</div>
</div></section>
