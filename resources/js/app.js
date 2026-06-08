import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// === Global scroll-animate IntersectionObserver ===
(function () {
	if (typeof window === 'undefined') return;

	// Avoid double initialization
	if (window._scrollAnimateObserverInitialized) return;
	window._scrollAnimateObserverInitialized = true;

	const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function initScrollAnimate() {
		const items = document.querySelectorAll('.scroll-animate');
		if (!items || items.length === 0) return;

		if (prefersReduced) {
			items.forEach(el => el.classList.add('active'));
			return;
		}

		const obs = new IntersectionObserver((entries, observer) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					entry.target.classList.add('active');
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -80px 0px' });

		items.forEach(el => {
			obs.observe(el);
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initScrollAnimate);
	} else {
		initScrollAnimate();
	}
})();
