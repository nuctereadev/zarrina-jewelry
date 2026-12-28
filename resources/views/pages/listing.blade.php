@extends('layouts.app')

@section('title', $title.' | '.setting('site_name', 'زرینا'))

@section('content')
<section class="page-sec"><div class="wrap">
  @include('partials.crumbs', ['crumbs' => $crumbs ?? []])
  <div class="page-head">
    <div>
      <h1 class="page-title">{{ $title }}</h1>
      @if (! empty($subtitle))<p class="page-sub">{{ $subtitle }}</p>@endif
    </div>
    <form class="sortbar" method="GET" action="{{ url()->current() }}">
      @foreach (request()->only(['q', 'min', 'max']) as $k => $v)
        @if ($v !== null && $v !== '')<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
      @endforeach
      <label>مرتب‌سازی:
        <select name="sort" onchange="this.form.submit()">
          <option value="" @selected(! request('sort'))>پیشنهاد زرینا</option>
          <option value="new" @selected(request('sort') === 'new')>جدیدترین</option>
          <option value="cheap" @selected(request('sort') === 'cheap')>ارزان‌ترین</option>
          <option value="expensive" @selected(request('sort') === 'expensive')>گران‌ترین</option>
          <option value="popular" @selected(request('sort') === 'popular')>محبوب‌ترین</option>
        </select>
      </label>
    </form>
  </div>

  @if (count($products) === 0)
    <div class="empty-box">
      <div class="ic">✦</div>
      <h3>قطعه‌ای با این مشخصات پیدا نشد</h3>
      <p>فیلترها را عوض کن یا از میان همهٔ جواهرات زرینا انتخاب کن.</p>
      <a class="btn" href="{{ route('search') }}">دیدن همهٔ جواهرات ←</a>
    </div>
  @else
    <div class="pgrid">
      @foreach ($products as $product)
        <x-product-card :product="$product" />
      @endforeach
    </div>
  @endif
</div></section>
@endsection
