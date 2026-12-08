/**
 * CB Tabs. Markup comes from blocks/tabs/render.php: a tab button followed by
 * its panel, repeated. Desktop (992px+) is the WAI-ARIA tabs pattern (click,
 * arrow keys, Home/End); narrow screens are an accordion (each button is a
 * disclosure, one panel open at a time, all can be closed). The roles switch
 * with the breakpoint, and the first item starts open in both.
 */
export function initTabs() {
	const desktop = window.matchMedia('(min-width: 992px)');

	document.querySelectorAll('.tabs').forEach((root) => {
		const tabs = Array.from(root.querySelectorAll('.tabs__tab'));
		const panels = tabs.map((tab) => document.getElementById(tab.getAttribute('aria-controls')));
		const list = root.querySelector('.tabs__list');
		let current = 0; // the selected tab on desktop, the open item on narrow screens
		let open = 0; // narrow screens: index of the open item, or -1

		const render = () => {
			const isTabs = desktop.matches;
			if (list) {
				if (isTabs) list.setAttribute('role', 'tablist');
				else list.removeAttribute('role');
			}
			tabs.forEach((tab, i) => {
				const active = isTabs ? i === current : i === open;
				if (isTabs) {
					tab.setAttribute('role', 'tab');
					tab.setAttribute('aria-selected', active ? 'true' : 'false');
					tab.removeAttribute('aria-expanded');
					tab.tabIndex = active ? 0 : -1;
				} else {
					tab.removeAttribute('role');
					tab.removeAttribute('aria-selected');
					tab.setAttribute('aria-expanded', active ? 'true' : 'false');
					tab.tabIndex = 0;
				}
				const panel = panels[i];
				if (!panel) return;
				panel.hidden = !active;
				if (isTabs) {
					panel.setAttribute('role', 'tabpanel');
					panel.tabIndex = 0;
				} else {
					panel.setAttribute('role', 'region');
					panel.removeAttribute('tabindex');
				}
			});
		};

		tabs.forEach((tab, i) => {
			tab.addEventListener('click', () => {
				if (desktop.matches) {
					current = i;
				} else {
					open = open === i ? -1 : i;
					current = i;
				}
				render();
			});

			tab.addEventListener('keydown', (event) => {
				if (!desktop.matches) return; // plain buttons: Tab, Enter and Space are enough
				const last = tabs.length - 1;
				let next = null;
				if (event.key === 'ArrowRight' || event.key === 'ArrowDown') next = i === last ? 0 : i + 1;
				if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') next = i === 0 ? last : i - 1;
				if (event.key === 'Home') next = 0;
				if (event.key === 'End') next = last;
				if (next !== null) {
					event.preventDefault();
					current = next;
					render();
					tabs[next].focus();
				}
			});
		});

		desktop.addEventListener('change', () => {
			open = current;
			render();
		});
		render();
	});
}
