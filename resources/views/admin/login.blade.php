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
</form>
@endsection
