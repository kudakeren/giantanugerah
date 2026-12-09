/* Giant Anugerah: progressive enhancement. No inline handlers, no innerHTML (CSP-safe, XSS-safe). */
(function () {
  'use strict';

  var doc = document, root = doc.documentElement;
  var $ = function (s, c) { return (c || doc).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };
  var T = {};
  try { T = JSON.parse(doc.body.getAttribute('data-t') || '{}'); } catch (e) { T = {}; }
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Theme ---------- */
  function syncThemeLabels() {
    var dark = root.classList.contains('dark');
    $$('[data-theme-toggle]').forEach(function (b) { b.setAttribute('aria-label', dark ? T.toLight : T.toDark); });
  }
  $$('[data-theme-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var dark = root.classList.toggle('dark');
      try { localStorage.setItem('ga-theme', dark ? 'dark' : 'light'); } catch (e) { /* ignore */ }
      syncThemeLabels();
    });
  });
  syncThemeLabels();

  /* ---------- Language preference (cookie, used for the root redirect) ---------- */
  $$('[data-lang-link]').forEach(function (a) {
    a.addEventListener('click', function () {
      var secure = location.protocol === 'https:' ? '; Secure' : '';
      doc.cookie = 'ga_lang=' + a.getAttribute('data-lang-link') + '; path=/; max-age=31536000; SameSite=Lax' + secure;
    });
  });

  /* ---------- Header: shrink on scroll ---------- */
  var ticking = false;
  function onScroll() {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(function () {
      root.classList.toggle('is-scrolled', (window.scrollY || root.scrollTop) > 40);
      ticking = false;
    });
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- Mobile menu ---------- */
  var menuBtn = $('[data-menu-toggle]'), panel = $('[data-menu-panel]');
  function setMenu(open) {
    if (!menuBtn || !panel) return;
    panel.hidden = !open;
    menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  if (menuBtn && panel) {
    menuBtn.addEventListener('click', function () { setMenu(panel.hidden); });
    panel.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
    doc.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) { setMenu(false); menuBtn.focus(); } });
    window.addEventListener('resize', function () { if (window.innerWidth > 1080) setMenu(false); });
  }

  /* ---------- Hero carousel ---------- */
  $$('[data-carousel]').forEach(function (box) {
    var slides = $$('.slide', box), dots = $$('[data-dot]', box), playBtn = $('[data-play]', box);
    if (slides.length < 2) return;
    var cur = 0, userPaused = reduce, hover = false, timer = null, DELAY = 7000;

    function show(n) {
      n = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) {
        var on = i === n;
        s.classList.toggle('is-active', on);
        if (on) s.removeAttribute('aria-hidden'); else s.setAttribute('aria-hidden', 'true');
        $$('a, button', s).forEach(function (el) { if (on) el.removeAttribute('tabindex'); else el.setAttribute('tabindex', '-1'); });
      });
      dots.forEach(function (d, i) { if (i === n) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current'); });
      cur = n;
    }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }
    function start() {
      stop();
      if (userPaused || hover || doc.hidden) return;
      timer = setInterval(function () { show(cur + 1); }, DELAY);
    }
    function setPlay() {
      if (!playBtn) return;
      playBtn.setAttribute('data-paused', userPaused ? 'true' : 'false');
      playBtn.setAttribute('aria-label', userPaused ? T.play : T.pause);
    }
    var prev = $('[data-prev]', box), next = $('[data-next]', box);
    if (prev) prev.addEventListener('click', function () { show(cur - 1); start(); });
    if (next) next.addEventListener('click', function () { show(cur + 1); start(); });
    dots.forEach(function (d, i) { d.addEventListener('click', function () { show(i); start(); }); });
    if (playBtn) playBtn.addEventListener('click', function () { userPaused = !userPaused; setPlay(); start(); });
    box.addEventListener('mouseenter', function () { hover = true; stop(); });
    box.addEventListener('mouseleave', function () { hover = false; start(); });
    box.addEventListener('focusin', function () { hover = true; stop(); });
    box.addEventListener('focusout', function () { hover = false; start(); });
    box.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') { show(cur - 1); start(); } else if (e.key === 'ArrowRight') { show(cur + 1); start(); }
    });
    var x0 = null;
    box.addEventListener('pointerdown', function (e) { if (e.pointerType === 'touch') x0 = e.clientX; });
    box.addEventListener('pointerup', function (e) {
      if (x0 === null) return;
      var dx = e.clientX - x0; x0 = null;
      if (Math.abs(dx) > 50) { show(cur + (dx < 0 ? 1 : -1)); start(); }
    });
    doc.addEventListener('visibilitychange', start);
    show(0); setPlay(); start();
  });

  /* ---------- Product tabs (home) ---------- */
  var tabsRoot = $('[data-tabs]');
  var tabs = tabsRoot ? $$('[role="tab"]', tabsRoot) : [];
  function activateTab(slug, focus) {
    var found = false;
    tabs.forEach(function (t) {
      var on = t.getAttribute('data-tab') === slug;
      found = found || on;
      t.setAttribute('aria-selected', on ? 'true' : 'false');
      t.setAttribute('tabindex', on ? '0' : '-1');
      var p = doc.getElementById(t.getAttribute('aria-controls'));
      if (p) p.hidden = !on;
      if (on && focus) t.focus();
    });
    return found;
  }
  tabs.forEach(function (t, i) {
    t.addEventListener('click', function () { activateTab(t.getAttribute('data-tab')); });
    t.addEventListener('keydown', function (e) {
      var j = null;
      if (e.key === 'ArrowRight') j = (i + 1) % tabs.length;
      else if (e.key === 'ArrowLeft') j = (i - 1 + tabs.length) % tabs.length;
      else if (e.key === 'Home') j = 0;
      else if (e.key === 'End') j = tabs.length - 1;
      if (j !== null) { e.preventDefault(); activateTab(tabs[j].getAttribute('data-tab'), true); }
    });
  });
  $$('[data-brand-tab]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      if (!tabsRoot) return;
      if (activateTab(a.getAttribute('data-brand-tab'))) {
        e.preventDefault();
        tabsRoot.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
      }
    });
  });

  /* ---------- RFQ list ---------- */
  var KEY = 'ga-rfq', MAX_ITEMS = 40;
  function load() {
    try {
      var raw = JSON.parse(localStorage.getItem(KEY) || '[]');
      if (!Array.isArray(raw)) return [];
      return raw.slice(0, MAX_ITEMS).filter(function (r) {
        return r && typeof r.name === 'string' && r.name && r.name.length <= 160 && typeof r.brand === 'string' && r.brand.length <= 60;
      }).map(function (r) {
        var q = parseInt(r.qty, 10);
        return { name: r.name, brand: r.brand, qty: q > 0 && q <= 9999 ? q : 1, unit: typeof r.unit === 'string' && r.unit.length <= 20 ? r.unit : 'unit' };
      });
    } catch (e) { return []; }
  }
  var items = load();
  function save() { try { localStorage.setItem(KEY, JSON.stringify(items)); } catch (e) { /* ignore */ } }
  function fmt(tpl, map) { return String(tpl || '').replace(/:(\w+)/g, function (m, k) { return map[k] !== undefined ? map[k] : m; }); }

  var rfq = $('[data-rfq]');
  var rowsBox = rfq && $('[data-rfq-rows]', rfq), emptyBox = rfq && $('[data-rfq-empty]', rfq);
  var summary = rfq && $('[data-rfq-summary]', rfq), hidden = rfq && $('[data-rfq-input]', rfq);
  var badges = $$('[data-rfq-count]');

  function svgX() {
    var ns = 'http://www.w3.org/2000/svg', s = doc.createElementNS(ns, 'svg'), p = doc.createElementNS(ns, 'path');
    s.setAttribute('viewBox', '0 0 24 24'); s.setAttribute('fill', 'none'); s.setAttribute('stroke', 'currentColor');
    s.setAttribute('stroke-width', '1.75'); s.setAttribute('aria-hidden', 'true');
    p.setAttribute('d', 'M6 6l12 12M18 6L6 18'); s.appendChild(p); return s;
  }
  function el(tag, cls, text) { var n = doc.createElement(tag); if (cls) n.className = cls; if (text !== undefined) n.textContent = text; return n; }

  function render() {
    var units = items.reduce(function (s, r) { return s + r.qty; }, 0);
    badges.forEach(function (b) { b.hidden = items.length === 0; b.textContent = String(items.length); });
    if (!rfq) return;
    if (hidden) hidden.value = items.length ? JSON.stringify(items) : '';
    if (summary) summary.textContent = items.length ? fmt(T.summary, { products: items.length, units: units }) : T.none;
    if (emptyBox) emptyBox.hidden = items.length > 0;
    if (!rowsBox) return;
    while (rowsBox.firstChild) rowsBox.removeChild(rowsBox.firstChild);
    items.forEach(function (r, i) {
      var row = el('div', 'rfq-row'), name = el('div', 'rfq-row__name');
      name.appendChild(el('b', '', r.name)); name.appendChild(el('span', '', r.brand));
      var st = el('div', 'stepper');
      var dec = el('button', '', '−'); dec.type = 'button'; dec.setAttribute('aria-label', T.dec);
      var inc = el('button', '', '+'); inc.type = 'button'; inc.setAttribute('aria-label', T.inc);
      var qty = el('input'); qty.type = 'number'; qty.min = '1'; qty.max = '9999'; qty.value = String(r.qty);
      qty.setAttribute('aria-label', fmt(T.qty, { name: r.name })); qty.inputMode = 'numeric';
      dec.addEventListener('click', function () { r.qty = Math.max(1, r.qty - 1); save(); render(); });
      inc.addEventListener('click', function () { r.qty = Math.min(9999, r.qty + 1); save(); render(); });
      qty.addEventListener('change', function () { var q = parseInt(qty.value, 10); r.qty = q > 0 && q <= 9999 ? q : 1; save(); render(); });
      st.appendChild(dec); st.appendChild(qty); st.appendChild(inc);
      var rm = el('button', 'ib'); rm.type = 'button'; rm.setAttribute('aria-label', T.remove); rm.appendChild(svgX());
      rm.addEventListener('click', function () { items.splice(i, 1); save(); render(); });
      row.appendChild(name); row.appendChild(st); row.appendChild(rm);
      rowsBox.appendChild(row);
    });
  }

  function addItem(name, brand) {
    var hit = items.filter(function (r) { return r.name === name && r.brand === brand; })[0];
    if (hit) hit.qty = Math.min(9999, hit.qty + 1);
    else if (items.length < MAX_ITEMS) items.push({ name: name, brand: brand, qty: 1, unit: T.unit || 'unit' });
    save(); render();
  }
  $$('[data-add]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var name = btn.getAttribute('data-name') || '', brand = btn.getAttribute('data-brand') || '';
      if (!name) return;
      addItem(name, brand);
      btn.classList.add('is-added');
      var scope = btn.closest('.stack, .stack-18'), note = (scope && $('[data-add-note]', scope)) || $('[data-add-note]');
      if (note) note.textContent = fmt(T.added, { name: name });
    });
  });

  var form = rfq && $('[data-rfq-form]', rfq);
  if (form) {
    form.addEventListener('submit', function () {
      if (hidden) hidden.value = items.length ? JSON.stringify(items) : '';
      var b = $('[data-rfq-submit]', form);
      if (b) { b.disabled = true; b.textContent = T.sending; }
    });
  }
  if (rfq && rfq.getAttribute('data-clear') === '1') { items = []; save(); }
  window.addEventListener('storage', function (e) { if (e.key === KEY) { items = load(); render(); } });
  window.addEventListener('pageshow', function (e) {
    if (e.persisted) { items = load(); render(); var b = form && $('[data-rfq-submit]', form); if (b) b.disabled = false; }
  });
  render();

  /* ---------- Focus success message ---------- */
  var ok = $('[data-focus]');
  if (ok) { try { ok.focus({ preventScroll: false }); } catch (e) { /* ignore */ } }
})();
