@extends('layouts.app')

@section('title', $article->title.' | مجلهٔ '.setting('site_name', 'زرینا'))
@section('description', $article->excerpt ?: setting('default_description'))

@section('content')
<section class="page-sec"><div class="wrap">
  @include('partials.crumbs', ['crumbs' => $crumbs])
  <article class="article-page">
    <span class="tag">✦ {{ $article->tag }}</span>
    <h1>{{ $article->title }}</h1>
    <div class="article-meta"><span>◷ {{ $article->read_time }}</span><span>·</span><span>مجلهٔ زرینا</span></div>
    <img class="article-cover" src="{{ asset('images/'.($article->image ?: 'ear-hoop').'.jpg') }}" alt="{{ $article->title }}">
    @if ($article->excerpt)<p class="article-lead">{{ $article->excerpt }}</p>@endif
    <div class="article-body">
      @foreach (preg_split('/\n+/', trim((string) $article->body)) as $para)
        @if (trim($para) !== '')<p>{{ $para }}</p>@endif
      @endforeach
    </div>
  </article>

  @if (count($more) > 0)
    <div class="related-head">
      <h2>مقاله‌های دیگر</h2>
      <a class="link" href="{{ route('magazine') }}">همهٔ مقاله‌ها ←</a>
    </div>
    <div class="pgrid cols-3">
      @foreach ($more as $item)
        <article class="jcard"><a class="ph" href="{{ route('article', $item) }}"><img src="{{ asset('images/'.$item->image.'.jpg') }}" alt="{{ $item->title }}" loading="lazy"><span class="cat-tag">✦ {{ $item->tag }}</span><span class="jname">Journal</span></a>
        <h3><a href="{{ route('article', $item) }}">{{ $item->title }}</a></h3><p>{{ $item->excerpt }}</p><div class="meta"><span>◷ {{ $item->read_time }}</span><a class="link" href="{{ route('article', $item) }}">خواندن مقاله ←</a></div></article>
      @endforeach
    </div>
  @endif
</div></section>
@endsection
