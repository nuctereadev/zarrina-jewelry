@extends('layouts.app')

@section('title', $product->name.' | '.setting('site_name', 'زرینا'))
@section('description', $product->meta ?: setting('default_description'))

@section('content')
<section class="page-sec"><div class="wrap">
  @include('partials.crumbs', ['crumbs' => $crumbs])
  <div class="pdp">
    <div class="pdp-img">
      <img src="{{ asset('images/'.($product->image ?: 'ring-stack').'.jpg') }}" alt="{{ $product->name }}">
      @if ($product->badge)<span class="new">{{ $product->badge }}</span>@endif
    </div>
    <div class="pdp-info">
      @if ($product->brand)
        <a class="brand-lat" href="{{ route('brand', $product->brand) }}">{{ $product->brand->latin }} · {{ $product->brand->name }}</a>
      @endif
      <h1>{{ $product->name }}</h1>
      @if ($product->rating)
        <div class="stars">★★★★★ <span>{{ $product->rating }} ({{ fa_num($product->votes) }} نظر)</span></div>
      @endif
      <p class="pdp-meta">{{ $product->meta }}</p>
      <div class="pdp-price">
        <span class="price">{{ toman($product->price) }} <small>تومان</small></span>
        @if ($product->old_price && $product->old_price > $product->price)
          <small class="old-price">{{ toman($product->old_price) }} تومان</small>
        @endif
      </div>
      @if ($product->colors)
        <div class="pdp-row">
          <span>رنگ‌بندی:</span>
          <div class="dots-c">@foreach ($product->colors as $c)<i style="background:{{ $c }}"></i>@endforeach</div>
        </div>
      @endif
      <div class="pdp-row">
        <span>موجودی:</span>
        @if ($product->stock > 0)
          <b class="in-stock">{{ fa_num($product->stock) }} عدد در انبار</b>
        @else
          <b class="out-stock">فعلاً ناموجود</b>
        @endif
      </div>
      <div class="pdp-actions">
        <button class="btn gold add-to-cart" data-name="{{ $product->name }}" data-url="{{ route('cart.add', $product) }}" @disabled($product->stock <= 0)>افزودن به سبد خرید 🛍</button>
        <a class="btn outline" href="{{ route('cart.index') }}">مشاهدهٔ سبد خرید</a>
      </div>
      <div class="pdp-notes">
        <div>◉ فاکتور رسمی و شناسنامهٔ اصالت برای هر قطعه</div>
        <div>🚚 ارسال بیمه‌شده؛ رایگان برای سفارش‌های بالای {{ toman(\App\Support\Cart::FREE_SHIPPING_FROM) }} تومان</div>
        <div>↺ امکان تعویض تا ۷ روز پس از تحویل</div>
      </div>
    </div>
  </div>

  <div class="pdp-desc">
    <h2>دربارهٔ این قطعه</h2>
    @foreach (preg_split('/\n+/', trim((string) $product->description)) as $para)
      @if (trim($para) !== '')<p>{{ $para }}</p>@endif
    @endforeach
  </div>

  @if (count($related) > 0)
    <div class="related-head">
      <h2>قطعه‌های مشابه</h2>
      <a class="link" href="{{ route('search') }}">همه جواهرات ←</a>
    </div>
    <div class="pgrid">
      @foreach ($related as $item)
        <x-product-card :product="$item" />
      @endforeach
    </div>
  @endif
</div></section>
@endsection
