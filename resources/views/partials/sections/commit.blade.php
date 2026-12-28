<section style="padding-top:10px"><div class="wrap"><div class="commit">
<span class="tag" style="background:rgba(255,255,255,.1);color:var(--gold2);border-color:rgba(255,255,255,.25)">{{ setting('commit_tag') }}</span>
<h2 style="margin-top:16px">{!! hl(setting('commit_title')) !!}</h2>
<div class="commit-grid">
@foreach ($commitments as $item)
<div class="commit-item"><div class="ic">{{ $item->icon }}</div><h3>{{ $item->title }}</h3><p>{{ $item->text }}</p></div>
@endforeach
</div>
</div></div></section>
