@extends('layouts.app')

@section('title', 'سفارش ثبت شد | '.setting('site_name', 'زرینا'))

@section('content')
<section class="page-sec"><div class="wrap">
  <div class="success">
    <div class="tick">✓</div>
    <h1>سفارش شما ثبت شد</h1>
    <p class="page-sub">{{ setting('order_success_text') }}</p>
    <div class="order-num" dir="ltr">{{ $order->number }}</div>

    <div class="order-box">
      <div class="order-line"><span>نام گیرنده</span><b>{{ $order->customer_name }}</b></div>
      <div class="order-line"><span>شماره تماس</span><b dir="ltr">{{ $order->phone }}</b></div>
      <div class="order-line"><span>نشانی</span><b>{{ $order->city }}، {{ $order->address }}</b></div>
      @foreach ($order->items as $item)
        <div class="order-line"><span>{{ $item->name }} × {{ fa_num($item->qty) }}</span><b>{{ toman($item->total) }} تومان</b></div>
      @endforeach
      <div class="order-line"><span>ارسال</span><b>{{ $order->shipping === 0 ? 'رایگان' : toman($order->shipping).' تومان' }}</b></div>
      <div class="order-line"><span>مبلغ نهایی</span><b>{{ toman($order->total) }} تومان</b></div>
      <div class="order-line"><span>وضعیت</span><b>{{ $order->status_label }}</b></div>
    </div>

    <p class="page-sub" style="margin-top:14px">شمارهٔ سفارش و شمارهٔ تماس را نگه دار؛ با آن‌ها می‌توانی <a class="link" href="{{ route('order.track', ['number' => $order->number, 'phone' => $order->phone]) }}">سفارش را پیگیری کنی</a>.</p>

    <div class="success-actions">
      <a class="btn" href="{{ route('home') }}">ادامهٔ خرید ←</a>
      <a class="btn outline" href="{{ route('order.track') }}">پیگیری سفارش</a>
    </div>
  </div>
</div></section>
@endsection
