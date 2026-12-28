@extends('layouts.app')

@section('title', 'ثبت سفارش | '.setting('site_name', 'زرینا'))

@section('content')
<section class="page-sec"><div class="wrap">
  @include('partials.crumbs', ['crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'سبد خرید', 'url' => route('cart.index')], ['label' => 'ثبت سفارش']]])
  <h1 class="page-title">ثبت سفارش</h1>

  @if ($errors->any())
    <div class="note-box error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
  @endif
  @if (setting('checkout_note'))
    <div class="note-box">{{ setting('checkout_note') }}</div>
  @endif

  <form method="POST" action="{{ route('checkout.store') }}" class="checkout-grid">
    @csrf
    <div class="form-card">
      <h3>اطلاعات گیرنده</h3>
      <div class="form-grid-2">
        <div class="field">
          <label for="customer_name">نام و نام خانوادگی</label>
          <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" required maxlength="120">
        </div>
        <div class="field">
          <label for="phone">شماره تماس</label>
          <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required maxlength="20" dir="ltr" placeholder="09121234567">
        </div>
        <div class="field">
          <label for="city">شهر</label>
          <input id="city" type="text" name="city" value="{{ old('city') }}" required maxlength="60">
        </div>
        <div class="field">
          <label for="postal_code">کد پستی (اختیاری)</label>
          <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code') }}" maxlength="15" dir="ltr">
        </div>
        <div class="field full">
          <label for="address">نشانی کامل</label>
          <textarea id="address" name="address" rows="3" required maxlength="500">{{ old('address') }}</textarea>
        </div>
        <div class="field full">
          <label for="note">توضیح سفارش (اختیاری)</label>
          <textarea id="note" name="note" rows="2" maxlength="500" placeholder="مثلاً سایز انگشتر یا پیام کارت هدیه">{{ old('note') }}</textarea>
        </div>
      </div>
    </div>

    <aside class="summary-card">
      <h3>سفارش شما</h3>
      @foreach ($lines as $line)
        <div class="sum-line"><span>{{ $line['product']->name }} × {{ fa_num($line['qty']) }}</span><b>{{ toman($line['total']) }}</b></div>
      @endforeach
      <div class="sum-line"><span>ارسال</span><b>{{ $shipping === 0 ? 'رایگان' : toman($shipping) }}</b></div>
      <div class="sum-line total"><span>مبلغ نهایی</span><b>{{ toman($total) }} تومان</b></div>
      <button class="btn gold" type="submit" style="width:100%;justify-content:center">ثبت نهایی سفارش ←</button>
      <a class="link" href="{{ route('cart.index') }}" style="display:block;text-align:center;margin-top:12px">بازگشت به سبد خرید</a>
    </aside>
  </form>
</div></section>
@endsection
