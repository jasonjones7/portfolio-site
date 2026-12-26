/**
 * JJD image zoom
 * Click (or Enter/Space) on a work image to view it large in a <dialog>.
 * Arrow keys / buttons step through the page's images, Esc or the backdrop closes.
 * Images on a white tile (logos) keep the white tile when enlarged.
 */
(function () {
	'use strict';

	var SELECTOR = '.entry-content img';
	var MIN_WIDTH = 160; // skip icons and tiny marks

	function largestSrc(img) {
		var best = img.currentSrc || img.src;
		var bestW = 0;
		var set = img.getAttribute('srcset');
		if (set) {
			set.split(',').forEach(function (part) {
				var bits = part.trim().split(/\s+/);
				var w = parseInt(bits[1], 10) || 0;
				if (w > bestW) { bestW = w; best = bits[0]; }
			});
		}
		return best;
	}

	function onTile(img) {
		var el = img;
		for (var i = 0; i < 2 && el; i++) {
			var bg = getComputedStyle(el).backgroundColor;
			if (bg === 'rgb(255, 255, 255)') { return true; }
			el = el.parentElement;
		}
		return false;
	}

	function eligible(img) {
		if (img.closest('a, .jj-about-intro, .jj-no-zoom')) { return false; }
		var w = img.naturalWidth || parseInt(img.getAttribute('width'), 10) || img.clientWidth;
		return w >= MIN_WIDTH;
	}

	var icons = {
		close: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>',
		prev: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>',
		next: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>'
	};

	function init() {
		var imgs = Array.prototype.filter.call(document.querySelectorAll(SELECTOR), eligible);
		if (!imgs.length || typeof HTMLDialogElement === 'undefined') { return; }

		var dlg = document.createElement('dialog');
		dlg.className = 'jj-zoom';
		dlg.setAttribute('aria-label', 'Enlarged image');
		dlg.innerHTML =
			'<figure class="jj-zoom__figure"><img class="jj-zoom__img" alt=""></figure>' +
			'<button type="button" class="jj-zoom__btn jj-zoom__close" aria-label="Close">' + icons.close + '</button>' +
			'<button type="button" class="jj-zoom__btn jj-zoom__prev" aria-label="Previous image">' + icons.prev + '</button>' +
			'<button type="button" class="jj-zoom__btn jj-zoom__next" aria-label="Next image">' + icons.next + '</button>' +
			'<p class="jj-zoom__count" aria-live="polite"></p>';
		document.body.appendChild(dlg);

		var big = dlg.querySelector('.jj-zoom__img');
		var count = dlg.querySelector('.jj-zoom__count');
		var fig = dlg.querySelector('.jj-zoom__figure');
		fig.setAttribute('tabindex', '-1');
		var current = 0;
		var opener = null;

		function show(i) {
			current = (i + imgs.length) % imgs.length;
			var src = imgs[current];
			dlg.classList.toggle('is-tile', onTile(src));
			// Tall images (emails, long pages) open at readable width and scroll.
			var w = src.naturalWidth || parseInt(src.getAttribute('width'), 10) || 1;
			var h = src.naturalHeight || parseInt(src.getAttribute('height'), 10) || 0;
			// Anything that won't fit the screen at a readable width scrolls instead of being cut off.
			var ratio = h / w;
			var cap = Math.min(w, ratio > 1.8 ? 720 : 1200, window.innerWidth - 32);
			var tall = cap * ratio > window.innerHeight - 144;
			dlg.classList.toggle('is-tall', tall);
			big.style.maxWidth = tall ? 'min(100%, ' + Math.round(cap) + 'px)' : '';
			fig.scrollTop = 0;
			// Hide the previous image and only fade in the new one once it has loaded,
			// so the last image never flashes before the next.
			big.classList.remove('is-in');
			big.removeAttribute('src');
			var token = (big._jjToken = (big._jjToken || 0) + 1);
			var reveal = function () { if (big._jjToken === token) { requestAnimationFrame(function () { big.classList.add('is-in'); }); } };
			big.onload = reveal;
			big.onerror = reveal;
			big.alt = src.alt || '';
			big.src = largestSrc(src);
			if (big.complete && big.naturalWidth) { reveal(); }
			count.textContent = imgs.length > 1 ? (current + 1) + ' / ' + imgs.length : '';
		}

		function open(i, from) {
			opener = from || null;
			dlg.classList.toggle('is-single', imgs.length < 2);
			show(i);
			dlg.showModal();
			document.documentElement.classList.add('jj-zoom-open');
			if (dlg.classList.contains('is-tall')) { fig.focus({ preventScroll: true }); }
		}

		function close() {
			dlg.close();
		}

		dlg.addEventListener('close', function () {
			document.documentElement.classList.remove('jj-zoom-open');
			big.classList.remove('is-in');
			big.removeAttribute('src');
			if (opener) { opener.focus({ preventScroll: true }); }
		});

		dlg.querySelector('.jj-zoom__close').addEventListener('click', close);
		dlg.querySelector('.jj-zoom__prev').addEventListener('click', function () { show(current - 1); });
		dlg.querySelector('.jj-zoom__next').addEventListener('click', function () { show(current + 1); });

		// Backdrop click closes (clicks on the image or buttons do not).
		dlg.addEventListener('click', function (e) {
			if (e.target === dlg || e.target.classList.contains('jj-zoom__figure')) { close(); }
		});

		dlg.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowRight') { e.preventDefault(); show(current + 1); }
			if (e.key === 'ArrowLeft') { e.preventDefault(); show(current - 1); }
		});

		imgs.forEach(function (img, i) {
			var wrap = img.closest('figure') || img.parentElement;
			wrap.classList.add('jj-zoomable');
			if (onTile(img)) { wrap.classList.add('jj-zoomable--tile'); }
			img.setAttribute('tabindex', '0');
			img.setAttribute('role', 'button');
			img.setAttribute('aria-haspopup', 'dialog');
			img.setAttribute('aria-label', 'Enlarge image' + (img.alt ? ': ' + img.alt : ''));
			img.addEventListener('click', function () { open(i, img); });
			img.addEventListener('keydown', function (e) {
				if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(i, img); }
			});
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();

/**
 * Scroll fade-up: Branding thumbnails and case study content.
 * Visible by default; hidden only once this script runs, and never under reduced motion.
 */
(function () {
  'use strict';
  var b = document.body.classList;
  var sel = b.contains('page-id-55') ? '.entry-content .wp-block-gallery > figure'
    : b.contains('jjd-cs') ? '.jj-cs-meta, .jj-cs-rail, .jj-cs-main .entry-content > *, .jj-cs-next__card, .jj-cs-prev'
    : null;
  if (!sel || !('IntersectionObserver' in window)) { return; }
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
  var items = document.querySelectorAll(sel);
  if (!items.length) { return; }
  Array.prototype.forEach.call(items, function (el) { el.classList.add('jj-reveal'); });
  var io = new IntersectionObserver(function (entries) {
    var shown = 0;
    entries.forEach(function (en) {
      if (!en.isIntersecting) { return; }
      en.target.style.transitionDelay = Math.min(shown++, 5) * 90 + 'ms';
      en.target.classList.add('is-in');
      io.unobserve(en.target);
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0 });
  Array.prototype.forEach.call(items, function (el) { io.observe(el); });
})();
