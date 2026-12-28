@props(['product'])
@php($img = asset('images/'.($product->image ?: 'ring-stack.jpg')))
<article class="pcard" data-href="{{ route('product', $product) }}">
  <div class="ph">
    <img src="{{ $img }}" alt="{{ $product->name }}" loading="lazy">
    @if ($product->badge)<span class="new">{{ $product->badge }}</span>@endif
    <button class="heart" data-id="{{ $product->id }}" aria-label="علاقه‌مندی {{ $product->name }}">♡</button>
    <div class="hoverbar">
      <button class="add-to-cart" data-name="{{ $product->name }}" data-url="{{ route('cart.add', $product) }}">افزودن به سبد</button>
      <button class="ghost quick" data-name="{{ $product->name }}">نمایش سریع</button>
    </div>
  </div>
  <div class="body">
    @if ($product->rating)<div class="stars">★★★★★ <span>{{ $product->rating }} ({{ fa_num($product->votes) }} نظر)</span></div>@endif
    <h3><a href="{{ route('product', $product) }}">{{ $product->name }}</a></h3>
    <div class="meta">{{ $product->meta }}</div>
    @if ($product->colors)<div class="dots-c">@foreach ($product->colors as $c)<i style="background:{{ $c }}"></i>@endforeach</div>@endif
    <div class="price-row">
      <div class="price">{{ toman($product->price) }} <small>تومان</small></div>
      <button class="addbtn add-to-cart" data-name="{{ $product->name }}" data-url="{{ route('cart.add', $product) }}" aria-label="افزودن {{ $product->name }} به سبد">🛍</button>
    </div>
  </div>
</article>
