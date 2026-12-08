/**
 * Scroll-driven animation. CSS handles entrances (see src/blocks/*.css);
 * GSAP + ScrollTrigger (vendored, see inc/smooth-scroll.php) are used only
 * where CSS can't, e.g. drawing the stitch line as you scroll. Everything
 * here no-ops without GSAP and under prefers-reduced-motion.
 */
export function initScrollAnimate() {
	// Blocks with a scroll-in entrance: hold the CSS entrance until the block is in view.
	const imageBlocks = document.querySelectorAll('.image-accordion, .cards, .service-index, .title-text, .icon-cards, .checklist-cards, .animation-text');
	if (imageBlocks.length && 'IntersectionObserver' in window) {
		const io = new IntersectionObserver((entries) => {
			entries.forEach((entry) => {
				if (!entry.isIntersecting) return;
				entry.target.classList.add('is-inview');
				io.unobserve(entry.target);
			});
		}, { threshold: 0.3 });
		imageBlocks.forEach((block) => {
			block.classList.add('is-armed');
			io.observe(block);
		});
	}

	const { gsap, ScrollTrigger } = window;
	if (!gsap || !ScrollTrigger) return;
	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

	gsap.registerPlugin(ScrollTrigger);

	// The stitch is dashed, so it is revealed through a mask whose solid path is
	// drawn once, from the top end of the line to the bottom end (the path itself
	// runs bottom to top, hence the negative offset), when the block scrolls into
	// view. The reveal path uses real user-unit lengths (no non-scaling-stroke:
	// browsers ignore pathLength normalisation and read dashes as screen pixels
	// with it).
	document.querySelectorAll('.stitch, .title-text--stitch').forEach((block) => {
		const reveal = block.querySelector('.stitch__reveal');
		if (!reveal) return;
		block.classList.add('is-armed');
		const length = reveal.getTotalLength();
		gsap.set(reveal, { strokeDasharray: length, strokeDashoffset: -length });
		gsap.to(reveal, {
			strokeDashoffset: 0,
			duration: 3,
			ease: 'power1.inOut',
			scrollTrigger: {
				trigger: block,
				start: 'top 65%',
				once: true,
				onEnter: () => block.classList.add('is-inview'),
			},
		});
	});
}
