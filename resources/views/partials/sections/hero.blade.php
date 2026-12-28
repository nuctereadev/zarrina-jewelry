@php
  $float = $showcases->get('hero_float');
  $fp = $float?->product;
  $lnk = fn ($l) => str_starts_with(trim((string) $l), '/#') ? '#'.substr(trim((string) $l), 2) : url(trim((string) $l) ?: '/');
  $tabs = $heroTabs ?? [];
@endphp
<section class="hero" id="hero"><div class="wrap">
<div class="hero-grid">
<div class="hero-copy">
<span class="tag">{{ setting('hero_tag') }}</span>
<h1><span class="hl">{!! hl(setting('hero_title1')) !!}</span> <span class="hl">{!! hl(setting('hero_title2')) !!}</span></h1>
<p class="sub">{{ setting('hero_sub') }}</p>
<div class="cta"><a class="btn" href="{{ $lnk(setting('hero_cta_link', '/#best')) }}">{{ setting('hero_cta', 'مشاهده کالکشن') }}<span class="arr">←</span></a><a class="link" href="{{ $lnk(setting('hero_link_url', '/#cats')) }}">{{ setting('hero_link') }}</a></div>
<div class="mini"><h4>{{ setting('hero_mini_title') }} <a href="{{ $lnk(setting('hero_mini_link', '/#new')) }}">{{ setting('hero_mini_link') }}</a></h4><div class="mini-row" id="miniRow">
@foreach ($minis as $m)
<a class="mini-item" href="{{ route('product', $m) }}"><img src="{{ asset('images/'.$m->image.'.jpg') }}" alt="{{ $m->name }}"><span>{{ $m->name }}</span></a>
@endforeach
</div></div>
</div>
<div class="hero-img">
<img src="{{ asset('images/hero-woman.jpg') }}" alt="{{ setting('hero_img_alt') }}">
<span class="chip">{{ setting('hero_chip') }}</span>
@if ($fp)
<div class="float-card"><img src="{{ asset('images/'.$fp->image.'.jpg') }}" alt="{{ $fp->name }}"><div class="fc-row"><div><h5>{{ $fp->name }}</h5><p>{{ $float->kicker }}</p></div><button class="plus add-to-cart" data-name="{{ $fp->name }}" data-url="{{ route('cart.add', $fp) }}" aria-label="افزودن به سبد">+</button></div></div>
@endif
</div>
<div class="hero-side"><img src="{{ asset('images/hero-man.jpg') }}" alt="مرد با انگشتر طلا"><div class="cap"><b>{{ setting('hero_side_num') }}</b>{{ setting('hero_side_label') }}</div></div>
</div>
<div class="hero-under">
<div class="items">
@foreach ($tabs as $tab)
<div class="it {{ $loop->first ? 'on' : '' }}"><b>{{ $tab['title'] }}</b><span>{{ $tab['sub'] }}</span></div>
@endforeach
</div>
<div class="counter"><button id="heroPrev" aria-label="قبلی">→</button><span id="heroCnt">۰۱ / ۰۳</span><button class="fill" id="heroNext" aria-label="بعدی">←</button></div>
</div>
</div></section>
