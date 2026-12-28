@php($lnk = fn ($l) => str_starts_with(trim((string) $l), '/#') ? '#'.substr(trim((string) $l), 2) : url(trim((string) $l) ?: '/'))
<section id="best" style="padding-top:10px"><div class="wrap"><div class="band">
<div class="band-head"><div><span class="tag" style="background:rgba(255,255,255,.1);color:var(--gold2);border-color:rgba(255,255,255,.25)">{{ setting('best_tag') }}</span>
<h2 style="margin-top:14px">{!! hl(setting('best_title')) !!}</h2>
<p>{{ setting('best_lead') }}</p>
<div style="margin-top:20px"><a class="btn gold" href="{{ $lnk(setting('best_cta_link', '/#new')) }}">{{ setting('best_cta', 'مشاهده همه ←') }}</a></div></div>
<img class="gem" src="{{ asset('images/emerald-gem.jpg') }}" alt="سنگ زمرد با قاب طلا" loading="lazy"></div>
<div class="rail desktop-grid cols3" id="bestRail">
@foreach ($best as $product)
<x-product-card :product="$product" />
@endforeach
</div>
<div class="rail-nav" data-for="bestRail"></div>
</div></div></section>
