/**
 * Header sticky : visible au sommet de page, masqué quand on défile vers le bas,
 * réapparaît quand on défile vers le haut.
 *
 * @license GPL-2.0-or-later
 */
(function () {
	'use strict';

	var header = document.querySelector('.wp-site-blocks > header.wp-block-template-part');

	if (!header) {
		return;
	}

	var threshold = 60; // zone « sommet de page » en pixels
	var lastY = window.scrollY || window.pageYOffset || 0;
	var ticking = false;

	function update() {
		var y = window.scrollY || window.pageYOffset || 0;

		if (y <= threshold) {
			// Tout en haut de page : header toujours visible.
			header.classList.remove('is-header-hidden');
		} else if (y > lastY) {
			// Défilement vers le bas : on masque le header.
			header.classList.add('is-header-hidden');
		} else if (y < lastY) {
			// Défilement vers le haut : le header réapparaît.
			header.classList.remove('is-header-hidden');
		}

		lastY = y;
		ticking = false;
	}

	function onScroll() {
		if (!ticking) {
			window.requestAnimationFrame(update);
			ticking = true;
		}
	}

	window.addEventListener('scroll', onScroll, { passive: true });
})();