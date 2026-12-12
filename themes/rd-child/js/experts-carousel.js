/* Experts split-panel fade carousel. Front page only. */
(function () {
	var root = document.querySelector('[data-rd-experts]');
	if (!root) return;
	var slides = root.querySelectorAll('[data-rd-experts-slide]');
	var dots = root.querySelectorAll('[data-rd-experts-dot]');
	var thumbs = root.querySelectorAll('[data-rd-experts-thumb]');
	var prev = root.querySelector('[data-rd-experts-prev]');
	var next = root.querySelector('[data-rd-experts-next]');
	if (slides.length < 2) return;

	var i = 0;
	var timer = null;
	var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
	var intervalMs = 6200;

	function setActive(el, on) {
		if (!el) return;
		el.classList.toggle('is-active', on);
		if (el.hasAttribute('aria-selected')) {
			el.setAttribute('aria-selected', on ? 'true' : 'false');
		}
		if (el.hasAttribute('aria-current')) {
			el.setAttribute('aria-current', on ? 'true' : 'false');
		}
		if (el.tagName === 'BUTTON') {
			el.tabIndex = on ? 0 : -1;
		}
	}

	function go(n) {
		setActive(slides[i], false);
		setActive(dots[i], false);
		setActive(thumbs[i], false);
		slides[i].setAttribute('aria-hidden', 'true');
		i = (n + slides.length) % slides.length;
		setActive(slides[i], true);
		setActive(dots[i], true);
		setActive(thumbs[i], true);
		slides[i].setAttribute('aria-hidden', 'false');
	}

	function start() {
		if (reduce) return;
		clearInterval(timer);
		timer = setInterval(function () {
			go(i + 1);
		}, intervalMs);
	}

	function stop() {
		clearInterval(timer);
		timer = null;
	}

	function restart() {
		stop();
		start();
	}

	if (prev) {
		prev.addEventListener('click', function () {
			go(i - 1);
			restart();
		});
	}
	if (next) {
		next.addEventListener('click', function () {
			go(i + 1);
			restart();
		});
	}

	for (var d = 0; d < dots.length; d++) {
		(function (n) {
			dots[n].addEventListener('click', function () {
				go(n);
				restart();
			});
		})(d);
	}
	for (var t = 0; t < thumbs.length; t++) {
		(function (n) {
			thumbs[n].addEventListener('click', function () {
				go(n);
				restart();
			});
		})(t);
	}

	root.addEventListener('mouseenter', stop);
	root.addEventListener('mouseleave', start);
	root.addEventListener('focusin', stop);
	root.addEventListener('focusout', function (e) {
		if (!root.contains(e.relatedTarget)) start();
	});
	document.addEventListener('visibilitychange', function () {
		document.hidden ? stop() : start();
	});

	start();
})();
