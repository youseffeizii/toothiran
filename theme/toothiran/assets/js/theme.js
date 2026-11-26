/* Toothiran Store — front-end behaviour (vanilla JS, no dependencies) */
(function () {
	'use strict';
	var $ = function (s, c) { return (c || document).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
	var FA = '۰۱۲۳۴۵۶۷۸۹';
	var fa = function (n) { n = String(n); return TI.fa ? n.replace(/\d/g, function (d) { return FA[d]; }) : n; };
	var endpoint = function (name) { return TI.ajax.replace('%%endpoint%%', name); };
	var store = {
		get: function (k, d) { try { var v = JSON.parse(localStorage.getItem(k)); return v == null ? d : v; } catch (e) { return d; } },
		set: function (k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} }
	};
	var wish = store.get('ti_wish', []), cmp = store.get('ti_cmp', []);

	/* ---------- toast ---------- */
	var tt;
	function toast(msg, withCart) {
		var t = $('#toast'); if (!t) return;
		t.innerHTML = '';
		t.appendChild(document.createTextNode(msg));
		if (withCart) { var a = document.createElement('a'); a.href = '#'; a.setAttribute('data-open-cart', ''); a.textContent = TI.i18n.viewCart; t.appendChild(document.createTextNode(' ')); t.appendChild(a); }
		t.classList.add('on'); clearTimeout(tt); tt = setTimeout(function () { t.classList.remove('on'); }, 2800);
	}

	/* ---------- drawers / menus ---------- */
	function scrim(on) { var s = $('#scrim'); if (s) s.classList.toggle('on', !!on); }
	function closeAll() {
		$$('.drawer.open').forEach(function (d) { d.classList.remove('open'); });
		var m = $('#mega'); if (m) m.classList.remove('open');
		var b = $('#catbtn'); if (b) b.setAttribute('aria-expanded', 'false');
		var fs = $('#fside'); if (fs) fs.classList.remove('open');
		scrim(false);
	}
	function openDrawer(id) {
		closeAll(); var d = $(id); if (!d) return;
		var t = $('#toast'); if (t) t.classList.remove('on');
		d.classList.add('open'); scrim(true);
	}
	var mobile = function () { return window.matchMedia('(max-width:1100px)').matches; };

	/* ---------- cart ---------- */
	function applyCart(p) {
		if (!p) return;
		$$('[data-cc]').forEach(function (e) { e.textContent = p.n ? p.count : ''; });
		$$('[data-ct]').forEach(function (e) { e.textContent = p.n ? p.sum : 'خالی'; });
		var b = $('#dbody'); if (b) b.innerHTML = p.items;
		var s = $('#dsum'); if (s) s.innerHTML = p.total;
		var t = $('#dtitle'); if (t) t.textContent = 'سبد خرید' + (p.n ? ' (' + p.count + ')' : '');
		var f = $('#dfoot'); if (f) f.style.display = p.n ? '' : 'none';
	}
	function cartCall(data) {
		var body = new URLSearchParams(data);
		return fetch(endpoint('ti_cart'), { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: body })
			.then(function (r) { return r.json(); });
	}
	function addToCart(id, qty, btn) {
		if (btn) btn.classList.add('busy');
		return cartCall({ op: 'add', id: id, qty: qty || 1 }).then(function (p) {
			if (btn) btn.classList.remove('busy');
			if (!p.ok) { toast(p.msg || TI.i18n.error); return; }
			applyCart(p); toast(TI.i18n.added, true);
			if (btn) { btn.classList.add('done'); setTimeout(function () { btn.classList.remove('done'); }, 900); }
		}).catch(function () { if (btn) btn.classList.remove('busy'); toast(TI.i18n.error); });
	}

	/* ---------- wishlist / compare ---------- */
	function paintLists() {
		$$('[data-wish]').forEach(function (b) { b.classList.toggle('on', wish.indexOf(+b.dataset.wish) > -1); });
		$$('[data-cmp]').forEach(function (b) { b.classList.toggle('on', cmp.indexOf(+b.dataset.cmp) > -1); });
		$$('[data-wc]').forEach(function (e) { e.textContent = wish.length ? fa(wish.length) : ''; });
		var l = $('[data-wishlist-link]');
		if (l) l.href = wish.length ? TI.shop + (TI.shop.indexOf('?') > -1 ? '&' : '?') + 'ti_ids=' + wish.join(',') : TI.shop;
		cmpBar();
	}
	function cmpBar() {
		var b = $('#cmpbar');
		if (!b) { b = document.createElement('div'); b.id = 'cmpbar'; document.body.appendChild(b); }
		if (!cmp.length) { b.style.display = 'none'; return; }
		b.style.display = 'flex';
		b.innerHTML = '<div class="cmpin"><span>' + fa(cmp.length) + ' کالا برای مقایسه</span><button class="btn btn-brass btn-sm" data-cmp-open>مقایسه</button><button data-cmp-clear class="lnk">پاک‌کردن</button></div>';
	}
	function openCompare() {
		if (cmp.length < 2) { toast(TI.i18n.cmpMin); return; }
		var d = document.createElement('div'); d.id = 'cmpmodal';
		d.innerHTML = '<div class="cm-back" data-cmp-close></div><div class="cm-box"><div class="cm-h"><h3>مقایسهٔ محصولات</h3><button class="x" data-cmp-close aria-label="بستن">×</button></div><div class="cm-b">در حال بارگذاری…</div></div>';
		document.body.appendChild(d);
		fetch(endpoint('ti_compare') + '&ids=' + cmp.join(',')).then(function (r) { return r.json(); }).then(function (j) { $('.cm-b', d).innerHTML = j.html || 'مقایسه ممکن نیست.'; });
	}

	/* ---------- live search ---------- */
	var sTimer, sReq = 0, sgDefault;
	function initSearch() {
		var q = $('#sq'), sg = $('#sg'); if (!q || !sg) return;
		sgDefault = sg.innerHTML;
		q.addEventListener('focus', function () { sg.classList.add('open'); });
		q.addEventListener('input', function () {
			clearTimeout(sTimer);
			var v = q.value.trim();
			if (v.length < 2) { sg.innerHTML = sgDefault; return; }
			sTimer = setTimeout(function () {
				var id = ++sReq, cat = $('#sform select') ? $('#sform select').value : '';
				fetch(endpoint('ti_search') + '&q=' + encodeURIComponent(v) + '&cat=' + encodeURIComponent(cat)).then(function (r) { return r.json(); }).then(function (j) { if (id === sReq) sg.innerHTML = j.html || sgDefault; });
			}, 220);
		});
	}

	/* ---------- countdown ---------- */
	function initTimer() {
		var t = $('#timer'); if (!t || !t.dataset.end) return;
		var end = new Date(t.dataset.end.replace(' ', 'T')); if (isNaN(end)) { t.style.display = 'none'; return; }
		var set = function (u, v) { var e = $('[data-u="' + u + '"]', t); if (e) e.textContent = fa(v); };
		(function tick() {
			var left = Math.max(0, Math.floor((end - Date.now()) / 1000));
			set('d', Math.floor(left / 86400)); set('h', Math.floor(left % 86400 / 3600)); set('m', Math.floor(left % 3600 / 60)); set('s', left % 60);
			if (left > 0) setTimeout(tick, 1000);
		})();
	}

	/* ---------- global click handling ---------- */
	document.addEventListener('click', function (e) {
		var t = e.target, el;
		if (!t.closest('.sbox')) { var sg = $('#sg'); if (sg) sg.classList.remove('open'); }
		if ((el = t.closest('[data-add]'))) { e.preventDefault(); addToCart(+el.dataset.add, +(el.dataset.n || 1), el); return; }
		if ((el = t.closest('[data-q]'))) {
			var row = el.closest('.ci'), cur = +$('.qty b', row).textContent.replace(/[۰-۹]/g, function (d) { return FA.indexOf(d); });
			cartCall({ op: 'set', key: el.dataset.q, qty: cur + (+el.dataset.d) }).then(applyCart); return;
		}
		if ((el = t.closest('[data-rm]'))) { cartCall({ op: 'remove', key: el.dataset.rm }).then(applyCart); return; }
		if ((el = t.closest('[data-wish]'))) { e.preventDefault(); var id = +el.dataset.wish; wish = wish.indexOf(id) > -1 ? wish.filter(function (x) { return x !== id; }) : wish.concat(id); store.set('ti_wish', wish); paintLists(); return; }
		if ((el = t.closest('[data-cmp]'))) {
			e.preventDefault(); var cid = +el.dataset.cmp;
			if (cmp.indexOf(cid) > -1) cmp = cmp.filter(function (x) { return x !== cid; });
			else if (cmp.length >= 3) { toast(TI.i18n.cmpMax); return; } else cmp = cmp.concat(cid);
			store.set('ti_cmp', cmp); paintLists(); return;
		}
		if (t.closest('[data-cmp-open]')) { openCompare(); return; }
		if (t.closest('[data-cmp-clear]')) { cmp = []; store.set('ti_cmp', cmp); paintLists(); return; }
		if (t.closest('[data-cmp-close]')) { var m = $('#cmpmodal'); if (m) m.remove(); return; }
		if (t.closest('[data-wishlist-link]') && !wish.length) { e.preventDefault(); toast('هنوز کالایی به علاقه‌مندی‌ها اضافه نکرده‌اید.'); return; }
		if (t.closest('[data-open-cart]')) { e.preventDefault(); openDrawer('#drawer'); return; }
		if (t.closest('[data-open-menu]')) { e.preventDefault(); if (mobile()) openDrawer('#mmenu'); return; }
		if (t.closest('#catbtn')) {
			var m2 = $('#mega'), on = !m2.classList.contains('open'); closeAll();
			if (on) { m2.classList.add('open'); $('#catbtn').setAttribute('aria-expanded', 'true'); scrim(true); } return;
		}
		if (t.closest('[data-close]') || t.id === 'scrim') { closeAll(); return; }
		if ((el = t.closest('[data-mc]'))) { megaShow(el.dataset.mc); return; }
		if ((el = t.closest('#tabs button'))) {
			$$('#tabs button').forEach(function (b) { b.classList.toggle('on', b === el); });
			$$('[data-panel]').forEach(function (p) { p.hidden = p.dataset.panel !== el.dataset.f; });
			return;
		}
		if (t.closest('#fopen')) { closeAll(); $('#fside').classList.add('open'); scrim(true); return; }
		if (t.closest('#fclose') || t.closest('.fapply button')) { /* submit proceeds */ if (t.closest('#fclose')) closeAll(); return; }
		if (t.closest('.fmore')) { $$('.fcats .more').forEach(function (a) { a.hidden = false; }); t.closest('.fmore').remove(); return; }
		if ((el = t.closest('.vt button'))) { var g = $('#grid'); if (!g) return; g.classList.toggle('list', el.dataset.v === 'list'); $$('.vt button').forEach(function (b) { b.classList.toggle('on', b === el); }); store.set('ti_view', el.dataset.v); return; }
	});
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeAll(); var sg = $('#sg'); if (sg) sg.classList.remove('open'); var m = $('#cmpmodal'); if (m) m.remove(); } });

	/* mega menu: hover to switch panel */
	function megaShow(id) {
		$$('#megal [data-mc]').forEach(function (b) { b.classList.toggle('on', b.dataset.mc === String(id)); });
		$$('.mega .mp').forEach(function (p) { p.classList.toggle('on', p.dataset.p === String(id)); });
	}
	var ml = $('#megal'); if (ml) ml.addEventListener('mouseover', function (e) { var b = e.target.closest('[data-mc]'); if (b) megaShow(b.dataset.mc); });

	/* ---------- shop filters ---------- */
	function initShop() {
		var f = $('#ffilter'); if (!f) return;
		$$('[data-auto]', f).forEach(function (i) { i.addEventListener('change', function () { f.submit(); }); });
		$$('input[name=ti_min],input[name=ti_max]', f).forEach(function (i) {
			i.addEventListener('input', function () { i.value = i.value.replace(/[^0-9۰-۹]/g, ''); });
			i.addEventListener('change', function () { f.submit(); });
		});
		var g = $('#grid'), v = store.get('ti_view', 'grid');
		if (g && v === 'list' && !mobile()) { g.classList.add('list'); $$('.vt button').forEach(function (b) { b.classList.toggle('on', b.dataset.v === 'list'); }); }
	}

	/* ---------- product page ---------- */
	function initProduct() {
		var z = $('#zoom'), img = $('#mimg'); if (!z || !img) return;
		z.addEventListener('mousemove', function (e) { var r = z.getBoundingClientRect(); img.style.transformOrigin = ((e.clientX - r.left) / r.width * 100) + '% ' + ((e.clientY - r.top) / r.height * 100) + '%'; });
		$$('.thumbs button').forEach(function (b) {
			b.addEventListener('click', function () {
				$$('.thumbs button').forEach(function (x) { x.classList.toggle('on', x === b); });
				img.src = b.dataset.full; if (b.dataset.srcset) img.srcset = b.dataset.srcset; else img.removeAttribute('srcset');
			});
		});
		var q = 1, qn = $('#qn'), ab = $('#addbtn');
		if (qn) {
			$('#qp').addEventListener('click', function () { q++; qn.textContent = fa(q); });
			$('#qm').addEventListener('click', function () { q = Math.max(1, q - 1); qn.textContent = fa(q); });
			ab.addEventListener('click', function () { addToCart(+ab.dataset.pid, q, ab); });
		}
		var links = $$('#tabsp a');
		if ('IntersectionObserver' in window) {
			var io = new IntersectionObserver(function (es) { es.forEach(function (en) { if (en.isIntersecting) links.forEach(function (l) { l.classList.toggle('on', l.hash === '#' + en.target.id); }); }); }, { rootMargin: '-30% 0px -60% 0px' });
			$$('.blk').forEach(function (b) { io.observe(b); });
		}
	}

	document.addEventListener('DOMContentLoaded', function () {
		if (location.hash === '#mega' && !mobile()) { var mg = $('#mega'); if (mg) { mg.classList.add('open'); scrim(true); } }
		paintLists(); initSearch(); initTimer(); initShop(); initProduct();
		// the cart counters are rendered by PHP; only re-sync when the browser restores a page from its back/forward cache
		window.addEventListener('pageshow', function (e) { if (e.persisted) cartCall({ op: 'get' }).then(applyCart).catch(function () {}); });
	});
})();
