/* BNI pages — shared behaviour. Content lives in bni-content.js. */
(function () {
  'use strict';
  var C = window.BNI || {};
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* ── Facts, pricing and contact links from bni-content.js ── */
  var facts = C.facts || {};
  $$('[data-fact]').forEach(function (el) {
    var v = facts[el.getAttribute('data-fact')];
    if (v) el.textContent = v;
  });

  var contact = C.contact || {};
  $$('[data-contact]').forEach(function (el) {
    var v = contact[el.getAttribute('data-contact')];
    var host = el.closest('[data-contact-item]') || el;
    if (v) { el.href = v; host.hidden = false; }
    else host.hidden = true;
  });

  /* WhatsApp links: prefill a message saying which page and button it came from.
     data-wa = where on the page, data-wa-ask = optional request appended after it. */
  var page = document.body.getAttribute('data-page') || document.title;
  $$('[data-wa]').forEach(function (el) {
    if (!contact.whatsapp) return;
    var msg = "Hi Julian, I'm messaging from your " + page + ' (' + el.getAttribute('data-wa') + ').';
    var ask = el.getAttribute('data-wa-ask');
    if (ask) msg += ' ' + ask;
    el.href = contact.whatsapp + '?text=' + encodeURIComponent(msg);
  });

  var pricing = C.pricing;
  $$('[data-pricing]').forEach(function (el) {
    if (!pricing || !pricing.publish) { el.hidden = true; return; }
    var f = $('[data-pricing-from]', el), u = $('[data-pricing-unit]', el), n = $('[data-pricing-note]', el);
    if (f) f.textContent = pricing.from;
    if (u) u.textContent = pricing.unit;
    if (n) n.textContent = pricing.note;
  });

  /* ── Last 10 customers worksheet ── */
  var body = $('#customers-body');
  if (body) {
    var rows = (C.customers || []).slice(0, 10);
    var status = $('#customers-status');
    if (rows.length && status) status.hidden = true;
    body.innerHTML = '';
    for (var i = 0; i < 10; i++) {
      var r = rows[i], tr = document.createElement('tr');
      if (!r) tr.className = 'blank';
      [String(i + 1), r && r.industry, r && r.work, r && r.role].forEach(function (val, idx) {
        var td = document.createElement(idx === 0 ? 'th' : 'td');
        if (idx === 0) td.scope = 'row';
        else td.setAttribute('data-label', ['', 'Customer / industry', 'Type of work', 'Customer type / role'][idx]);
        td.textContent = val || (idx === 0 ? '' : ' ');
        tr.appendChild(td);
      });
      body.appendChild(tr);
    }
  }

  /* ── Section indicator: highlight the nav chip for the section in view ── */
  var links = $$('.secnav a[href^="#"]');
  var strip = $('.secnav');
  if (links.length && 'IntersectionObserver' in window) {
    var byId = {};
    links.forEach(function (a) { byId[a.getAttribute('href').slice(1)] = a; });
    var current = null;
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        var a = byId[e.target.id];
        if (!a || a === current) return;
        if (current) current.removeAttribute('aria-current');
        a.setAttribute('aria-current', 'true');
        current = a;
        if (strip) strip.scrollTo({ left: a.offsetLeft - strip.clientWidth / 2 + a.clientWidth / 2, behavior: 'smooth' });
      });
    }, { rootMargin: '-35% 0px -60% 0px' });
    Object.keys(byId).forEach(function (id) { var s = document.getElementById(id); if (s) io.observe(s); });
  }

  /* ── Back to top ── */
  var top = $('.to-top');
  if (top) {
    var onScroll = function () { top.classList.toggle('show', window.scrollY > 700); };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
  }

  /* ── Copy buttons (introduction scripts) ── */
  function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(text);
    return new Promise(function (ok, fail) {
      var t = document.createElement('textarea');
      t.value = text; t.setAttribute('readonly', ''); t.style.position = 'fixed'; t.style.opacity = '0';
      document.body.appendChild(t); t.select();
      try { document.execCommand('copy') ? ok() : fail(); } catch (e) { fail(e); }
      document.body.removeChild(t);
    });
  }
  $$('[data-copy]').forEach(function (btn) {
    var label = btn.textContent;
    btn.addEventListener('click', function () {
      var src = document.getElementById(btn.getAttribute('data-copy'));
      if (!src) return;
      copyText(src.textContent.replace(/\s+/g, ' ').trim()).then(function () {
        btn.textContent = 'Copied'; btn.classList.add('done');
      }, function () {
        btn.textContent = 'Select and copy';
      }).then(function () {
        setTimeout(function () { btn.textContent = label; btn.classList.remove('done'); }, 1800);
      });
    });
  });

  /* ── Timeline expand / collapse all ── */
  $$('[data-tl]').forEach(function (b) {
    b.addEventListener('click', function () {
      var open = b.getAttribute('data-tl') === 'open';
      $$('.tl details').forEach(function (d) { d.open = open; });
    });
  });

  /* ── Print: open every collapsible so nothing is left out ── */
  var opened = [];
  window.addEventListener('beforeprint', function () {
    opened = $$('details:not([open])');
    opened.forEach(function (d) { d.open = true; });
  });
  window.addEventListener('afterprint', function () {
    opened.forEach(function (d) { d.open = false; });
  });
})();
