/*
 * app.js: perilaku interaktif template. Memakai event delegation dan atribut data-*,
 * jadi satu file ini menangani semua halaman.
 *
 * Peta ke React:
 *   data-dropdown / data-tabs / data-collapse  -> state useState di komponen masing-masing
 *   dialog + data-modal-open                   -> <Dialog> (shadcn/ui, Radix)
 *   data-table                                 -> TanStack Table
 *   App.toast()                                -> sonner / react-hot-toast
 *   preferensi (tema, aksen, radius, sidebar)  -> Context + localStorage
 */
(function () {
  'use strict';

  function getRoot() { return document.documentElement; }
  function getBody() { return document.body; }
  function $(s, r) { return (r || document).querySelector(s); }
  function $$(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }
  function iconHref(name) {
    var use = document.querySelector('use[href*="icons.svg"]');
    var base = use ? use.getAttribute('href').split('#')[0] : '/icons.svg';
    return base + '#i-' + name;
  }
  var store = {
    get: function (k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set: function (k, v) { try { localStorage.setItem(k, v); } catch (e) {} },
    del: function (k) { try { localStorage.removeItem(k); } catch (e) {} }
  };

  /* =====================================================
     PREFERENSI: tema, aksen (preset & kustom), radius, mode sidebar
     ===================================================== */
  var DEFAULTS = { theme: 'system', accent: 'indigo', radius: '0.5', sbmode: 'full' };
  var CUSTOM_DEFAULT_HEX = '#4f46e5';
  var CUSTOM_VARS = ['--p-light', '--pf-light', '--p-dark', '--pf-dark', '--soft-light', '--soft-dark', '--sf-light', '--sf-dark'];

  function normHex(v) {
    if (window.__kenangaPrefs && window.__kenangaPrefs.normHex) return window.__kenangaPrefs.normHex(v);
    if (!v) return null;
    var s = String(v).trim().replace(/^#/, '');
    if (/^[0-9a-fA-F]{3}$/.test(s)) s = s[0] + s[0] + s[1] + s[1] + s[2] + s[2];
    return /^[0-9a-fA-F]{6}$/.test(s) ? '#' + s.toLowerCase() : null;
  }
  function rgbLum(r, g, b) {
    var lin = function (c) { return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4); };
    return 0.2126 * lin(r) + 0.7152 * lin(g) + 0.0722 * lin(b);
  }
  function hslToLum(h, s, l) {
    h = (((h % 360) + 360) % 360) / 360;
    s /= 100;
    l /= 100;
    var r, g, b;
    if (s === 0) {
      r = g = b = l;
    } else {
      var hue2rgb = function (p, q, t) {
        if (t < 0) t += 1;
        if (t > 1) t -= 1;
        if (t < 1 / 6) return p + (q - p) * 6 * t;
        if (t < 1 / 2) return q;
        if (t < 2 / 3) return p + (q - p) * (2 / 3 - t) * 6;
        return p;
      };
      var q = l < 0.5 ? l * (1 + s) : l + s - l * s;
      var p = 2 * l - q;
      r = hue2rgb(p, q, h + 1 / 3);
      g = hue2rgb(p, q, h);
      b = hue2rgb(p, q, h - 1 / 3);
    }
    return rgbLum(r, g, b);
  }
  function hexToHsl(hex) {
    var n = parseInt(hex.slice(1), 16);
    var rn = ((n >> 16) & 255) / 255, gn = ((n >> 8) & 255) / 255, bn = (n & 255) / 255;
    var max = Math.max(rn, gn, bn), min = Math.min(rn, gn, bn), h = 0, s = 0, l = (max + min) / 2;
    if (max !== min) {
      var d = max - min;
      s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
      if (max === rn) h = (gn - bn) / d + (gn < bn ? 6 : 0);
      else if (max === gn) h = (bn - rn) / d + 2;
      else h = (rn - gn) / d + 4;
      h /= 6;
    }
    return { h: +(h * 360).toFixed(2), s: +(s * 100).toFixed(2), l: +(l * 100).toFixed(2), lum: rgbLum(rn, gn, bn) };
  }
  function applyCustomVars(r, hex) {
    if (window.__kenangaPrefs && window.__kenangaPrefs.applyCustomVars) {
      window.__kenangaPrefs.applyCustomVars(r, hex);
      return;
    }
    var norm = normHex(hex);
    if (!norm) return;
    var c = hexToHsl(norm);
    var pfLight = c.lum > 0.34 ? '224 30% 10%' : '0 0% 100%';
    var darkL = c.lum < 0.06 ? Math.max(c.l, 52) : c.l;
    var darkLum = darkL === c.l ? c.lum : hslToLum(c.h, c.s, darkL);
    var pfDark = darkLum > 0.34 ? '224 30% 10%' : '0 0% 100%';
    r.style.setProperty('--p-light', c.h + ' ' + c.s + '% ' + c.l + '%');
    r.style.setProperty('--pf-light', pfLight);
    r.style.setProperty('--p-dark', c.h + ' ' + c.s + '% ' + darkL + '%');
    r.style.setProperty('--pf-dark', pfDark);
    r.style.setProperty('--soft-light', c.h + ' ' + Math.min(c.s, 95).toFixed(1) + '% 96%');
    r.style.setProperty('--soft-dark', c.h + ' ' + Math.min(c.s, 45).toFixed(1) + '% 17%');
    r.style.setProperty('--sf-light', c.h + ' ' + Math.min(c.s, 90).toFixed(1) + '% ' + Math.max(22, Math.min(c.l, 38)).toFixed(1) + '%');
    r.style.setProperty('--sf-dark', c.h + ' ' + Math.min(c.s, 92).toFixed(1) + '% 80%');
  }
  function clearCustomVars(r) {
    if (window.__kenangaPrefs && window.__kenangaPrefs.clearCustomVars) {
      window.__kenangaPrefs.clearCustomVars(r);
      return;
    }
    CUSTOM_VARS.forEach(function (v) { r.style.removeProperty(v); });
  }

  function pref(k) { return store.get(k) || DEFAULTS[k]; }
  function effTheme() {
    var r = getRoot();
    return (r && r.dataset.theme) || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
  }
  function customHexValue() {
    return normHex(store.get('accent_custom')) || CUSTOM_DEFAULT_HEX;
  }
  function apply(k, v) {
    var r = getRoot();
    if (!r) return;
    if (k === 'theme') {
      if (v === 'light' || v === 'dark') r.dataset.theme = v;
      else delete r.dataset.theme;
    }
    if (k === 'accent') {
      if (v === 'custom') {
        var hex = customHexValue();
        store.set('accent_custom', hex);
        r.dataset.accent = 'custom';
        applyCustomVars(r, hex);
      } else {
        clearCustomVars(r);
        if (!v || v === 'indigo') delete r.dataset.accent;
        else r.dataset.accent = v;
      }
    }
    if (k === 'radius') {
      r.style.setProperty('--radius', (v || DEFAULTS.radius) + 'rem');
    }
    if (k === 'sbmode') {
      if (v === 'mini') r.dataset.sbmode = 'mini';
      else delete r.dataset.sbmode;
    }
  }
  function applyAllPrefs() {
    apply('theme', pref('theme'));
    apply('accent', pref('accent'));
    apply('radius', pref('radius'));
    apply('sbmode', pref('sbmode'));
  }
  function prefsOutOfSync() {
    var r = getRoot();
    if (!r) return false;
    var t = store.get('theme');
    var expTheme = (t === 'light' || t === 'dark') ? t : null;
    if ((r.getAttribute('data-theme') || null) !== expTheme) return true;

    var a = pref('accent');
    if (a === 'custom') {
      if (r.getAttribute('data-accent') !== 'custom') return true;
      if (!r.style.getPropertyValue('--p-light')) return true;
    } else {
      var expAccent = (a && a !== 'indigo') ? a : null;
      if ((r.getAttribute('data-accent') || null) !== expAccent) return true;
      if (r.style.getPropertyValue('--p-light')) return true;
    }

    var expRad = pref('radius') + 'rem';
    if (r.style.getPropertyValue('--radius').trim() !== expRad) return true;

    var expSb = store.get('sbmode') === 'mini' ? 'mini' : null;
    if ((r.getAttribute('data-sbmode') || null) !== expSb) return true;

    return false;
  }
  function syncPrefs() {
    var activeAccent = pref('accent');
    $$('[data-pref]').forEach(function (b) {
      b.setAttribute('aria-pressed', String(pref(b.dataset.pref) === b.dataset.value));
    });
    var hex = customHexValue();
    var swatch = $('[data-custom-accent-swatch]');
    var picker = $('[data-custom-accent-picker]');
    var hexInput = $('[data-custom-accent-hex]');
    if (swatch) {
      swatch.setAttribute('aria-pressed', String(activeAccent === 'custom'));
      swatch.style.background = hex;
    }
    if (picker && picker.value.toLowerCase() !== hex) picker.value = hex;
    if (hexInput && document.activeElement !== hexInput) hexInput.value = hex.toUpperCase();
    var icon = iconHref(effTheme() === 'dark' ? 'sun' : 'moon');
    $$('.js-theme-icon').forEach(function (u) { u.setAttribute('href', icon); });
  }
  function setPref(k, v) { store.set(k, v); apply(k, v); syncPrefs(); }
  function setCustomAccent(hex) {
    var norm = normHex(hex);
    if (!norm) return false;
    store.set('accent_custom', norm);
    store.set('accent', 'custom');
    apply('accent', 'custom');
    syncPrefs();
    return true;
  }
  window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', syncPrefs);

  /* =====================================================
     SIDEBAR
     ===================================================== */
  function setSidebar(open) {
    var b = getBody();
    if (b) b.dataset.sidebar = open ? 'open' : 'closed';
  }

  function normPath(url) {
    try {
      return new URL(url, window.location.origin).pathname.replace(/\/+$/, '') || '/';
    } catch (e) {
      return '';
    }
  }
  function markActive() {
    var cur = normPath(window.location.href);
    $$('#sidebar a.nav-link[href]').forEach(function (a) {
      var target = normPath(a.getAttribute('href') || '');
      var on = target !== '' && target === cur;
      if (on) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
      if (on) {
        var sub = a.closest('.nav-sub');
        if (sub) {
          sub.hidden = false;
          var t = $('[data-collapse="#' + sub.id + '"]');
          if (t) t.setAttribute('aria-expanded', 'true');
        }
      }
    });
  }

  /* =====================================================
     TOAST
     ===================================================== */
  var TONES = {
    success: ['check-circle', 'text-success'], danger: ['alert-circle', 'text-danger'],
    warning: ['alert-triangle', 'text-warning'], info: ['info', 'text-info'], neutral: ['bell', 'text-muted-foreground']
  };
  function motionTime(el) {
    var style = window.getComputedStyle(el);
    function ms(value) { return value.endsWith('ms') ? parseFloat(value) : parseFloat(value) * 1000; }
    var durations = style.animationDuration.split(',').map(function (v) { return ms(v.trim()) || 0; });
    var delays = style.animationDelay.split(',').map(function (v) { return ms(v.trim()) || 0; });
    return Math.max.apply(null, durations.map(function (duration, i) { return duration + (delays[i] || 0); }));
  }
  function afterMotion(el, callback) {
    var duration = motionTime(el);
    if (duration <= 0) { callback(); return function () {}; }
    var done = false, timer;
    function cleanup() { clearTimeout(timer); el.removeEventListener('animationend', onEnd); }
    function finish() { if (done) return; done = true; cleanup(); callback(); }
    function onEnd(event) { if (event.target === el && !event.pseudoElement) finish(); }
    el.addEventListener('animationend', onEnd);
    timer = setTimeout(finish, duration + 60);
    return function () { if (done) return; done = true; cleanup(); };
  }
  function toast(o) {
    var c = $('#toasts'); if (!c) return;
    var t = TONES[o.tone] || TONES.neutral;
    var el = document.createElement('div');
    el.className = 'toast-notice pointer-events-auto flex items-start gap-3 rounded-lg border bg-card p-4 text-sm shadow-lg';
    el.innerHTML =
      '<svg class="mt-0.5 h-4 w-4 shrink-0 ' + t[1] + '" aria-hidden="true"><use href="' + iconHref(t[0]) + '"/></svg>' +
      '<div class="min-w-0 flex-1"><p class="font-medium">' + (o.title || '') + '</p>' +
      (o.description ? '<p class="mt-0.5 text-muted-foreground">' + o.description + '</p>' : '') + '</div>' +
      '<button type="button" class="-m-1 rounded p-1 text-muted-foreground hover:text-foreground" aria-label="Tutup"><svg class="h-4 w-4"><use href="' + iconHref('x') + '"/></svg></button>';
    var timer;
    var close = function () {
      if (el.dataset.closing) return;
      clearTimeout(timer);
      el.dataset.closing = 'true';
      afterMotion(el, function () { el.remove(); });
    };
    el.querySelector('button').addEventListener('click', close);
    c.appendChild(el);
    timer = setTimeout(close, o.duration || 4500);
  }

  /* =====================================================
     DROPDOWN (menu diposisikan fixed agar tidak terpotong tabel/overflow)
     ===================================================== */
  function closeMenus(except) {
    $$('[data-dropdown] .menu').forEach(function (m) {
      if (m === except || m.hidden || m.classList.contains('hidden') || m.dataset.closing) return;
      m.dataset.closing = 'true';
      m.__cancelClose = afterMotion(m, function () {
        m.hidden = true;
        delete m.dataset.closing;
        m.__cancelClose = null;
      });
    });
    $$('[data-dropdown-toggle]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
  }
  function openMenu(tg) {
    var w = tg.closest('[data-dropdown]'), m = $('.menu', w);
    closeMenus(m);
    if (m.__cancelClose) m.__cancelClose();
    m.__cancelClose = null;
    delete m.dataset.closing;
    m.classList.remove('hidden');
    m.hidden = false;
    var r = tg.getBoundingClientRect(), mw = m.offsetWidth, mh = m.offsetHeight;
    var left = m.classList.contains('menu-right') ? r.right - mw : r.left;
    left = Math.max(8, Math.min(left, window.innerWidth - mw - 8));
    var topPos = r.bottom + 4;
    if (topPos + mh > window.innerHeight - 8 && r.top - 4 - mh > 8) topPos = r.top - 4 - mh;
    m.style.left = left + 'px'; m.style.top = topPos + 'px';
    tg.setAttribute('aria-expanded', 'true');
  }

  function openDialog(dialog) {
    if (dialog.__cancelClose) dialog.__cancelClose();
    dialog.__cancelClose = null;
    delete dialog.dataset.closing;
    if (!dialog.open) dialog.showModal();
  }
  function closeDialog(dialog, onClosed) {
    if (!dialog || !dialog.open) { if (onClosed) onClosed(); return; }
    if (dialog.dataset.closing) return;
    dialog.dataset.closing = 'true';
    dialog.__cancelClose = afterMotion(dialog, function () {
      dialog.close();
      delete dialog.dataset.closing;
      dialog.__cancelClose = null;
      if (onClosed) onClosed();
    });
  }
  document.addEventListener('cancel', function (event) {
    if (!event.target.matches('dialog.modal, dialog.drawer')) return;
    event.preventDefault();
    closeDialog(event.target);
  }, true);

  /* =====================================================
     EVENT DELEGATION
     ===================================================== */
  document.addEventListener('click', function (e) {
    var t = e.target;
    var el;

    if ((el = t.closest('#sidebarToggle'))) { setSidebar(!getBody() || getBody().dataset.sidebar !== 'open'); return; }
    if (t.id === 'overlay') { setSidebar(false); return; }
    if (t.closest('#sidebar a.nav-link[href]') && window.innerWidth < 1024) setSidebar(false);

    if ((el = t.closest('[data-theme-toggle]'))) { setPref('theme', effTheme() === 'dark' ? 'light' : 'dark'); return; }
    if ((el = t.closest('[data-pref]'))) { setPref(el.dataset.pref, el.dataset.value); return; }
    if (t.matches('[data-custom-accent-picker]')) { setCustomAccent(t.value || customHexValue()); return; }
    if (t.closest('[data-pref-reset]')) {
      store.del('accent_custom');
      clearCustomVars(getRoot());
      Object.keys(DEFAULTS).forEach(function (k) { store.del(k); apply(k, DEFAULTS[k]); });
      syncPrefs(); return;
    }

    if ((el = t.closest('[data-collapse]'))) {
      var target = $(el.dataset.collapse);
      if (target) { target.hidden = !target.hidden; el.setAttribute('aria-expanded', String(!target.hidden)); }
      return;
    }

    if ((el = t.closest('[data-dropdown-toggle]'))) {
      var menu = $('.menu', el.closest('[data-dropdown]'));
      if (menu.hidden || menu.classList.contains('hidden') || menu.dataset.closing) openMenu(el); else closeMenus();
      return;
    }
    if (t.closest('.menu-item') && !t.closest('[data-keep-open]')) closeMenus();
    else if (!t.closest('.menu')) closeMenus();

    if ((el = t.closest('[role="tab"]'))) { selectTab(el); return; }

    if ((el = t.closest('[data-modal-open]'))) {
      var d = $(el.dataset.modalOpen);
      if (d && d.showModal) openDialog(d);
      return;
    }
    if ((el = t.closest('[data-modal-close]'))) {
      var dd = el.closest('dialog');
      closeDialog(dd, el.hasAttribute('data-toast') ? function () {
        toast({ title: el.dataset.toastTitle, description: el.dataset.toastDesc, tone: el.dataset.toast });
      } : null);
      return;
    }
    if (t.tagName === 'DIALOG') { closeDialog(t); return; }

    if ((el = t.closest('[data-toast]'))) {
      toast({ title: el.dataset.toastTitle, description: el.dataset.toastDesc, tone: el.dataset.toast });
      return;
    }
    if ((el = t.closest('[data-dismiss]'))) {
      var box = el.closest('[data-dismissible]');
      if (box && !box.dataset.closing) {
        box.dataset.closing = 'true';
        afterMotion(box, function () { box.remove(); });
      }
      return;
    }
    if ((el = t.closest('[data-copy]'))) {
      try { navigator.clipboard.writeText(el.dataset.copy); } catch (er) {}
      toast({ title: 'Disalin ke papan klip', tone: 'success' });
      return;
    }
    if ((el = t.closest('[data-load]'))) {
      var label = el.innerHTML;
      el.disabled = true;
      el.innerHTML = '<span class="spinner"></span>Memproses';
      setTimeout(function () { el.disabled = false; el.innerHTML = label; }, 1600);
    }
  });

  document.addEventListener('input', function (e) {
    var t = e.target;
    if (!t || !t.matches) return;
    if (t.matches('[data-custom-accent-picker]')) { setCustomAccent(t.value); return; }
    if (t.matches('[data-custom-accent-hex]')) {
      var hex = normHex(t.value);
      if (hex) setCustomAccent(hex);
    }
  });

  document.addEventListener('focusout', function (e) {
    var t = e.target;
    if (!t || !t.matches || !t.matches('[data-custom-accent-hex]')) return;
    var hex = normHex(t.value);
    if (hex) setCustomAccent(hex);
    t.value = customHexValue().toUpperCase();
  });

  document.addEventListener('keydown', function (e) {
    if (e.target && e.target.matches && e.target.matches('[data-custom-accent-hex]') && e.key === 'Enter') {
      e.preventDefault();
      var hex = normHex(e.target.value);
      if (hex) setCustomAccent(hex);
      e.target.value = customHexValue().toUpperCase();
      e.target.blur();
      return;
    }
    if (e.key === 'Escape') { closeMenus(); if (window.innerWidth < 1024 && !$('dialog[open]')) setSidebar(false); }
    var tab = e.target.closest && e.target.closest('[role="tab"]');
    if (tab && (e.key === 'ArrowRight' || e.key === 'ArrowLeft')) {
      var tabs = $$('[role="tab"]', tab.closest('[role="tablist"]'));
      var next = tabs[(tabs.indexOf(tab) + (e.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length];
      next.focus(); selectTab(next);
    }
  });
  window.addEventListener('scroll', closeMenus, true);
  window.addEventListener('resize', closeMenus);

  function selectTab(tab) {
    var list = tab.closest('[role="tablist"]');
    $$('[role="tab"]', list).forEach(function (x) {
      var on = x === tab;
      x.setAttribute('aria-selected', String(on));
      x.tabIndex = on ? 0 : -1;
      var p = x.getAttribute('aria-controls') && document.getElementById(x.getAttribute('aria-controls'));
      if (p) p.hidden = !on;
    });
    if (window.Charts) Charts.init(document);
  }

  /* Pilih semua / baris pada tabel */
  document.addEventListener('change', function (e) {
    var t = e.target;
    if (t && t.matches) {
      if (t.matches('[data-custom-accent-picker]')) { setCustomAccent(t.value); return; }
      if (t.matches('[data-custom-accent-hex]')) {
        var hex = normHex(t.value);
        if (hex) setCustomAccent(hex); else syncPrefs();
        return;
      }
    }
    var tbl = t.closest && t.closest('[data-table]');
    if (!tbl) return;
    if (t.matches('[data-check-all]')) {
      $$('tbody tr', tbl).forEach(function (r) {
        var c = $('[data-check-row]', r);
        if (c && !r.hidden) c.checked = t.checked;
      });
    }
    updateBulk(tbl);
  });
  function updateBulk(tbl) {
    var n = $$('[data-check-row]:checked', tbl).length;
    var bar = $('[data-bulk]', tbl), cnt = $('[data-bulk-count]', tbl);
    if (bar) bar.hidden = n === 0;
    if (cnt) cnt.textContent = n;
  }

  /* =====================================================
     DATA TABLE: cari, filter, urut, paginasi (client-side)
     ===================================================== */
  function initTable(t) {
    if (t.__init) return; t.__init = true;
    var tbody = $('tbody', t), rows = $$('tr', tbody);
    var st = { q: '', f: '', col: -1, dir: 1, page: 1, size: +t.dataset.pageSize || 8 };
    var qi = $('[data-table-search]', t), fi = $('[data-table-filter]', t);
    var pager = $('[data-table-pager]', t), info = $('[data-table-info]', t), empty = $('[data-table-empty]', t);
    var ths = $$('th[data-sort]', t);
    rows.forEach(function (r) {
      r.__txt = $$('td', r).slice(0, -1).map(function (c) { return c.textContent.trim().toLowerCase(); }).join(' ');
    });
    function cell(r, i) { var c = r.cells[i]; return c ? (c.dataset.value != null ? c.dataset.value : c.textContent.trim()) : ''; }

    function drawPager(pages) {
      pager.innerHTML = '';
      function btn(label, p, o) {
        var b = document.createElement('button');
        b.type = 'button'; b.className = 'page-btn'; b.innerHTML = label;
        if (o && o.aria) b.setAttribute('aria-label', o.aria);
        if (o && o.disabled) b.disabled = true;
        if (o && o.current) b.setAttribute('aria-current', 'page');
        b.addEventListener('click', function () { st.page = p; draw(); });
        pager.appendChild(b);
      }
      btn('‹', st.page - 1, { disabled: st.page <= 1, aria: 'Sebelumnya' });
      var list = [];
      for (var p = 1; p <= pages; p++) {
        if (p === 1 || p === pages || Math.abs(p - st.page) <= 1) list.push(p);
        else if (list[list.length - 1] !== '…') list.push('…');
      }
      list.forEach(function (p) {
        if (p === '…') { var s = document.createElement('span'); s.className = 'px-1 text-muted-foreground'; s.textContent = '…'; pager.appendChild(s); }
        else btn(String(p), p, { current: p === st.page });
      });
      btn('›', st.page + 1, { disabled: st.page >= pages, aria: 'Berikutnya' });
    }

    function draw() {
      var list = rows.filter(function (r) {
        if (st.f && r.dataset.status !== st.f) return false;
        return !st.q || r.__txt.indexOf(st.q) > -1;
      });
      if (st.col > -1) {
        var th = ths.filter(function (h) { return h.cellIndex === st.col; })[0];
        var num = th && th.dataset.sort === 'num';
        list.sort(function (a, b) {
          var x = cell(a, st.col), y = cell(b, st.col);
          return (num ? parseFloat(x) - parseFloat(y) : x.localeCompare(y, 'id')) * st.dir;
        });
      }
      var pages = Math.max(1, Math.ceil(list.length / st.size));
      st.page = Math.min(st.page, pages);
      var s = (st.page - 1) * st.size, e = s + st.size;
      rows.forEach(function (r) { r.hidden = true; });
      list.forEach(function (r, i) { r.hidden = !(i >= s && i < e); tbody.appendChild(r); });
      if (empty) empty.hidden = list.length > 0;
      if (info) info.textContent = list.length ? 'Menampilkan ' + (s + 1) + '–' + Math.min(e, list.length) + ' dari ' + list.length + ' data' : 'Tidak ada data';
      if (pager) drawPager(pages);
      ths.forEach(function (h) { h.setAttribute('aria-sort', h.cellIndex === st.col ? (st.dir > 0 ? 'ascending' : 'descending') : 'none'); });
      var ca = $('[data-check-all]', t); if (ca) ca.checked = false;
      $$('[data-check-row]', t).forEach(function (c) { c.checked = false; });
      updateBulk(t);
    }

    if (qi) qi.addEventListener('input', function () { st.q = qi.value.trim().toLowerCase(); st.page = 1; draw(); });
    if (fi) fi.addEventListener('change', function () { st.f = fi.value; st.page = 1; draw(); });
    var reset = $('[data-demo-reset-table]', t);
    if (reset) reset.addEventListener('click', function () {
      if (qi) qi.value = '';
      if (fi) fi.value = '';
      st.q = ''; st.f = ''; st.page = 1; draw();
      if (qi) qi.focus();
    });
    ths.forEach(function (h) {
      h.tabIndex = 0;
      var go = function () {
        if (st.col === h.cellIndex) st.dir *= -1; else { st.col = h.cellIndex; st.dir = 1; }
        st.page = 1; draw();
      };
      h.addEventListener('click', go);
      h.addEventListener('keydown', function (e) { if (e.key === 'Enter') go(); });
    });
    draw();
  }

  /* =====================================================
     NEWS TICKER / ANNOUNCEMENT BAR
     ===================================================== */
  function setupTicker(bar) {
    var viewport = $('[data-ticker-viewport]', bar);
    var track = $('[data-ticker-track]', bar);
    if (!viewport || !track) return;
    if (!bar.dataset.tickerText) {
      var firstItem = $('[data-ticker-item]', track);
      bar.dataset.tickerText = firstItem ? firstItem.textContent.trim() : '';
    }
    var text = bar.dataset.tickerText;
    if (!text) return;

    track.innerHTML = '';
    var seed = document.createElement('span');
    seed.className = 'announcement-item';
    seed.setAttribute('data-ticker-item', '');
    seed.textContent = text;
    track.appendChild(seed);

    var vpWidth = viewport.clientWidth || window.innerWidth;
    var itemWidth = seed.getBoundingClientRect().width;
    if (!itemWidth) return;

    var repeats = Math.max(1, Math.ceil(vpWidth / itemWidth));
    for (var i = 1; i < repeats; i++) {
      var extra = seed.cloneNode(true);
      extra.setAttribute('aria-hidden', 'true');
      track.appendChild(extra);
    }
    var unitWidth = track.scrollWidth;
    for (var j = 0; j < repeats; j++) {
      var dup = seed.cloneNode(true);
      dup.setAttribute('aria-hidden', 'true');
      track.appendChild(dup);
    }

    var speed = window.innerWidth < 640 ? 48 : 65;
    track.style.setProperty('--ticker-shift', unitWidth + 'px');
    track.style.setProperty('--ticker-duration', Math.max(6, unitWidth / speed).toFixed(2) + 's');
  }

  function initTickers(scope) {
    $$('[data-announcement-bar]', scope || document).forEach(setupTicker);
  }

  var tickerResizeTimer = null;
  window.addEventListener('resize', function () {
    clearTimeout(tickerResizeTimer);
    tickerResizeTimer = setTimeout(function () { initTickers(document); }, 150);
  });

  /* =====================================================
     INIT HALAMAN (dipanggil ulang setiap konten halaman berganti)
     ===================================================== */
  function initPage(scope) {
    scope = scope || document;
    if (window.EnhancedControls) EnhancedControls.init(scope);
    $$('[data-table]', scope).forEach(initTable);
    if (window.Charts) Charts.init(scope);
    initTickers(scope);
    markActive();
    syncPrefs();
  }

  window.App = { toast: toast, setPref: setPref, setCustomAccent: setCustomAccent, initPage: initPage };

  /* =====================================================
     ROUTER PRATINJAU (hanya aktif pada pratinjau satu-file: window.__SPA__)
     Pada build multi-halaman, tiap halaman dimuat normal oleh browser.
     ===================================================== */
  function startSpa() {
    var pageRoot = $('#page-root');
    function go() {
      var key = currentKey();
      var tpl = $('template[data-page="' + key + '"]') || $('template[data-page="index"]');
      pageRoot.replaceChildren(tpl.content.cloneNode(true));
      var b = getBody();
      if (b) b.dataset.layout = tpl.dataset.layout === 'blank' ? 'blank' : 'app';
      document.title = tpl.dataset.title + ' · Kenanga Admin';
      var g = $('#crumb-group'), tt = $('#crumb-title');
      if (g) g.textContent = tpl.dataset.group;
      if (tt) tt.textContent = tpl.dataset.title;
      window.scrollTo(0, 0);
      initPage(pageRoot);
    }
    window.addEventListener('hashchange', go);
    document.addEventListener('click', function (e) {
      var a = e.target.closest('a[href]'); if (!a) return;
      var m = (a.getAttribute('href') || '').match(/^([\w-]+)\.html/);
      if (m && $('template[data-page="' + m[1] + '"]')) { e.preventDefault(); location.hash = '#/' + m[1]; }
    });
    go();
  }

  /* Mulai */
  applyAllPrefs();
  syncPrefs();
  if (window.__SPA__) startSpa(); else initPage(document);

  var desktopSidebar = null;
  document.addEventListener('livewire:navigating', function (e) {
    var b = getBody();
    desktopSidebar = (window.innerWidth >= 1024 && b) ? (b.dataset.sidebar || 'open') : null;
    if (e && e.detail && typeof e.detail.onSwap === 'function') {
      e.detail.onSwap(function () {
        applyAllPrefs();
      });
    }
  });
  document.addEventListener('livewire:navigated', function () {
    applyAllPrefs();
    var b = getBody();
    if (b) {
      if (window.innerWidth < 1024) b.dataset.sidebar = 'closed';
      else b.dataset.sidebar = desktopSidebar || 'open';
    }
    desktopSidebar = null;
    initPage(document);
  });

  if (window.MutationObserver && getRoot()) {
    new MutationObserver(function () {
      if (prefsOutOfSync()) {
        applyAllPrefs();
        syncPrefs();
      }
    }).observe(getRoot(), {
      attributes: true,
      attributeFilter: ['data-theme', 'data-accent', 'data-sbmode', 'style']
    });
  }

  window.addEventListener('pageshow', function () {
    applyAllPrefs();
    syncPrefs();
  });
  window.addEventListener('storage', function (e) {
    if (!e || !e.key || /^(theme|accent|accent_custom|radius|sbmode)$/.test(e.key)) {
      applyAllPrefs();
      syncPrefs();
    }
  });
})();
