/**
 * CB Case Studies. The cards sit in a scroll-snap track (see
 * src/blocks/case-studies.css). This adds the dots under it whenever the
 * track actually scrolls (more than three cards on desktop, or any number on
 * narrow screens) and keeps them in step with the scroll position. Without
 * JS the track still swipes and tabbing through the links scrolls it.
 */
export function initCaseStudies() {
	document.querySelectorAll('.case-studies').forEach((root) => {
		const track = root.querySelector('.case-studies__track');
		const cards = track ? Array.from(track.children) : [];
		if (cards.length < 2) return;

		const dots = document.createElement('div');
		dots.className = 'case-studies__dots';
		dots.setAttribute('role', 'group');
		dots.setAttribute('aria-label', 'Case study slides');
		track.after(dots);

		let stops = 0;
		let step = 1;

		const build = () => {
			step = cards[1].offsetLeft - cards[0].offsetLeft;
			const max = track.scrollWidth - track.clientWidth;
			const count = max > 2 ? Math.round(max / step) + 1 : 0;
			if (count === stops) return;
			stops = count;
			dots.hidden = stops < 2;
			dots.replaceChildren();
			for (let i = 0; i < stops; i++) {
				const dot = document.createElement('button');
				dot.type = 'button';
				dot.setAttribute('aria-label', `Show slide ${i + 1} of ${stops}`);
				dot.addEventListener('click', () => {
					track.scrollTo({ left: i * step, behavior: 'smooth' });
				});
				dots.append(dot);
			}
			mark();
		};

		const mark = () => {
			const at = Math.min(stops - 1, Math.round(track.scrollLeft / step));
			Array.from(dots.children).forEach((dot, i) => {
				if (i === at) dot.setAttribute('aria-current', 'true');
				else dot.removeAttribute('aria-current');
			});
		};

		track.addEventListener('scroll', mark, { passive: true });
		new ResizeObserver(build).observe(track);
		build();
	});
}
