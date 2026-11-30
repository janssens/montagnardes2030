/**
 * Bouton « remonter en haut » : visible uniquement après avoir scrollé.
 *
 * @license GPL-2.0-or-later
 */
(function () {
	'use strict';

	var button = document.querySelector('.montagnardes-back-top');

	if (!button) {
		return;
	}

	var threshold = 300; // apparition après 300px de scroll
	var ticking = false;

	function update() {
		var y = window.scrollY || window.pageYOffset || 0;
		button.classList.toggle('is-visible', y > threshold);
		ticking = false;
	}

	function onScroll() {
		if (!ticking) {
			window.requestAnimationFrame(update);
			ticking = true;
		}
	}

	window.addEventListener('scroll', onScroll, { passive: true });
	update();
})();