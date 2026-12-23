/*
 * Click With Confidence — Donate page.
 *
 * Keeps a Donate button at the bottom of a phone screen while the page's own buttons are
 * out of view, and shares the page (or copies its address where sharing isn't available).
 */
(function () {
	'use strict';

	var bar = document.querySelector('[data-give-bar]');
	var mains = Array.prototype.slice.call(document.querySelectorAll('[data-give-main]'));
	if (bar && mains.length && 'IntersectionObserver' in window) {
		var seen = mains.map(function () { return true; });
		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) { seen[mains.indexOf(e.target)] = e.isIntersecting; });
			bar.hidden = seen.indexOf(true) !== -1;
		});
		mains.forEach(function (m) { observer.observe(m); });
	}

	var share = document.querySelector('[data-share]');
	var status = document.querySelector('[data-share-status]');
	if (!share) { return; }
	var link = document.querySelector('link[rel="canonical"]');
	var url = link ? link.href : location.href;
	var canCopy = navigator.clipboard && navigator.clipboard.writeText;
	if (!navigator.share && !canCopy) { return; }
	share.hidden = false;
	if (!navigator.share) { share.querySelector('span').textContent = 'Copy the link'; }
	share.addEventListener('click', function () {
		if (navigator.share) {
			navigator.share({ title: 'Donate to Click With Confidence', text: 'These students teach seniors to spot scams. Help them reach more people.', url: url }).catch(function () {});
			return;
		}
		navigator.clipboard.writeText(url).then(
			function () { status.textContent = 'Copied. Paste it into an email or text.'; },
			function () { status.textContent = 'Could not copy. The address is ' + url; }
		);
	});
})();
