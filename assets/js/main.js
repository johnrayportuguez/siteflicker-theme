/* SiteFlicker · Terminal Glass interactions. Vanilla, no dependencies.
   Everything enhances normal block content; with JS off, all content is still visible. */
(function () {
	'use strict';
	var d = document, w = window, root = d.documentElement;
	var reduce = w.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var hover = w.matchMedia('(hover: hover) and (pointer: fine)').matches;
	root.classList.add('sf-js');

	var $ = function (s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); };
	var GLYPHS = '!<>-_\\/[]{}=+*^?#01';
	var io = function (cb, opts) { return 'IntersectionObserver' in w ? new IntersectionObserver(cb, opts || { rootMargin: '0px 0px -8% 0px' }) : null; };

	/* Toast ------------------------------------------------------------- */
	var toastEl, toastT;
	function toast(msg) {
		if (!toastEl) { toastEl = d.createElement('div'); toastEl.className = 'sf-toast'; toastEl.setAttribute('role', 'status'); d.body.appendChild(toastEl); }
		toastEl.textContent = msg; toastEl.classList.add('is-on');
		clearTimeout(toastT); toastT = setTimeout(function () { toastEl.classList.remove('is-on'); }, 1800);
	}

	/* Text decode (keeps inline markup by animating text nodes only) ---- */
	function textNodes(el) {
		var out = [], tw = d.createTreeWalker(el, NodeFilter.SHOW_TEXT, null), n;
		while ((n = tw.nextNode())) { if (n.nodeValue.trim()) { out.push(n); } }
		return out;
	}
	function decode(el) {
		if (reduce || el.dataset.sfDecoded) { return; }
		el.dataset.sfDecoded = 1;
		textNodes(el).forEach(function (n) {
			var f = n.nodeValue, k = 0, t = setInterval(function () {
				n.nodeValue = f.split('').map(function (c, i) { return i < k || c === ' ' ? c : GLYPHS[(Math.random() * GLYPHS.length) | 0]; }).join('');
				k += Math.max(.5, f.length / 28);
				if (k >= f.length) { n.nodeValue = f; clearInterval(t); }
			}, 30);
		});
	}

	/* Typewriter -------------------------------------------------------- */
	function typewrite(el) {
		if (reduce || el.dataset.sfTyped) { return; }
		el.dataset.sfTyped = 1;
		var nodes = textNodes(el), full = nodes.map(function (n) { return n.nodeValue; });
		nodes.forEach(function (n) { n.nodeValue = ''; });
		var i = 0, j = 0, t = setInterval(function () {
			if (i >= nodes.length) { clearInterval(t); return; }
			nodes[i].nodeValue = full[i].slice(0, ++j);
			if (j >= full[i].length) { i++; j = 0; }
		}, 38);
	}

	/* Count up ---------------------------------------------------------- */
	function countUp(el) {
		if (el.dataset.sfCounted) { return; }
		el.dataset.sfCounted = 1;
		var n = textNodes(el).filter(function (x) { return /\d/.test(x.nodeValue); })[0];
		if (!n || reduce) { return; }
		var m = n.nodeValue.match(/^(\D*)(\d+(?:[.,]\d+)?)(.*)$/);
		if (!m) { return; }
		var target = parseFloat(m[2].replace(',', '.')), dec = (m[2].split(/[.,]/)[1] || '').length, start = null, dur = 1300;
		function step(ts) {
			if (!start) { start = ts; }
			var p = Math.min(1, (ts - start) / dur), e = 1 - Math.pow(1 - p, 3);
			n.nodeValue = m[1] + (target * e).toFixed(dec) + m[3];
			if (p < 1) { requestAnimationFrame(step); }
		}
		requestAnimationFrame(step);
	}

	/* Reveal on scroll + effect triggers --------------------------------- */
	var revealIO = io(function (entries) {
		entries.forEach(function (en) {
			if (!en.isIntersecting) { return; }
			var el = en.target;
			el.classList.add('is-in');
			if (el.classList.contains('is-style-decode') || el.dataset.sfAutoDecode) { decode(el); }
			if (el.classList.contains('is-style-typewriter')) { typewrite(el); }
			if (el.classList.contains('is-style-count-up')) { countUp(el); }
			revealIO.unobserve(el);
		});
	});
	var main = d.querySelector('main') || d.body;
	var targets = $(':is(h1,h2,h3,p,ul,ol,.wp-block-buttons,.wp-block-image,.wp-block-column,.is-style-glass-card,.is-style-gradient-border,.wp-block-post-template > li,.wp-block-details)', main)
		.filter(function (el) { return !el.closest('.is-style-timeline,.is-style-marquee,.sf-term,.sf-dock,.wp-block-navigation,.is-style-robot') && !el.parentElement.closest('.sf-reveal'); });
	targets.forEach(function (el) {
		var r = el.getBoundingClientRect();
		if (r.top > w.innerHeight * 0.92) {
			el.classList.add('sf-reveal');
			var sib = el.parentElement ? Array.prototype.indexOf.call(el.parentElement.children, el) : 0;
			el.style.setProperty('--d', Math.min(sib, 5) * 70 + 'ms');
		}
	});
	$('main h2').forEach(function (h) { if (h.textContent.length < 70 && !h.classList.contains('is-style-count-up') && !h.closest('.wp-block-post-template, .is-style-glass-card, .is-style-gradient-border')) { h.dataset.sfAutoDecode = 1; } });
	var watch = $('.sf-reveal, .is-style-decode, .is-style-typewriter, .is-style-count-up').concat($('main h2[data-sf-auto-decode]'));
	watch.forEach(function (el) { if (revealIO) { revealIO.observe(el); } else { el.classList.add('is-in'); } });

	/* Marquee ------------------------------------------------------------- */
	$('.is-style-marquee').forEach(function (el) {
		var parts = el.innerHTML.split(/\s*(?:·|\||<br\s*\/?>)\s*/i).filter(Boolean);
		var track = '<span class="sf-marquee__track">' + parts.map(function (p) { return '<span>' + p + '</span>'; }).join('') + '</span>';
		el.innerHTML = track + track.replace('sf-marquee__track"', 'sf-marquee__track" aria-hidden="true"');
		if (reduce) { return; }
		var btn = d.createElement('button'); // moving content needs a way to stop it
		btn.type = 'button'; btn.className = 'sf-marquee-toggle'; btn.setAttribute('aria-pressed', 'false'); btn.textContent = 'pause';
		btn.setAttribute('aria-label', 'Pause the moving list');
		btn.addEventListener('click', function () {
			var on = el.classList.toggle('is-paused');
			btn.setAttribute('aria-pressed', on ? 'true' : 'false'); btn.textContent = on ? 'play' : 'pause';
			btn.setAttribute('aria-label', on ? 'Play the moving list' : 'Pause the moving list');
		});
		el.insertAdjacentElement('afterend', btn);
	});

	/* Whole card is clickable: a click on empty card space follows the heading link */
	$('.is-style-glass-card').forEach(function (card) {
		var link = card.querySelector('h2 a[href], h3 a[href]');
		if (!link || card.querySelectorAll('a[href]').length > 3) { return; }
		card.classList.add('sf-card-link');
		card.addEventListener('click', function (e) {
			if (e.defaultPrevented || e.button !== 0 || e.target.closest('a, button, input, select, textarea, summary, label')) { return; }
			if (String(w.getSelection ? w.getSelection() : '').length) { return; } // let people select text
			if (e.metaKey || e.ctrlKey) { w.open(link.href, '_blank', 'noopener'); return; }
			link.click();
		});
	});

	/* Interactive terminal (from a "Terminal commands" list) --------------- */
	$('ul.is-style-commands').forEach(function (list, idx) {
		var cmds = {}, names = [];
		$('li', list).forEach(function (li) {
			var html = li.innerHTML, m = html.match(/^\s*([^—:–-]+?)\s*(?:—|–|:| - )\s*([\s\S]*)$/);
			if (m) { var k = m[1].replace(/<[^>]+>/g, '').trim().toLowerCase(); cmds[k] = m[2]; names.push(k); }
		});
		if (!names.length) { return; }
		var box = d.createElement('div'), id = 'sf-term-' + idx;
		box.className = 'sf-term';
		box.innerHTML = '<div class="sf-term__out" aria-live="polite"><div>Type <b>help</b> or try: ' + names.slice(0, 4).join(', ') + '</div></div>' +
			'<div class="sf-term__row"><label for="' + id + '">jr@siteflicker:~$</label><input id="' + id + '" type="text" autocomplete="off" spellcheck="false" placeholder="' + names[0] + '"></div>';
		list.parentNode.insertBefore(box, list.nextSibling);
		list.hidden = true;
		var out = box.querySelector('.sf-term__out'), input = box.querySelector('input'), hist = [], hi = 0;
		function print(cmd, ans) {
			var a = d.createElement('div'); a.className = 'is-cmd'; a.textContent = cmd; out.appendChild(a);
			var b = d.createElement('div'); b.innerHTML = ans; out.appendChild(b);
			while (out.children.length > 8) { out.removeChild(out.firstChild); }
		}
		input.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowUp' && hist.length) { hi = Math.max(0, hi - 1); input.value = hist[hi]; e.preventDefault(); return; }
			if (e.key === 'Tab') { var v = input.value.toLowerCase(), hit = names.filter(function (n) { return n.indexOf(v) === 0; })[0]; if (v && hit) { input.value = hit; e.preventDefault(); } return; }
			if (e.key !== 'Enter') { return; }
			var c = input.value.trim().toLowerCase(); input.value = '';
			if (!c) { return; }
			hist.push(c); hi = hist.length;
			if (c === 'clear') { out.innerHTML = ''; return; }
			if (c === 'help' && !cmds.help) { print(c, 'commands: ' + names.concat('clear').join(', ')); return; }
			print(c, cmds[c] || 'command not found: ' + c.replace(/</g, '&lt;') + ' — try <b>help</b>');
		});
	});

	/* Live Manila time: replace {time} ------------------------------------ */
	var timeEls = [];
	textNodes(d.body).forEach(function (n) {
		if (n.nodeValue.indexOf('{time}') < 0) { return; }
		var parts = n.nodeValue.split('{time}'), frag = d.createDocumentFragment();
		parts.forEach(function (p, i) {
			frag.appendChild(d.createTextNode(p));
			if (i < parts.length - 1) { var s = d.createElement('span'); s.className = 'sf-time has-green-color'; frag.appendChild(s); timeEls.push(s); }
		});
		n.parentNode.replaceChild(frag, n);
	});
	function tick() {
		var t = new Date().toLocaleTimeString('en-US', { timeZone: 'Asia/Manila', hour: 'numeric', minute: '2-digit' });
		timeEls.forEach(function (s) { s.textContent = t; });
	}
	if (timeEls.length) { tick(); setInterval(tick, 30000); }

	/* Spotlight on glass cards -------------------------------------------- */
	if (hover) {
		d.addEventListener('pointermove', function (e) {
			var c = e.target.closest && e.target.closest('.is-style-glass-card');
			if (!c) { return; }
			var r = c.getBoundingClientRect();
			c.style.setProperty('--mx', (e.clientX - r.left) + 'px');
			c.style.setProperty('--my', (e.clientY - r.top) + 'px');
		}, { passive: true });
	}

	/* Buttons: magnetic + ripple ------------------------------------------ */
	$('.wp-block-button__link').forEach(function (b) {
		if (hover && !reduce && !b.closest('.is-style-filter-chips,.sf-dock,.sf-theme-toggle')) {
			b.addEventListener('pointermove', function (e) {
				var r = b.getBoundingClientRect();
				b.style.transform = 'translate(' + ((e.clientX - r.left - r.width / 2) * 0.18).toFixed(1) + 'px,' + ((e.clientY - r.top - r.height / 2) * 0.28).toFixed(1) + 'px)';
			});
			b.addEventListener('pointerleave', function () { b.style.transform = ''; });
		}
		b.addEventListener('click', function (e) {
			if (reduce) { return; }
			var r = b.getBoundingClientRect(), s = Math.max(r.width, r.height), sp = d.createElement('span');
			sp.className = 'sf-ripple'; sp.style.width = sp.style.height = s + 'px';
			sp.style.left = (e.clientX - r.left - s / 2) + 'px'; sp.style.top = (e.clientY - r.top - s / 2) + 'px';
			b.appendChild(sp); setTimeout(function () { sp.remove(); }, 650);
		});
	});

	/* Nav: decode on hover ------------------------------------------------- */
	if (hover && !reduce) {
		$('.sf-header .wp-block-navigation-item__label').forEach(function (l) {
			l.parentElement.addEventListener('mouseenter', function () { delete l.dataset.sfDecoded; decode(l); });
		});
	}

	/* Mega menu in the phone menu: the arrow expands the services list.
	   Core marks every submenu open while the phone menu is open, so this keeps its own state. */
	var mega = d.querySelector('.sf-header li.sf-mega');
	if (mega) {
		var megaBtn = mega.querySelector(':scope > .wp-block-navigation-submenu__toggle');
		var setMega = function (open) {
			mega.classList.toggle('sf-mm-open', open);
			if (megaBtn) { megaBtn.setAttribute('aria-expanded', open ? 'true' : 'false'); }
		};
		mega.addEventListener('click', function (e) {
			if (!mega.closest('.is-menu-open') || !e.target.closest('.wp-block-navigation-submenu__toggle')) { return; }
			e.preventDefault(); e.stopPropagation();
			setMega(!mega.classList.contains('sf-mm-open'));
		}, true);
		d.addEventListener('click', function (e) {
			if (e.target.closest && e.target.closest('.sf-header .wp-block-navigation__responsive-container-open, .sf-header .wp-block-navigation__responsive-container-close')) {
				setTimeout(function () { if (mega.closest('.is-menu-open')) { setMega(false); } else { mega.classList.remove('sf-mm-open'); } }, 60);
			}
		});
	}

	/* Copy email on mailto click ------------------------------------------- */
	d.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('a[href^="mailto:"]');
		if (!a) { return; }
		var addr = a.getAttribute('href').replace(/^mailto:/, '').split('?')[0];
		if (navigator.clipboard) { navigator.clipboard.writeText(addr).then(function () { toast('✓ ' + addr + ' copied to clipboard'); }, function () {}); }
	});

	/* Print view: print the CV PDF (same file as the resume.pdf button) */
	d.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('a[href="#print"]');
		if (!a) { return; }
		e.preventDefault();
		var pdf = d.querySelector('a[href*="/docs/John-Ray-Portuguez-CV"]');
		if (!pdf) { w.print(); return; } // no CV link on this page: print the page itself
		var old = d.getElementById('sf-print-frame'); if (old) { old.remove(); }
		var f = d.createElement('iframe'); f.id = 'sf-print-frame'; f.title = 'CV for printing'; f.src = pdf.href;
		f.setAttribute('aria-hidden', 'true'); f.tabIndex = -1;
		f.style.cssText = 'position:fixed;right:0;bottom:0;width:1px;height:1px;border:0;opacity:0;pointer-events:none';
		var done = false;
		function fallback() { if (!done) { done = true; w.open(pdf.href, '_blank', 'noopener'); } }
		f.onload = function () {
			setTimeout(function () {
				try { f.contentWindow.focus(); f.contentWindow.print(); done = true; } catch (err) { fallback(); }
			}, 300);
		};
		setTimeout(fallback, 6000); // viewer never loaded (e.g. PDF viewer turned off): open it instead
		d.body.appendChild(f);
	});

	/* Light / dark mode -------------------------------------------------- */
	var themeBtns = $('a[href="#theme"]');
	if (!themeBtns.length) { // header saved without the switch: add one next to the menu
		var host = d.querySelector('.sf-header .wp-block-navigation');
		if (host) { var nb = d.createElement('button'); nb.type = 'button'; nb.className = 'sf-theme-btn'; host.parentNode.insertBefore(nb, host.nextSibling); themeBtns = [nb]; }
	}
	function theme() { return root.getAttribute('data-theme') === 'light' ? 'light' : 'dark'; }
	function syncTheme() {
		var t = theme(), next = t === 'light' ? 'dark' : 'light';
		themeBtns.forEach(function (b) {
			b.setAttribute('role', 'button');
			b.setAttribute('aria-pressed', t === 'light' ? 'true' : 'false');
			b.setAttribute('aria-label', 'Switch to ' + next + ' mode');
			b.textContent = 'Switch to ' + next + ' mode';
			b.title = 'Switch to ' + next + ' mode';
		});
		var m = d.querySelector('meta[name="theme-color"]'); if (m) { m.content = t === 'light' ? '#F3F7F5' : '#060A0D'; }
	}
	function setTheme(t) {
		var apply = function () { root.setAttribute('data-theme', t); syncTheme(); };
		try { localStorage.setItem('sf-theme', t); } catch (err) {}
		if (d.startViewTransition && !reduce) { d.startViewTransition(apply); }
		else { root.classList.add('sf-theme-anim'); apply(); setTimeout(function () { root.classList.remove('sf-theme-anim'); }, 400); }
		toast(t === 'light' ? '☀ light mode on' : '☾ dark mode on');
	}
	themeBtns.forEach(function (b) {
		b.addEventListener('click', function (e) { e.preventDefault(); setTheme(theme() === 'light' ? 'dark' : 'light'); });
		b.addEventListener('keydown', function (e) { if (e.key === ' ') { e.preventDefault(); b.click(); } });
	});
	syncTheme();
	// Follow the device only while the visitor hasn't picked a mode themselves.
	try {
		w.matchMedia('(prefers-color-scheme: light)').addEventListener('change', function (e) {
			if (root.dataset.sfSystem === '1' && !localStorage.getItem('sf-theme')) { root.setAttribute('data-theme', e.matches ? 'light' : 'dark'); syncTheme(); }
		});
	} catch (err) {}

	/* Filter chips --------------------------------------------------------- */
	$('.is-style-filter-chips').forEach(function (group) {
		var scope = group.parentElement;
		while (scope && scope !== d.body && !scope.querySelector('.wp-block-post-template, .is-style-glass-card:not(.is-style-filter-chips *)')) { scope = scope.parentElement; }
		if (!scope) { return; }
		var btns = $('.wp-block-button', group);
		btns.forEach(function (bw, i) {
			var a = bw.querySelector('.wp-block-button__link');
			if (!a) { return; }
			a.setAttribute('role', 'button');
			a.setAttribute('aria-pressed', i === 0 ? 'true' : 'false');
			if (i === 0) { bw.classList.add('is-active'); }
			a.addEventListener('click', function (e) {
				e.preventDefault();
				btns.forEach(function (x) { x.classList.toggle('is-active', x === bw); var l = x.querySelector('.wp-block-button__link'); if (l) { l.setAttribute('aria-pressed', x === bw ? 'true' : 'false'); } });
				var key = a.textContent.trim().toLowerCase(), slug = key.replace(/[^a-z0-9]+/g, '-');
				var items = $('.wp-block-post-template > li, .is-style-glass-card', scope).filter(function (it) { return !it.closest('.is-style-filter-chips') && !(it.matches('.is-style-glass-card') && it.closest('.wp-block-post-template')); });
				items.forEach(function (it) {
					var hay = (it.className + ' ' + $('.is-style-tags, .taxonomy-project_type', it).map(function (t) { return t.textContent; }).join(' ')).toLowerCase();
					var all = i === 0 || key === 'all';
					var hit = all || hay.indexOf(key) > -1 || hay.indexOf('project_type-' + slug) > -1;
					var card = it.matches('.is-style-glass-card') ? it : it.querySelector('.is-style-glass-card') || it;
					card.classList.toggle('is-dim', !hit);
					card.classList.toggle('is-hit', hit && !all);
				});
			});
		});
	});

	/* Robots --------------------------------------------------------------- */
	var bots = $('.sf-bot');
	if (bots.length) {
		var botIO = io(function (en) { en.forEach(function (x) { x.target.classList.toggle('is-visible', x.isIntersecting); }); }, { rootMargin: '60px' });
		bots.forEach(function (b) {
			if (botIO) { botIO.observe(b); } else { b.classList.add('is-visible'); }
			var lines = []; try { lines = JSON.parse(b.dataset.say || '[]'); } catch (err) { lines = []; }
			var bubble = b.querySelector('.sf-bubble'), k = 0, t;
			b.addEventListener('click', function () {
				b.classList.remove('is-act'); void b.getBoundingClientRect(); b.classList.add('is-act');
				if (lines.length) { bubble.textContent = lines[k++ % lines.length]; bubble.classList.add('is-on'); }
				clearTimeout(t);
				t = setTimeout(function () { bubble.classList.remove('is-on'); b.classList.remove('is-act'); }, b.classList.contains('sf-bot--glitch') ? 2600 : 1700);
			});
		});
		if (!reduce) {
			var pupils = $('.sf-bot .pu'), px = 0, py = 0, raf = 0;
			var aim = function () {
				raf = 0;
				pupils.forEach(function (p) {
					if (!p.closest('.sf-bot').classList.contains('is-visible')) { return; }
					var r = p.getBoundingClientRect(), dx = px - (r.left + r.width / 2), dy = py - (r.top + r.height / 2), dist = Math.hypot(dx, dy) || 1;
					var m = parseFloat(p.getAttribute('data-m') || 2), s = Math.min(1, dist / 140) * m;
					p.style.transform = 'translate(' + (dx / dist * s).toFixed(2) + 'px,' + (dy / dist * s).toFixed(2) + 'px)';
				});
			};
			var move = function (x, y) { px = x; py = y; if (!raf) { raf = requestAnimationFrame(aim); } };
			d.addEventListener('pointermove', function (e) { move(e.clientX, e.clientY); }, { passive: true });
			if (!hover) { w.addEventListener('scroll', function () { move(w.innerWidth / 2, w.innerHeight * 0.35); }, { passive: true }); }
		}
	}

	/* Scroll-linked timeline + progress fallback --------------------------- */
	var tls = $('.is-style-timeline');
	tls.forEach(function (tl) {
		['sf-tl-fill', 'sf-tl-head', 'sf-tl-meter'].forEach(function (c) { var s = d.createElement('span'); s.className = c; s.setAttribute('aria-hidden', 'true'); tl.insertBefore(s, tl.firstChild); });
	});
	var bar = d.querySelector('.sf-progress');
	var needBar = bar && !(w.CSS && CSS.supports && CSS.supports('animation-timeline: scroll()'));
	var ticking = false;
	function onScroll() {
		ticking = false;
		var vh = w.innerHeight;
		tls.forEach(function (tl) {
			var r = tl.getBoundingClientRect(), p = reduce ? 1 : Math.max(0, Math.min(1, (vh * 0.6 - r.top) / r.height));
			tl.style.setProperty('--sf-tl', p.toFixed(4));
			var m = tl.querySelector('.sf-tl-meter'); if (m) { m.textContent = Math.round(p * 100) + '%'; }
			var line = r.top + p * r.height;
			$(':scope > .wp-block-group', tl).forEach(function (it) { it.classList.toggle('is-lit', reduce || it.getBoundingClientRect().top + 24 <= line + 2); });
		});
		if (needBar) {
			var max = d.documentElement.scrollHeight - vh;
			bar.style.transform = 'scaleX(' + (max > 0 ? w.scrollY / max : 0) + ')';
		}
	}
	if (tls.length || needBar) {
		w.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
		w.addEventListener('resize', onScroll, { passive: true });
		onScroll();
	}

	/* Contact dock: mobile toggle ------------------------------------------ */
	$('.sf-dock').forEach(function (dock) {
		var t = d.createElement('button');
		t.className = 'sf-dock-toggle'; t.type = 'button'; t.setAttribute('aria-label', 'Contact options'); t.setAttribute('aria-expanded', 'false'); t.textContent = '>_';
		t.addEventListener('click', function () { var o = dock.classList.toggle('is-open'); t.setAttribute('aria-expanded', o ? 'true' : 'false'); });
		dock.appendChild(t);
	});

	/* Blog: table of contents + copy code ---------------------------------- */
	var toc = d.querySelector('.sf-toc');
	if (toc) {
		var hs = $('.wp-block-post-content h2');
		if (hs.length < 2) { toc.hidden = true; } else {
			var ol = d.createElement('ol');
			hs.forEach(function (h, i) {
				if (!h.id) { h.id = 'h-' + (i + 1) + '-' + h.textContent.toLowerCase().replace(/[^a-z0-9]+/g, '-').slice(0, 40); }
				var li = d.createElement('li'), a = d.createElement('a'); a.href = '#' + h.id; a.textContent = h.textContent; li.appendChild(a); ol.appendChild(li);
			});
			toc.appendChild(ol);
			var tio = io(function (en) { en.forEach(function (x) { if (x.isIntersecting) { $('a', toc).forEach(function (a) { a.classList.toggle('is-on', a.hash === '#' + x.target.id); }); } }); }, { rootMargin: '0px 0px -70% 0px' });
			if (tio) { hs.forEach(function (h) { tio.observe(h); }); }
		}
	}
	$('pre.wp-block-code').forEach(function (pre) {
		var b = d.createElement('button'); b.type = 'button'; b.className = 'sf-copy-code'; b.textContent = 'copy';
		b.addEventListener('click', function () { if (navigator.clipboard) { navigator.clipboard.writeText(pre.innerText.replace(/copy$/, '').trim()).then(function () { b.textContent = 'copied ✓'; setTimeout(function () { b.textContent = 'copy'; }, 1500); }); } });
		pre.appendChild(b);
	});
	/* Matrix page transition ------------------------------------------------
	   Out: green rain covers the page, then the browser navigates for real.
	   In: the next page starts covered (head script + CSS) and the rain clears it. */
	var MX = 'アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワン0123456789<>{}[]/=+*#';
	function rain(mode, done) {
		var c = d.createElement('canvas'), x = c.getContext && c.getContext('2d');
		if (!x) { if (done) { done(); } return; }
		var r = Math.min(w.devicePixelRatio || 1, 1.5), W = w.innerWidth, H = w.innerHeight, fs = 16, trail = 12;
		var dur = mode === 'out' ? 450 : 560, cols = Math.ceil(W / fs) + 1, y = [], v = [], t0 = 0, i;
		c.width = W * r; c.height = H * r; c.className = 'sf-matrix'; c.setAttribute('aria-hidden', 'true');
		x.scale(r, r); x.font = '600 ' + fs + 'px "JetBrains Mono", monospace'; x.textBaseline = 'top';
		for (i = 0; i < cols; i++) {
			y[i] = -Math.random() * H * (mode === 'out' ? 0.5 : 0.25);
			v[i] = (H + trail * fs - y[i]) / (dur * (0.55 + Math.random() * 0.45));
		}
		d.body.appendChild(c);
		var ended = false;
		function end() {
			if (ended) { return; } ended = true;
			if (mode === 'out') { x.fillStyle = '#060A0D'; x.fillRect(0, 0, W, H); } else { root.classList.remove('sf-mx-in'); c.remove(); }
			if (done) { done(); }
		}
		setTimeout(end, dur + 500); /* if frames are throttled (hidden tab), never get stuck */
		function frame(now) {
			if (ended) { return; }
			if (!t0) { t0 = now; if (mode === 'in') { root.classList.remove('sf-mx-in'); } }
			var t = now - t0, live = false;
			x.clearRect(0, 0, W, H);
			if (mode === 'out') { x.fillStyle = 'rgba(6,10,13,' + Math.min(t / dur, 1) * 0.55 + ')'; x.fillRect(0, 0, W, H); }
			for (i = 0; i < cols; i++) {
				var hy = y[i] + v[i] * t, cx = i * fs;
				x.fillStyle = '#060A0D';
				if (mode === 'out') { x.fillRect(cx, 0, fs, Math.max(0, hy - trail * fs)); }
				else { x.fillRect(cx, Math.max(0, hy), fs, H); }
				for (var k = 0; k < trail; k++) {
					var gy = hy - k * fs;
					if (gy < -fs || gy > H) { continue; }
					if (mode === 'out') { x.fillStyle = '#060A0D'; x.fillRect(cx, gy, fs, fs); }
					x.fillStyle = k === 0 ? '#D9FFEE' : 'rgba(61,220,151,' + (1 - k / trail) + ')';
					x.fillText(MX.charAt((Math.random() * MX.length) | 0), cx + 2, gy);
				}
				if (hy - trail * fs < H) { live = true; }
			}
			if (live && t < dur + 400) { w.requestAnimationFrame(frame); } else { end(); }
		}
		w.requestAnimationFrame(frame);
	}
	if (root.classList.contains('sf-mx-in')) { rain('in'); }
	w.addEventListener('pageshow', function (e) {
		if (e.persisted) { root.classList.remove('sf-mx-in'); $('.sf-matrix').forEach(function (c) { c.remove(); }); mxGoing = false; }
	});
	var mxGoing = false;
	if (!reduce) {
		d.addEventListener('click', function (e) {
			if (mxGoing || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) { return; }
			var a = e.target.closest && e.target.closest('a[href]');
			if (!a || (a.target && a.target !== '_self') || a.hasAttribute('download')) { return; }
			var u; try { u = new URL(a.href, location.href); } catch (er) { return; }
			if (u.origin !== location.origin || (u.pathname === location.pathname && u.search === location.search)) { return; }
			if (/^\/wp-(admin|login)|\.(pdf|jpe?g|png|webp|gif|svg|zip|docx?|xml)$/i.test(u.pathname)) { return; }
			e.preventDefault(); mxGoing = true;
			try { sessionStorage.setItem('sf-mx', String(Date.now())); } catch (er) {}
			rain('out', function () { location.href = a.href; });
		});
	}
	/* Ambient particles behind the page -----------------------------------
	   Soft drifting dots on a transparent canvas under all content. Scrolling
	   pushes them with depth (near dots move more) and briefly brightens them.
	   Skipped for reduced motion and Save-Data; paused while the tab is hidden. */
	(function () {
		var con = navigator.connection;
		if (reduce || (con && con.saveData)) { return; }
		var c = d.createElement('canvas'), x = c.getContext && c.getContext('2d');
		if (!x) { return; }
		c.className = 'sf-bgfx'; c.setAttribute('aria-hidden', 'true');
		d.body.insertBefore(c, d.body.firstChild);
		var W = 0, H = 0, r = 1, P = [], last = 0, raf = 0, sy = w.scrollY, sv = 0;
		var DARK = ['61,220,151', '34,211,238', '157,134,255'], LIGHT = ['8,116,74', '8,120,140', '90,70,192'];
		function mk(rand) {
			var z = 0.25 + Math.random() * 0.75;
			return { x: Math.random() * W, y: rand ? Math.random() * H : H + 4, z: z, r: 0.5 + z * 1.5, vx: (Math.random() - 0.5) * 0.12, vy: -(0.04 + Math.random() * 0.12) * z, c: Math.random() < 0.7 ? 0 : (Math.random() < 0.5 ? 1 : 2), t: Math.random() * 6.28 };
		}
		function size() {
			r = Math.min(w.devicePixelRatio || 1, 1.5); W = w.innerWidth; H = w.innerHeight;
			c.width = Math.round(W * r); c.height = Math.round(H * r); x.setTransform(r, 0, 0, r, 0, 0);
			var n = Math.round(Math.min(80, Math.max(24, W * H / 18000)));
			while (P.length < n) { P.push(mk(true)); }
			P.length = n;
		}
		w.addEventListener('scroll', function () { var y = w.scrollY; sv += y - sy; sy = y; }, { passive: true });
		function frame(now) {
			raf = w.requestAnimationFrame(frame);
			if (now - last < 33) { return; }
			last = now;
			var light = root.getAttribute('data-theme') === 'light', pal = light ? LIGHT : DARK;
			var push = Math.max(-60, Math.min(60, sv)), boost = Math.min(1, Math.abs(push) / 30);
			sv *= 0.82;
			x.clearRect(0, 0, W, H);
			for (var i = 0; i < P.length; i++) {
				var p = P[i];
				p.t += 0.03;
				p.x += p.vx;
				p.y += p.vy - push * p.z * 0.35;
				if (p.y < -6) { p.y = H + 6; p.x = Math.random() * W; } else if (p.y > H + 6) { p.y = -6; p.x = Math.random() * W; }
				if (p.x < -6) { p.x = W + 6; } else if (p.x > W + 6) { p.x = -6; }
				var a = (light ? 0.16 : 0.22) * p.z * (0.7 + 0.3 * Math.sin(p.t)) * (1 + boost * 1.4);
				x.fillStyle = 'rgba(' + pal[p.c] + ',' + a.toFixed(3) + ')';
				x.beginPath();
				if (boost > 0.15 && p.z > 0.5) {
					var len = Math.min(10, Math.abs(push) * p.z * 0.25), dir = push > 0 ? 1 : -1;
					x.ellipse(p.x, p.y + dir * len / 2, p.r, p.r + len / 2, 0, 0, 6.2832);
				} else { x.arc(p.x, p.y, p.r, 0, 6.2832); }
				x.fill();
				if (p.z > 0.8) { x.fillStyle = 'rgba(' + pal[p.c] + ',' + (a * 0.25).toFixed(3) + ')'; x.beginPath(); x.arc(p.x, p.y, p.r * 3, 0, 6.2832); x.fill(); }
			}
		}
		size();
		var rt; w.addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(size, 150); });
		d.addEventListener('visibilitychange', function () {
			if (d.hidden) { w.cancelAnimationFrame(raf); raf = 0; } else if (!raf) { sy = w.scrollY; sv = 0; raf = w.requestAnimationFrame(frame); }
		});
		raf = w.requestAnimationFrame(frame);
	})();
})();
