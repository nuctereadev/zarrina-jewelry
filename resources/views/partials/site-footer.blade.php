@php
  $isHome = request()->routeIs('home');
  $h = fn ($id) => $isHome ? '#'.$id : url('/').'#'.$id;
  $navCats = \App\Models\Category::active()->get()->keyBy('name');
  $catLink = fn ($name, $fallback = 'cats') => isset($navCats[$name]) ? route('category', $navCats[$name]) : $h($fallback);
  $licLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) setting('licenses')))));
  $cartCount = \App\Support\Cart::count();
  $phoneLink = preg_replace('/[^\d+]/', '', (string) setting('phone_link', '+982155501234'));
@endphp
<footer><div class="wrap">
<div class="foot-grid">
<div><a class="logo" href="{{ route('home') }}"><span class="lat">ZARRINA</span><small>FINE JEWELRY</small></a>
<p style="margin-top:16px">{{ setting('footer_about') }}</p>
<div class="socials"><a href="#" class="hot" aria-label="اینستاگرام">◎</a><a href="#" aria-label="تلگرام">✈</a><a href="#" aria-label="واتس‌اپ">✆</a><a href="#" aria-label="پینترست">◍</a></div></div>
<div><h4>فروشگاه</h4><ul><li><a href="{{ $catLink('انگشتر') }}">انگشتر</a></li><li><a href="{{ $catLink('گردنبند') }}">گردنبند</a></li><li><a href="{{ $catLink('گوشواره') }}">گوشواره</a></li><li><a href="{{ $catLink('دستبند') }}">دستبند</a></li><li><a href="{{ $catLink('سرویس') }}">سرویس</a></li><li><a href="{{ $h('brands') }}">برندها</a></li></ul></div>
<div><h4>درباره زرینا</h4><ul><li><a href="{{ route('magazine') }}">داستان ما</a></li><li><a href="{{ $h('best') }}">کالکشن امضا</a></li><li><a href="{{ route('magazine') }}">مجلهٔ زرینا</a></li><li><a href="{{ $h('reviews') }}">تعهد زرینا</a></li></ul></div>
<div><h4>راهنمای خرید</h4><ul><li><a href="{{ $h('faq') }}">ارسال سفارش</a></li><li><a href="{{ $h('faq') }}">تعویض و مرجوعی</a></li><li><a href="{{ $h('faq') }}">راهنمای سایز</a></li><li><a href="{{ route('order.track') }}">پیگیری سفارش</a></li><li><a href="{{ $h('faq') }}">سؤالات متداول</a></li></ul></div>
<div><h4>ارتباط با ما</h4><div class="contact-card">
<div>☎ <a href="tel:{{ $phoneLink }}" dir="ltr">{{ setting('phone_display') }}</a></div>
<div>✉ <a href="mailto:{{ setting('email') }}" dir="ltr">{{ setting('email') }}</a></div>
<div>◉ {{ setting('hours') }}</div>
<div>⌂ {{ setting('address') }}</div>
</div>
<div class="licenses">@foreach (array_chunk($licLines, 2) as $pair)<span>{!! nl2br(e(implode("\n", $pair))) !!}</span>@endforeach</div></div>
</div>
<div class="foot-bottom"><span>{{ setting('copyright') }}</span><button class="totop" id="toTop">بازگشت به بالا ↑</button></div>
</div></footer>

<nav class="bottombar" id="bottombar">
<a href="{{ $h('hero') }}" class="on"><span>⌂</span>خانه</a>
<a href="{{ $h('cats') }}"><span>◇</span>دسته‌ها</a>
<a href="{{ $h('best') }}"><span>✦</span>پیشنهادها</a>
<button id="favBtnM"><span>♡</span>علاقه‌مندی</button>
<a href="{{ route('cart.index') }}" id="cartBtnM"><span class="bb-cart">🛍<i class="badge cart-count" @if ($cartCount === 0) hidden @endif>{{ fa_num($cartCount) }}</i></span>سبد</a>
</nav>
<div class="toast" id="toast" role="status"></div>
