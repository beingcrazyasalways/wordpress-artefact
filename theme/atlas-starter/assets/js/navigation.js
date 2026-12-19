/**
 * Atlas Starter — mobile navigation toggle.
 *
 * Vanilla JS (no jQuery). Toggles the primary menu on small screens and
 * keeps aria-expanded in sync for assistive technology. Also closes the
 * menu on Escape and when focus leaves the navigation.
 */
(function () {
	'use strict';

	var toggle = document.getElementById('menu-toggle');
	var nav = document.getElementById('site-navigation');

	if (!toggle || !nav) {
		return;
	}

	function setOpen(isOpen) {
		nav.classList.toggle('toggled-on', isOpen);
		toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
	}

	function isOpen() {
		return toggle.getAttribute('aria-expanded') === 'true';
	}

	toggle.addEventListener('click', function () {
		setOpen(!isOpen());
	});

	// Close on Escape and return focus to the toggle button.
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && isOpen()) {
			setOpen(false);
			toggle.focus();
		}
	});

	// Close when the user clicks a link inside the menu (single-page anchors etc.).
	nav.addEventListener('click', function (event) {
		var link = event.target.closest ? event.target.closest('a') : null;
		if (link && window.innerWidth <= 640) {
			setOpen(false);
		}
	});

	// Reset state when resizing up to desktop so the menu is never stuck hidden.
	var resizeTimer;
	window.addEventListener('resize', function () {
		clearTimeout(resizeTimer);
		resizeTimer = setTimeout(function () {
			if (window.innerWidth > 640) {
				setOpen(false);
			}
		}, 120);
	});
})();
