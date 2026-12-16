/* Hover Pin Button: one small script, no dependencies. */
(function () {
	'use strict';
	var cfg = window.hvrpbConfig;
	if (!cfg) return;

	var ICON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 17v5"/><path d="M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V7a1 1 0 0 1 1-1 2 2 0 0 0 0-4H8a2 2 0 0 0 0 4 1 1 0 0 1 1 1z"/></svg>';
	var touch = window.matchMedia('(hover: none)').matches;

	function excluded(img) {
		if (img.hasAttribute('data-pin-nopin') || img.getAttribute('nopin') !== null) return true;
		return cfg.exclude.some(function (name) {
			return !!img.closest('.' + CSS.escape(name));
		});
	}

	function eligible(img) {
		var matches;
		try { matches = img.matches(cfg.selector); } catch (e) { return false; }
		return matches && !excluded(img) && img.offsetWidth >= cfg.minWidth && img.offsetHeight >= cfg.minHeight;
	}

	// Largest candidate from srcset, so the saved image is not the small mobile one.
	function largest(img) {
		var best = '', width = 0;
		(img.getAttribute('data-srcset') || img.getAttribute('srcset') || '').split(/,\s+/).forEach(function (part) {
			var bits = part.trim().split(/\s+/), w = parseInt(bits[1], 10);
			if (bits[0] && w > width) { width = w; best = bits[0]; }
		});
		return best;
	}

	function media(img) {
		var link = img.closest('a[href]');
		if (img.dataset.pinMedia) return img.dataset.pinMedia;
		if (link && /\.(jpe?g|png|gif|webp|avif)(\?.*)?$/i.test(link.href)) return link.href;
		return largest(img) || img.getAttribute('data-src') || img.currentSrc || img.src;
	}

	// On listing pages, save the post's own address rather than the archive's.
	function pageUrl(img) {
		if (img.dataset.pinUrl) return img.dataset.pinUrl;
		if (!document.body.classList.contains('singular') && !document.body.classList.contains('single') && !document.body.classList.contains('page')) {
			var post = img.closest('article, .post, .wp-block-post');
			var link = post && post.querySelector('a[rel~="bookmark"], .entry-title a, .wp-block-post-title a');
			if (link) return link.href;
		}
		return location.href.split('#')[0];
	}

	function description(img) {
		if (img.dataset.pinDescription) return img.dataset.pinDescription;
		var post = img.closest('article, .post, .wp-block-post');
		var heading = post && post.querySelector('.entry-title, .wp-block-post-title');
		var title = heading ? heading.textContent.trim() : document.title;
		if (cfg.description === 'post_title') return title;
		var first = cfg.description === 'title' ? [img.title, img.alt] : [img.alt, img.title];
		return first[0] || first[1] || title;
	}

	function makeButton() {
		var a = document.createElement('a');
		a.className = 'hvrpb-btn' + (cfg.shape === 'round' ? ' hvrpb-round' : '');
		a.target = '_blank';
		a.rel = 'noopener nofollow';
		a.style.setProperty('--hvrpb-color', cfg.color);
		a.innerHTML = ICON + '<span></span>';
		a.lastChild.textContent = cfg.label;
		a.hidden = true;
		document.body.appendChild(a);
		a.addEventListener('click', function (event) {
			var win = window.open(a.href, 'hvrpb', 'width=750,height=650');
			if (win) { win.opener = null; event.preventDefault(); }
		});
		return a;
	}

	function place(btn, img) {
		btn.hidden = false;
		btn.href = 'https://www.pinterest.com/pin/create/button/?url=' + encodeURIComponent(pageUrl(img)) +
			'&media=' + encodeURIComponent(new URL(media(img), location.href).href) +
			'&description=' + encodeURIComponent(description(img));
		var box = img.getBoundingClientRect(), m = cfg.margin;
		var origin = (btn.offsetParent || document.documentElement).getBoundingClientRect();
		var w = btn.offsetWidth, h = btn.offsetHeight;
		var left = box.left + m, top = box.top + m;
		if (cfg.position.indexOf('right') > -1) left = box.right - w - m;
		if (cfg.position.indexOf('bottom') > -1) top = box.bottom - h - m;
		if (cfg.position === 'center') { left = box.left + (box.width - w) / 2; top = box.top + (box.height - h) / 2; }
		var bodyStatic = getComputedStyle(document.body).position === 'static';
		btn.style.left = (bodyStatic ? left + window.scrollX : left - origin.left) + 'px';
		btn.style.top = (bodyStatic ? top + window.scrollY : top - origin.top) + 'px';
	}

	function onHover() {
		var btn = makeButton(), current = null, timer;
		function hide() { timer = setTimeout(function () { btn.hidden = true; current = null; }, 120); }
		document.addEventListener('mouseover', function (event) {
			var el = event.target;
			if (btn.contains(el)) { clearTimeout(timer); return; }
			var img = el.tagName === 'IMG' ? el : null;
			// Themes often lay a link or caption over the image.
			if (!img && current) {
				var r = current.getBoundingClientRect();
				if (event.clientX >= r.left && event.clientX <= r.right && event.clientY >= r.top && event.clientY <= r.bottom) img = current;
			}
			if (img && eligible(img)) {
				clearTimeout(timer);
				current = img;
				place(btn, img);
			} else if (current) {
				clearTimeout(timer);
				hide();
			}
		});
		// Keyboard users: focusing a linked image shows the button.
		document.addEventListener('focusin', function (event) {
			var img = event.target.querySelector && event.target.querySelector('img');
			if (img && eligible(img)) { current = img; place(btn, img); }
		});
		window.addEventListener('resize', function () { btn.hidden = true; });
	}

	function onTouch() {
		var buttons = new Map(), frame = 0;
		function render() {
			frame = 0;
			document.querySelectorAll('img').forEach(function (img) {
				var btn = buttons.get(img);
				if (eligible(img)) {
					if (!btn) { btn = makeButton(); buttons.set(img, btn); }
					place(btn, img);
				} else if (btn) {
					btn.hidden = true;
				}
			});
		}
		function queue() { if (!frame) frame = requestAnimationFrame(render); }
		document.addEventListener('load', queue, true);
		window.addEventListener('resize', queue);
		window.addEventListener('load', queue);
		if (window.ResizeObserver) new ResizeObserver(queue).observe(document.body);
		queue();
	}

	if (!touch) onHover();
	else if (cfg.touch === 'show') onTouch();
})();
