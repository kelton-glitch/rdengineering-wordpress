/* Hero process crossfade + caption. Front page only. */
(function () {
	var r = document.querySelector('[data-rd-hero-process]');
	if (r && !r.hasAttribute('data-rd-hero-static') && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
		var s = r.querySelectorAll('.rd-land__slide');
		var c = r.querySelector('[data-rd-hero-cap]');
		var d = r.querySelectorAll('[data-rd-hero-dot]');
		if (s.length >= 2) {
			var i = 0;
			var t;
			function go(n) {
				s[i].classList.remove('is-active');
				if (d[i]) {
					d[i].classList.remove('is-active');
					d[i].setAttribute('aria-current', 'false');
				}
				i = n;
				s[i].classList.add('is-active');
				if (d[i]) {
					d[i].classList.add('is-active');
					d[i].setAttribute('aria-current', 'true');
				}
				if (c) {
					c.classList.add('is-swap');
					setTimeout(function () {
						c.textContent = s[i].getAttribute('data-cap') || '';
						c.classList.remove('is-swap');
					}, 220);
				}
			}
			function start() {
				clearInterval(t);
				t = setInterval(function () {
					go((i + 1) % s.length);
				}, 4800);
			}
			for (var k = 0; k < d.length; k++) {
				(function (n) {
					d[n].addEventListener('click', function () {
						go(n);
						start();
					});
				})(k);
			}
			document.addEventListener('visibilitychange', function () {
				document.hidden ? clearInterval(t) : start();
			});
			start();
		}
	}

	/* Hero yellow-underline marks: tap/click toggle for touch; Esc / outside closes. */
	var marks = document.querySelectorAll('.rd-land__tagline .rd-mark--tip');
	if (!marks.length) return;

	function clampTip(mark) {
		var tip = mark.querySelector('.rd-mark__tip');
		if (!tip) return;
		tip.style.setProperty('--tip-x', '0px');
		var pad = 12;
		var rect = tip.getBoundingClientRect();
		var shift = 0;
		if (rect.left < pad) shift = pad - rect.left;
		else if (rect.right > window.innerWidth - pad) shift = window.innerWidth - pad - rect.right;
		tip.style.setProperty('--tip-x', shift + 'px');
	}

	function closeAll(except) {
		for (var m = 0; m < marks.length; m++) {
			if (marks[m] !== except) {
				marks[m].classList.remove('is-open');
				marks[m].setAttribute('aria-expanded', 'false');
			}
		}
	}

	for (var n = 0; n < marks.length; n++) {
		(function (mark) {
			mark.addEventListener('mouseenter', function () { clampTip(mark); });
			mark.addEventListener('focus', function () { clampTip(mark); });
			mark.addEventListener('click', function (e) {
				e.preventDefault();
				var open = mark.classList.contains('is-open');
				closeAll(mark);
				mark.classList.toggle('is-open', !open);
				mark.setAttribute('aria-expanded', !open ? 'true' : 'false');
				if (!open) clampTip(mark);
			});
		})(marks[n]);
	}

	document.addEventListener('click', function (e) {
		if (!e.target.closest || !e.target.closest('.rd-land__tagline .rd-mark--tip')) {
			closeAll(null);
		}
	});

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') closeAll(null);
	});

	window.addEventListener('resize', function () {
		for (var i = 0; i < marks.length; i++) {
			if (marks[i].classList.contains('is-open') || marks[i].matches(':hover')) {
				clampTip(marks[i]);
			}
		}
	});
})();
