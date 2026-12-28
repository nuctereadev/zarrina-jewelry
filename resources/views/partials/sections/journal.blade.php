<section id="journal"><div class="wrap">
<div class="sec-head"><div><span class="tag">{{ setting('journal_tag') }}</span><h2 style="margin-top:14px">{!! hl(setting('journal_title')) !!}</h2></div>
<div class="side"><p>{{ setting('journal_lead') }}</p></div></div>
<div class="rail desktop-grid cols3" id="journalRail">
@foreach ($articles as $article)
<article class="jcard"><a class="ph" href="{{ route('article', $article) }}"><img src="{{ asset('images/'.$article->image.'.jpg') }}" alt="{{ $article->title }}" loading="lazy"><span class="cat-tag">✦ {{ $article->tag }}</span><span class="jname">Journal</span></a>
<h3><a href="{{ route('article', $article) }}">{{ $article->title }}</a></h3><p>{{ $article->excerpt }}</p><div class="meta"><span>◷ {{ $article->read_time }}</span><a class="link" href="{{ route('article', $article) }}">خواندن مقاله ←</a></div></article>
@endforeach
</div>
<div class="rail-nav" data-for="journalRail"></div>
<div class="center-btn"><a class="btn outline" href="{{ route('magazine') }}">{{ setting('journal_all', 'همه مقاله‌های مجله ←') }}</a></div>
</div></section>
