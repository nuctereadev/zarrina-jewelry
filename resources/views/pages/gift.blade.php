@extends('layouts.app')

@section('title', $gift->name.' | '.setting('site_name', 'زرینا'))

@section('content')
<section class="page-sec"><div class="wrap">
  @include('partials.crumbs', ['crumbs' => $crumbs])
  <div class="gift-hero">
    <div>
      <span class="tag">{{ $gift->latin }}</span>
      <h1 class="page-title">{{ $gift->name }}</h1>
      <p class="page-sub">{{ $gift->tagline }}</p>
    </div>
    <img src="{{ asset('images/'.($gift->image ?: 'heart-necklace').'.jpg') }}" alt="{{ $gift->name }}">
  </div>
  <div class="pgrid cols-4">
    @foreach ($gift->products as $product)
      <x-product-card :product="$product" />
    @endforeach
  </div>
  <div class="note-box">همهٔ سفارش‌های زرینا در بسته‌بندی آمادهٔ هدیه و با کارت پیام ارسال می‌شوند.</div>
</div></section>
@endsection
