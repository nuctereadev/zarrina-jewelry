@php
  $isHome = request()->routeIs('home');
  $h = fn ($id) => $isHome ? '#'.$id : url('/').'#'.$id;
  $resolve = function ($link) use ($h) {
      $link = trim((string) $link);
      if ($link === '') return '#';
      if (str_starts_with($link, '/#')) return $h(substr($link, 2));
      if (str_starts_with($link, '#')) return $link;
      return url($link);
  };
  $navCats = \App\Models\Category::active()->get()->keyBy('name');
  $catLink = fn ($name) => isset($navCats[$name]) ? route('category', $navCats[$name]) : $h('cats');
  $cartCount = \App\Support\Cart::count();
@endphp
<div class="topbar"><div class="wrap">
<a href="{{ $resolve(setting('topbar_left_link', '/#faq')) }}">{{ setting('topbar_left', '◉ مشاوره خرید آنلاین') }}</a>
<a href="{{ $resolve(setting('topbar_mid_link', '/#hero')) }}">{{ setting('topbar_mid', '✦ کالکشن امضای زرینا رسید') }}</a>
<a href="{{ $resolve(setting('topbar_right_link', '/#faq')) }}" class="hide-m">{{ setting('topbar_right', 'راهنمای سایز · پیگیری سفارش') }}</a>
</div></div>
<header>
<div class="wrap hrow">
<button class="burger" id="burger" aria-label="منو">☰</button>
<label class="search">⌕<input id="searchInput" value="{{ request()->routeIs('search') ? request('q') : '' }}" placeholder="{{ setting('search_placeholder', 'جستجو میان انگشتر، گردنبند، برند...') }}"></label>
<a class="logo" href="{{ route('home') }}"><span class="lat">ZARRINA</span><small>FINE JEWELRY</small></a>
<div class="hacts">
<a class="login" href="{{ $h('faq') }}">ورود | عضویت</a>
<button class="iconbtn" id="favBtn" aria-label="علاقه‌مندی‌ها">♡<span class="badge" id="favCount" hidden>۰</span></button>
<a class="iconbtn" id="cartBtn" href="{{ route('cart.index') }}" aria-label="سبد خرید">🛍<span class="badge cart-count" @if ($cartCount === 0) hidden @endif>{{ fa_num($cartCount) }}</span></a>
</div>
</div>
<nav class="main"><div class="wrap">
<a href="{{ $h('new') }}">تازه‌ها</a><a href="{{ $catLink('گوشواره') }}">گوشواره</a><a href="{{ $catLink('انگشتر') }}">انگشتر</a><a href="{{ $catLink('سرویس') }}">سرویس</a><a href="{{ $catLink('دستبند') }}">دستبند</a><a href="{{ $catLink('گردنبند') }}">گردنبند</a><a href="{{ $h('brands') }}">برندها</a><a href="{{ $h('best') }}" class="hot">✦ پیشنهادهای ویژه</a><a href="{{ $h('gifts') }}">هدیه</a>
</div></nav>
<div class="mnav" id="mnav">
<a href="{{ $h('new') }}">تازه‌ها</a><a href="{{ $catLink('گوشواره') }}">گوشواره</a><a href="{{ $catLink('انگشتر') }}">انگشتر</a><a href="{{ $catLink('سرویس') }}">سرویس</a><a href="{{ $catLink('دستبند') }}">دستبند</a><a href="{{ $catLink('گردنبند') }}">گردنبند</a><a href="{{ $h('brands') }}">برندها</a><a href="{{ $h('best') }}">✦ پیشنهادهای ویژه</a><a href="{{ $h('gifts') }}">هدیه</a><a href="{{ $h('faq') }}">ورود | عضویت</a>
</div>
</header>
