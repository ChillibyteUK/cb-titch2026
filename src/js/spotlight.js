/**
 * CB Spotlight. A copy of the list sits over the base list and is masked to a
 * circle that follows the cursor (--x / --y, read by src/blocks/spotlight.css).
 * The list itself scrolls with CSS alone. Without JS the base list still shows.
 */
export function initSpotlight() {
	document.querySelectorAll('.spotlight__panel').forEach((panel) => {
		const move = (event) => {
			const rect = panel.getBoundingClientRect();
			panel.style.setProperty('--x', `${(event.clientX - rect.left).toFixed(1)}px`);
			panel.style.setProperty('--y', `${(event.clientY - rect.top).toFixed(1)}px`);
		};
		panel.addEventListener('mousemove', move);
		panel.addEventListener('mouseenter', move);
	});
}
