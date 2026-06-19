// Webpack Imports
import * as bootstrap from 'bootstrap';

(function () {
	'use strict';

	// Focus input if Searchform is empty
	[].forEach.call(document.querySelectorAll('.search-form'), (el) => {
		el.addEventListener('submit', function (e) {
			var search = el.querySelector('input');
			if (search.value.length < 1) {
				e.preventDefault();
				search.focus();
			}
		});
	});

	// Initialize Popovers: https://getbootstrap.com/docs/5.0/components/popovers
	var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
	var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
		return new bootstrap.Popover(popoverTriggerEl, {
			trigger: 'focus',
		});
	});

	// Mobile/touch dropdown toggle for nav menu
	const menu = document.getElementById('menu-main');
	if (!menu) return;

	const dropdownLinks = menu.querySelectorAll('.menu-item-has-children > a');
	const isTouchLike = window.matchMedia('(hover: none), (pointer: coarse)').matches;

	function closeAll(except = null) {
		dropdownLinks.forEach((link) => {
			if (link === except) return;
			link.setAttribute('aria-expanded', 'false');
			link.parentElement.classList.remove('is-open');
		});
	}

	dropdownLinks.forEach((link) => {
		link.addEventListener('click', (e) => {
			if (!isTouchLike) return; // desktop clicks navigate normally

			const li = link.parentElement;
			const isOpen = li.classList.contains('is-open');

			e.preventDefault(); // tap opens submenu instead of navigating
			closeAll(link);

			li.classList.toggle('is-open', !isOpen);
			link.setAttribute('aria-expanded', String(!isOpen));
		});
	});

	// Close when clicking outside
	document.addEventListener('click', (e) => {
		if (!menu.contains(e.target)) closeAll();
	});

	// Close on Escape
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') closeAll();
	});
})();