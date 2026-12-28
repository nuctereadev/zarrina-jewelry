(function () {
  'use strict';

  var cfg = window.ZARRINA || {};
  var urls = cfg.urls || {};
  var toast = document.getElementById('toast');
  var toastT;

  function fa(n) { return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; }); }
  function showToast(msg) {
    if (!toast) return;
    toast.textContent = msg;
    toast.classList.add('show');
    clearTimeout(toastT);
    toastT = setTimeout(function () { toast.classList.remove('show'); }, 2600);
  }
  function csrf() { var m = document.querySelector('meta[name="csrf-token"]'); return m ? m.content : ''; }

  /* ---------- cart ---------- */
  var cart = Number(cfg.cartCount || 0);
  function syncCart() {
    document.querySelectorAll('.cart-count').forEach(function (el) {
      el.textContent = fa(cart);
      el.hidden = cart === 0;
    });
  }

  /* ---------- favourites (localStorage) ---------- */
  var FAV_KEY = 'zarrina_favs';
  var favs = [];
  try {
    favs = JSON.parse(localStorage.getItem(FAV_KEY) || '[]').map(Number).filter(function (n) { return n > 0; });
  } catch (e) { favs = []; }
  function saveFavs() { try { localStorage.setItem(FAV_KEY, JSON.stringify(favs)); } catch (e) {} syncFavs(); }
  function syncFavs() {
    document.querySelectorAll('.heart').forEach(function (h) {
      var on = favs.indexOf(Number(h.dataset.id)) !== -1;
      h.classList.toggle('on', on);
      h.textContent = on ? '♥' : '♡';
    });
    var fc = document.getElementById('favCount');
    if (fc) { fc.textContent = fa(favs.length); fc.hidden = favs.length === 0; }
  }

  /* ---------- global click handling ---------- */
  document.addEventListener('click', function (e) {
    var add = e.target.closest('.add-to-cart');
    if (add) {
      e.preventDefault();
      if (add.disabled) return;
      var url = add.dataset.url;
      if (!url) return;
      add.disabled = true;
      fetch(url, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf(), 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify({ qty: 1 })
      })
        .then(function (r) { if (!r.ok) throw new Error('bad'); return r.json(); })
        .then(function (data) {
          cart = Number(data.count || cart + 1);
          syncCart();
          add.classList.add('added');
          setTimeout(function () { add.classList.remove('added'); add.disabled = false; }, 900);
          showToast('«' + (add.dataset.name || '') + '» به سبد خرید اضافه شد ✓');
        })
        .catch(function () {
          add.disabled = false;
          showToast('افزودن به سبد انجام نشد؛ دوباره امتحان کن');
        });
      return;
    }

    var heart = e.target.closest('.heart');
    if (heart) {
      e.preventDefault();
      var id = Number(heart.dataset.id);
      if (!id) return;
      var i = favs.indexOf(id);
      if (i === -1) { favs.push(id); showToast('به علاقه‌مندی‌ها اضافه شد ♥'); }
      else { favs.splice(i, 1); showToast('از علاقه‌مندی‌ها حذف شد'); }
      saveFavs();
      return;
    }

    var quick = e.target.closest('.quick');
    if (quick) {
      showToast('نمایش سریع «' + (quick.dataset.name || '') + '»؛ وزن و عیار روی کارت درج شده است');
      return;
    }

    var q = e.target.closest('.acc .q');
    if (q) {
      var acc = q.parentElement;
      var was = acc.classList.contains('open');
      document.querySelectorAll('.acc').forEach(function (a) { a.classList.remove('open'); });
      if (!was) acc.classList.add('open');
      return;
    }

    var img = e.target.closest('.pcard .ph img');
    if (img) {
      var card = img.closest('.pcard');
      if (card && card.dataset.href) window.location.href = card.dataset.href;
    }
  });

  /* ---------- header / menu / misc ---------- */
  var burger = document.getElementById('burger');
  var mnav = document.getElementById('mnav');
  if (burger && mnav) {
    burger.addEventListener('click', function () { mnav.classList.toggle('open'); });
    document.querySelectorAll('#mnav a').forEach(function (a) {
      a.addEventListener('click', function () { mnav.classList.remove('open'); });
    });
  }

  function favMsg() {
    showToast(favs.length ? ('شما ' + fa(favs.length) + ' قطعه در علاقه‌مندی‌ها دارید ♥') : 'هنوز قطعه‌ای به علاقه‌مندی‌ها اضافه نکرده‌ای');
  }
  ['favBtn', 'favBtnM'].forEach(function (id) {
    var el = document.getElementById(id);
    if (el) el.addEventListener('click', favMsg);
  });

  var chatBtn = document.getElementById('chatBtn');
  if (chatBtn) chatBtn.addEventListener('click', function () { showToast(cfg.chatOffline || 'گفت‌وگوی آنلاین به‌زودی وصل می‌شود'); });

  var toTop = document.getElementById('toTop');
  if (toTop) toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  var searchInput = document.getElementById('searchInput');
  if (searchInput) {
    searchInput.addEventListener('keydown', function (e) {
      if (e.key !== 'Enter') return;
      e.preventDefault();
      var v = e.target.value.trim();
      if (!v) { showToast('نام قطعه یا برند را بنویس'); return; }
      window.location.href = (urls.search || '/search') + '?q=' + encodeURIComponent(v);
    });
  }

  /* ---------- hero counter ---------- */
  var heroIdx = 0;
  var heroLabels = ['۰۱ / ۰۳', '۰۲ / ۰۳', '۰۳ / ۰۳'];
  function heroGo(d) {
    heroIdx = (heroIdx + d + 3) % 3;
    var cnt = document.getElementById('heroCnt');
    if (cnt) cnt.textContent = heroLabels[heroIdx];
    document.querySelectorAll('.hero-under .it').forEach(function (el, i) { el.classList.toggle('on', i === heroIdx); });
  }
  var heroNext = document.getElementById('heroNext');
  var heroPrev = document.getElementById('heroPrev');
  if (heroNext) heroNext.addEventListener('click', function () { heroGo(1); });
  if (heroPrev) heroPrev.addEventListener('click', function () { heroGo(-1); });

  /* ---------- rail navs: dots + counter + arrows ---------- */
  document.querySelectorAll('.rail-nav').forEach(function (nav) {
    var rail = nav.dataset.for ? document.getElementById(nav.dataset.for) : nav.previousElementSibling;
    if (!rail || rail.children.length === 0) { nav.style.display = 'none'; return; }
    var items = rail.children.length;
    nav.innerHTML = '<button class="rn-prev" aria-label="قبلی">→</button><div class="dots">' +
      Array.prototype.map.call(rail.children, function () { return '<i></i>'; }).join('') +
      '</div><span class="cnt"></span><button class="rn-next" aria-label="بعدی">←</button>';
    var dots = nav.querySelectorAll('.dots i');
    var cnt = nav.querySelector('.cnt');
    function update() {
      var gap = parseFloat(getComputedStyle(rail).columnGap) || 16;
      var w = rail.children[0] ? rail.children[0].offsetWidth + gap : 300;
      var idx = Math.min(items - 1, Math.max(0, Math.round(Math.abs(rail.scrollLeft) / w)));
      dots.forEach(function (d, i) { d.classList.toggle('on', i === idx); });
      cnt.textContent = fa(idx + 1) + ' از ' + fa(items);
    }
    rail.addEventListener('scroll', function () { requestAnimationFrame(update); }, { passive: true });
    function step(d) {
      var gap = parseFloat(getComputedStyle(rail).columnGap) || 16;
      var w = rail.children[0].offsetWidth + gap;
      rail.scrollBy({ left: -d * w, behavior: 'smooth' });
    }
    var next = nav.querySelector('.rn-next');
    var prev = nav.querySelector('.rn-prev');
    if (next) next.addEventListener('click', function () { step(1); });
    if (prev) prev.addEventListener('click', function () { step(-1); });
    update();
  });

  /* ---------- one-line section titles on mobile ---------- */
  function fitTitles() {
    document.querySelectorAll('.sec-head h2,.band-head h2,.commit h2').forEach(function (el) {
      el.style.fontSize = '';
      if (window.innerWidth > 1023) return;
      if (el.scrollWidth > el.clientWidth + 1) {
        var cs = parseFloat(getComputedStyle(el).fontSize);
        el.style.fontSize = (cs * el.clientWidth / el.scrollWidth * 0.99) + 'px';
      }
    });
  }
  fitTitles();
  window.addEventListener('load', fitTitles);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitTitles);
  var fitT;
  window.addEventListener('resize', function () { clearTimeout(fitT); fitT = setTimeout(fitTitles, 120); });

  syncCart();
  syncFavs();
})();
