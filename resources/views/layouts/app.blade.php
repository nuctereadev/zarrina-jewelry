<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#14110d">
<title>@yield('title', setting('site_title', 'زرینا | جواهرات طلا'))</title>
<meta name="description" content="@yield('description', setting('default_description'))">
<link rel="icon" href="data:,">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800;900&family=Cormorant+Garamond:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
<link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>
@include('partials.site-header')
<main>
@yield('content')
</main>
@include('partials.site-footer')
<script>
window.ZARRINA = {
  cartCount: {{ \App\Support\Cart::count() }},
  urls: { search: @json(route('search')) },
  chatOffline: @json(setting('chat_offline', 'گفت‌وگوی آنلاین به‌زودی وصل می‌شود؛ فعلاً با ۰۲۱-۵۵۵۰۱۲۳۴ در تماس باش'))
};
</script>
<script src="{{ asset('js/site.js') }}"></script>
@stack('scripts')
</body>
</html>
