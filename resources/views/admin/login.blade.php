@extends('layouts.admin')

@section('title', 'ورود')

@section('content')
<form class="login" method="POST" action="{{ route('admin.login.attempt') }}">
  @csrf
  <div class="brand">
    <span class="ic">❖</span>
    <span><b>{{ setting('site_name', 'زرینا') }}</b><small>ZARRINA | FINE JEWELRY</small></span>
  </div>
  <h1>ورود به پنل مدیریت</h1>
  <div class="field">
    <label for="email">ایمیل</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus dir="ltr" placeholder="admin@zarrina.ir">
  </div>
  <div class="field">
    <label for="password">رمز عبور</label>
    <input id="password" type="password" name="password" required dir="ltr" placeholder="••••••••••">
  </div>
  <label class="check"><input type="checkbox" name="remember" value="1"> مرا به خاطر بسپار</label>
  <button class="btn btn-primary" type="submit">ورود به پنل</button>
  <a class="back" href="{{ route('home') }}">← بازگشت به فروشگاه</a>
  @if (\App\Support\DemoSandbox::enabled())
  <div dir="rtl" style="margin-top:16px;padding:14px 16px;border:1px dashed #b9a88f;border-radius:14px;background:#fbf6ee;font-size:12.5px;line-height:2;color:#4a3b2a;text-align:right">
    <b style="display:block;font-size:13px;margin-bottom:2px">ورود نمایشی (بدون دیتابیس)</b>
    هر تغییری که در پنل بدهید فقط در همین مرورگر می‌ماند و برای دیگران نمایش داده نمی‌شود.
    <div>ایمیل: <code dir="ltr">{{ \App\Support\DemoSandbox::DEMO_EMAIL }}</code> &nbsp;|&nbsp; رمز: <code dir="ltr">{{ \App\Support\DemoSandbox::DEMO_PASSWORD }}</code></div>
    <button type="button" onclick="var f=this.closest('form')||this.form||document.querySelector('.login-form form')||document.querySelector('form');f.email.value='{{ \App\Support\DemoSandbox::DEMO_EMAIL }}';f.password.value='{{ \App\Support\DemoSandbox::DEMO_PASSWORD }}';f.submit();" style="width:100%;margin-top:8px;padding:9px 12px;border:0;border-radius:10px;background:#2f2a24;color:#fff;font:inherit;font-weight:700;cursor:pointer">ورود سریع با حساب دمو</button>
  </div>
  @endif
</form>
@endsection
