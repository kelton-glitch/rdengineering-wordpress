(function () {
	'use strict';
	var facades = document.querySelectorAll('.rd-yt__facade[data-yt-id]');
	if (!facades.length) return;

	function load(btn) {
		var id = btn.getAttribute('data-yt-id');
		if (!id) return;
		var wrap = btn.closest('.rd-yt');
		if (!wrap || wrap.querySelector('iframe')) return;
		var title = btn.getAttribute('data-yt-title') || btn.getAttribute('aria-label') || 'YouTube video';
		var iframe = document.createElement('iframe');
		iframe.className = 'rd-yt__frame';
		iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0';
		iframe.title = title;
		iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
		iframe.setAttribute('allowfullscreen', '');
		iframe.setAttribute('loading', 'lazy');
		iframe.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
		wrap.classList.add('is-playing');
		btn.replaceWith(iframe);
	}

	for (var i = 0; i < facades.length; i++) {
		facades[i].addEventListener('click', function () {
			load(this);
		});
	}
})();
