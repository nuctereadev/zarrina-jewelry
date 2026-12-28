@php
  $sky = $showcases->get('skyline');
  $sp = $sky?->product;
@endphp
@if ($sp)
<section style="padding-top:26px"><div class="wrap">
<div class="big-card skyline-card">
<div><small>{{ $sky->kicker }}</small><h3 class="sky-h3">{{ $sky->title ?: $sp->name }}</h3>
<div class="lat" style="color:#e9dfc8;letter-spacing:.18em">{{ $sky->latin ?: $sp->name }}</div>
<div class="pr" style="margin-top:10px">{{ toman($sp->price) }} <small>تومان</small></div>
<a class="btn light" href="{{ route('product', $sp) }}">مشاهده و خرید ←</a></div>
<img src="{{ asset('images/'.$sp->image.'.jpg') }}" alt="{{ $sp->name }}" loading="lazy">
</div>
</div></section>
@endif
