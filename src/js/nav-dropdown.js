/**
 * Click-to-open nav dropdowns. Each .dropdown-toggle shows/hides the panel
 * named by its aria-controls and keeps aria-expanded in sync. Clicking
 * elsewhere, tabbing out of the open dropdown, or pressing Escape closes it.
 * On desktop the panel's arrow is pointed at the toggle (--notch-x), and
 * coloured to match the zone it lands over (--notch-colour).
 */
export function initNavDropdowns() {
	const toggles = Array.from(document.querySelectorAll('.dropdown-toggle[aria-controls]'));

	function panelFor(toggle) {
		return document.getElementById(toggle.getAttribute('aria-controls'));
	}

	function close(toggle) {
		const menu = panelFor(toggle);
		if (!menu) return;
		menu.classList.remove('is-open');
		toggle.setAttribute('aria-expanded', 'false');
	}

	function closeAllExcept(except) {
		toggles.forEach((toggle) => {
			if (toggle !== except) close(toggle);
		});
	}

	function positionNotch(toggle, menu) {
		const menuBox = menu.getBoundingClientRect();
		const toggleBox = toggle.getBoundingClientRect();
		const x = toggleBox.left + toggleBox.width / 2 - menuBox.left;
		menu.style.setProperty('--notch-x', `${x}px`);

		const feature = menu.querySelector('.mega__feature');
		const overFeature = feature && x < feature.getBoundingClientRect().width;
		menu.style.setProperty('--notch-colour', overFeature ? 'var(--col-navy)' : 'var(--col-white)');
	}

	toggles.forEach((toggle) => {
		const menu = panelFor(toggle);
		if (!menu) return;

		toggle.addEventListener('click', (event) => {
			event.stopPropagation();
			const isOpen = menu.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', String(isOpen));
			closeAllExcept(toggle);
			if (isOpen) positionNotch(toggle, menu);
		});
	});

	document.addEventListener('click', (event) => {
		if (event.target.closest('.dropdown-menu')) return;
		closeAllExcept();
	});

	// Tabbing out of an open dropdown closes it.
	document.addEventListener('focusin', (event) => {
		if (event.target.closest('.dropdown')) return;
		closeAllExcept();
	});

	document.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') return;
		const openToggle = toggles.find((toggle) => toggle.getAttribute('aria-expanded') === 'true');
		closeAllExcept();
		if (openToggle) openToggle.focus();
	});

	window.addEventListener('resize', () => {
		toggles.forEach((toggle) => {
			const menu = panelFor(toggle);
			if (menu && menu.classList.contains('is-open')) positionNotch(toggle, menu);
		});
	});
}
