@php($lnk = fn ($l) => str_starts_with(trim((string) $l), '/#') ? '#'.substr(trim((string) $l), 2) : url(trim((string) $l) ?: '/'))
<section id="gifts"><div class="wrap">
<div class="sec-head"><div><span class="tag">{{ setting('gifts_tag') }}</span><h2 class="fit" style="margin-top:14px;--fit:13.9">{!! hl(setting('gifts_title')) !!}</h2></div>
<div class="side"><p>{{ setting('gifts_lead') }}</p><a class="link" href="{{ $lnk(setting('gifts_link', '/#gifts')) }}">{{ setting('gifts_link_label', 'همه هدیه‌ها ←') }}</a></div></div>
<div id="giftRows">
@foreach ($gifts as $gift)
<div class="gift-row">
<div class="gift-banner"><span class="lat">{{ $gift->latin }}</span><h3>{{ $gift->name }}</h3><p>{{ $gift->tagline }}</p><img src="{{ asset('images/'.$gift->image.'.jpg') }}" alt="{{ $gift->name }}" loading="lazy"></div>
<div><div class="gift-items" id="giftItems{{ $gift->id }}">
@foreach ($gift->products as $product)
<x-product-card :product="$product" />
@endforeach
</div><div class="rail-nav" data-for="giftItems{{ $gift->id }}"></div><div class="gift-link"><a class="link" href="{{ route('gift', $gift) }}">{{ $gift->link_label ?: 'همه هدیه‌های '.$gift->name }} ←</a></div></div>
</div>
@endforeach
</div>
</div></section>
