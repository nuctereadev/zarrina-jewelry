@extends('layouts.app')

@section('title', 'پیگیری سفارش | '.setting('site_name', 'زرینا'))

@section('content')
<section class="page-sec"><div class="wrap">
  @include('partials.crumbs', ['crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'پیگیری سفارش']]])
  <h1 class="page-title">پیگیری سفارش</h1>
  <p class="page-sub">شمارهٔ سفارش (مثل ZR-….) و شمارهٔ تماسی که با آن سفارش داده‌ای را وارد کن.</p>

  <form class="form-card track-form" method="GET" action="{{ route('order.track') }}">
    <div class="form-grid-2">
      <div class="field">
        <label for="number">شمارهٔ سفارش</label>
        <input id="number" type="text" name="number" value="{{ $number }}" required dir="ltr" placeholder="ZR-000000-0000">
      </div>
      <div class="field">
        <label for="phone">شمارهٔ تماس</label>
        <input id="phone" type="tel" name="phone" value="{{ $phone }}" required dir="ltr" placeholder="09121234567">
      </div>
    </div>
    <button class="btn gold" type="submit">پیگیری سفارش ←</button>
  </form>

  @if ($searched)
    @if ($order)
      <div class="order-box" style="margin-top:20px">
        <div class="order-line"><span>شمارهٔ سفارش</span><b dir="ltr">{{ $order->number }}</b></div>
        <div class="order-line"><span>وضعیت</span><b><span class="pill {{ $order->status }}">{{ $order->status_label }}</span></b></div>
        <div class="order-line"><span>تاریخ ثبت</span><b>{{ fa_num($order->created_at->format('Y/m/d H:i')) }}</b></div>
        <div class="order-line"><span>گیرنده</span><b>{{ $order->customer_name }} · {{ $order->city }}</b></div>
        @foreach ($order->items as $item)
          <div class="order-line"><span>{{ $item->name }} × {{ fa_num($item->qty) }}</span><b>{{ toman($item->total) }} تومان</b></div>
        @endforeach
        <div class="order-line"><span>مبلغ نهایی</span><b>{{ toman($order->total) }} تومان</b></div>
      </div>
    @else
      <div class="note-box error" style="margin-top:20px">سفارشی با این شماره و شمارهٔ تماس پیدا نشد. هر دو را دوباره بررسی کن.</div>
    @endif
  @endif
</div></section>
@endsection
