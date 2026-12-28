@extends('layouts.app')

@section('title', 'سبد خرید | '.setting('site_name', 'زرینا'))

@section('content')
<section class="page-sec"><div class="wrap">
  @include('partials.crumbs', ['crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'سبد خرید']]])
  <h1 class="page-title">سبد خرید</h1>

  @if (session('status'))<div class="note-box">{{ session('status') }}</div>@endif

  @if (count($lines) === 0)
    <div class="empty-box">
      <div class="ic">🛍</div>
      <h3>سبد خرید خالی است</h3>
      <p>یک قطعهٔ درخشان انتخاب کن ✦</p>
      <a class="btn" href="{{ route('home') }}#best">دیدن پرفروش‌ها ←</a>
    </div>
  @else
    <div class="cart-grid">
      <div>
        @foreach ($lines as $line)
          @php($p = $line['product'])
          <div class="cart-row">
            <a class="cart-thumb" href="{{ route('product', $p) }}"><img src="{{ asset('images/'.($p->image ?: 'ring-stack').'.jpg') }}" alt="{{ $p->name }}"></a>
            <div class="cart-info">
              <h3><a href="{{ route('product', $p) }}">{{ $p->name }}</a></h3>
              <div class="meta">{{ $p->meta }}</div>
              <div class="price">{{ toman($p->price) }} <small>تومان</small></div>
            </div>
            <div class="cart-qty">
              <form method="POST" action="{{ route('cart.update', $p) }}">
                @csrf @method('PUT')
                <input type="number" name="qty" value="{{ $line['qty'] }}" min="0" max="20" aria-label="تعداد">
                <button class="btn outline btn-sm" type="submit">به‌روزرسانی</button>
              </form>
              <form method="POST" action="{{ route('cart.remove', $p) }}" onsubmit="return confirm('این محصول از سبد حذف شود؟')">
                @csrf @method('DELETE')
                <button class="remove-link" type="submit">حذف</button>
              </form>
            </div>
            <div class="cart-total">{{ toman($line['total']) }} <small>تومان</small></div>
          </div>
        @endforeach
      </div>
      <aside class="summary-card">
        <h3>خلاصهٔ سفارش</h3>
        @if ($remaining > 0)
          <div class="ship-note">{{ toman($remaining) }} تومان تا ارسال رایگان مانده است.</div>
        @else
          <div class="ship-note ok">ارسال سفارش شما رایگان است ✓</div>
        @endif
        <div class="sum-line"><span>جمع کالاها</span><b>{{ toman($subtotal) }} تومان</b></div>
        <div class="sum-line"><span>هزینهٔ ارسال</span><b>{{ $shipping === 0 ? 'رایگان' : toman($shipping).' تومان' }}</b></div>
        <div class="sum-line total"><span>مبلغ نهایی</span><b>{{ toman($total) }} تومان</b></div>
        <a class="btn gold" href="{{ route('checkout') }}" style="width:100%;justify-content:center">ادامه و ثبت سفارش ←</a>
        <a class="link" href="{{ route('home') }}" style="display:block;text-align:center;margin-top:12px">ادامهٔ خرید ←</a>
      </aside>
    </div>
  @endif
</div></section>
@endsection
