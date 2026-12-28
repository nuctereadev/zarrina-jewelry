@php
  $lnk = fn ($l) => str_starts_with(trim((string) $l), '/#') ? '#'.substr(trim((string) $l), 2) : url(trim((string) $l) ?: '/');
  $phoneLink = preg_replace('/[^\d+]/', '', (string) setting('phone_link', '+982155501234'));
@endphp
<section id="faq"><div class="wrap">
<div class="sec-head"><div><span class="tag">{{ setting('faq_tag') }}</span><h2 style="margin-top:14px">{!! hl(setting('faq_title')) !!}</h2></div>
<div class="side"><p>{{ setting('faq_lead') }}</p></div></div>
<div class="faq-grid">
<div id="faqList">
@foreach ($faqs as $faq)
<div class="acc {{ $loop->first ? 'open' : '' }}"><button class="q" type="button"><span class="n">{{ fa_num(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)) }}</span><span class="qt">{{ $faq->question }}</span><span class="chev">⌄</span></button><div class="a"><p>{{ $faq->answer }}</p></div></div>
@endforeach
</div>
<div>
<div class="chat-card"><h3>{{ setting('chat_title') }}</h3><p>{{ setting('chat_text') }}</p>
<div class="bubble">{{ setting('chat_bubble1') }}</div>
<div class="bubble me">{{ setting('chat_bubble2') }}</div>
<button class="btn gold" id="chatBtn" type="button" style="width:100%;justify-content:center">{{ setting('chat_btn') }}</button>
<p style="margin:12px 0 0;text-align:center;text-align-last:center">{{ setting('chat_online') }}</p></div>
<div class="support-card"><h3>{{ setting('support_title') }}</h3><p>{{ setting('support_text') }}</p>
<div class="support-btns"><a class="dark" href="{{ $lnk(setting('support_chat_link', '/#faq')) }}">{{ setting('support_chat') }}</a><a href="tel:{{ $phoneLink }}" dir="ltr">{{ setting('support_phone') }}</a><a href="https://wa.me/{{ ltrim($phoneLink, '+') }}" target="_blank" rel="noopener">{{ setting('support_whatsapp') }}</a></div></div>
</div>
</div>
<div class="service-rows">
@foreach ($services as $service)
<a class="service-row" href="{{ $lnk($service->link ?: '/#faq') }}"><span class="ic">{{ $service->icon }}</span><div><b>{{ $service->title }}</b><span>{{ $service->subtitle }}</span></div><span class="go">←</span></a>
@endforeach
</div>
</div></section>
