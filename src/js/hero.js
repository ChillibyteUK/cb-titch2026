/**
 * Hero: typewriter H1 (runs once) and the endless TC pattern shimmer.
 * Both are skipped for prefers-reduced-motion; the H1 is then just static text.
 *
 * When the heading finishes, the intro and button fade up in turn.
 *
 * The typewriter keeps the full heading in the layout the whole time — typed
 * characters sit in one span, the not-yet-typed remainder in a hidden one —
 * so lines never re-wrap or shift as it types.
 */
export function initHero() {
	const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	document.querySelectorAll('.hero').forEach((hero) => {
		const title = hero.querySelector('[data-typewriter]');
		const textEl = title && title.querySelector('.hero__title-text');

		if (textEl && !reduced) {
			const text = textEl.textContent;
			// Screen readers get the whole heading at once, not letter by letter.
			title.setAttribute('aria-label', text);
			textEl.setAttribute('aria-hidden', 'true');

			// The intro and button wait (see hero.css) until the heading is typed.
			hero.classList.add('is-typing');

			const typed = document.createElement('span');
			const rest = document.createElement('span');
			rest.style.visibility = 'hidden';
			rest.textContent = text;
			textEl.textContent = '';
			textEl.append(typed, rest);

			let i = 0;
			const tick = () => {
				i += 1;
				typed.textContent = text.slice(0, i);
				rest.textContent = text.slice(i);
				if (i < text.length) {
					window.setTimeout(tick, 55);
				} else {
					hero.classList.remove('is-typing');
				}
			};
			window.setTimeout(tick, 400);
		}

		const rows = Array.from(hero.querySelectorAll('.hero__row'));
		const tiles = Array.from(hero.querySelectorAll('.hero__tile'));
		if (tiles.length && !reduced) {
			// A tile flashes on quickly (see hero.css) and fades out slowly.
			const flash = (tile, hold) => {
				tile.classList.add('is-lit');
				window.setTimeout(() => tile.classList.remove('is-lit'), hold);
			};

			// Sparkles: a few tiles catch the light at random, all the time.
			window.setInterval(() => {
				if (document.hidden) return;
				for (let n = 0; n < 2; n++) {
					flash(tiles[Math.floor(Math.random() * tiles.length)], 150 + Math.random() * 250);
				}
			}, 220);

			// Sweeps are switched off for now: set SWEEPS_ENABLED to true to bring them back.
			// Every so often a band of light runs diagonally across the
			// pattern, alternating between bottom right to top left and top right to
			// bottom left. Rows are right-aligned, so a tile's distance from the
			// right edge is its column.
			const SWEEPS_ENABLED = false;
			const STEP = 140;
			let fromBottom = true;
			const sweep = () => {
				rows.forEach((row, r) => {
					const rowTiles = Array.from(row.querySelectorAll('.hero__tile'));
					const rowStep = fromBottom ? rows.length - 1 - r : r;
					rowTiles.forEach((tile, i) => {
						const col = rowTiles.length - 1 - i;
						window.setTimeout(() => flash(tile, 240), (rowStep * 2 + col) * STEP);
					});
				});
				fromBottom = !fromBottom;
			};
			if (SWEEPS_ENABLED) {
				window.setTimeout(function loop() {
					if (!document.hidden) sweep();
					window.setTimeout(loop, 9000);
				}, 1800);
			}
		}
	});
}
