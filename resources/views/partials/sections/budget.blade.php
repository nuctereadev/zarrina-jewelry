@php($lnk = fn ($l) => str_starts_with(trim((string) $l), '/#') ? '#'.substr(trim((string) $l), 2) : url(trim((string) $l) ?: '/'))
<section id="budget"><div class="wrap">
<div class="sec-head"><div><span class="tag">{{ setting('budget_tag') }}</span><h2 class="fit" style="margin-top:14px;--fit:14.9">{!! hl(setting('budget_title')) !!}</h2></div>
<div class="side"><p>{{ setting('budget_lead') }}</p></div></div>
<div class="budget-grid" id="budgetGrid">
@foreach ($budgets as $b)
@php($qs = http_build_query(array_filter(['min' => $b['min'], 'max' => $b['max']], fn ($v) => $v !== null)))
<article class="budget {{ $b['hot'] ? 'hot' : '' }}">
@if ($b['hot'])<span class="rec">پیشنهاد ما</span>@endif
<small>{{ $b['label'] }}</small>
<div class="amt">{{ $b['amount'] }} <span>میلیون تومان</span></div>
<img src="{{ asset('images/'.$b['image'].'.jpg') }}" alt="جواهرات با بودجه {{ $b['amount'] }} میلیون" loading="lazy">
<div style="display:flex;justify-content:space-between;align-items:center"><b>مشاهده قطعه‌ها</b><a class="go" href="{{ route('search') }}{{ $qs !== '' ? '?'.$qs : '' }}" aria-label="مشاهده قطعه‌ها">←</a></div>
</article>
@endforeach
</div>
<div class="rail-nav" data-auto="1"></div>
</div></section>
