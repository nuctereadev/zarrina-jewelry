@extends('layouts.app')

@section('title', 'مجلهٔ زرینا | '.setting('site_name', 'زرینا'))

@section('content')
<section class="page-sec"><div class="wrap">
  @include('partials.crumbs', ['crumbs' => $crumbs])
  <h1 class="page-title">مجلهٔ زرینا</h1>
  <p class="page-sub">داستان‌ها، راهنماها و الهام برای انتخاب بهتر، نگهداری درست و استایلی که به تو بیاید.</p>
  <div class="pgrid cols-3">
    @foreach ($articles as $article)
      <article class="jcard"><a class="ph" href="{{ route('article', $article) }}"><img src="{{ asset('images/'.$article->image.'.jpg') }}" alt="{{ $article->title }}" loading="lazy"><span class="cat-tag">✦ {{ $article->tag }}</span><span class="jname">Journal</span></a>
      <h3><a href="{{ route('article', $article) }}">{{ $article->title }}</a></h3><p>{{ $article->excerpt }}</p><div class="meta"><span>◷ {{ $article->read_time }}</span><a class="link" href="{{ route('article', $article) }}">خواندن مقاله ←</a></div></article>
    @endforeach
  </div>
</div></section>
@endsection
