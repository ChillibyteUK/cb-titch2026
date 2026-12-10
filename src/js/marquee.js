/**
 * Pause/play button for the logo marquee (WCAG 2.2.2).
 */
export function initMarquee() {
	document.querySelectorAll( '.marquee' ).forEach( ( marquee ) => {
		const button = marquee.querySelector( '.marquee__toggle' );
		if ( ! button ) {
			return;
		}
		const label = button.querySelector( '.screen-reader-text' );
		button.addEventListener( 'click', () => {
			const paused = marquee.classList.toggle( 'is-paused' );
			button.setAttribute( 'aria-pressed', String( paused ) );
			if ( label ) {
				label.textContent = paused ? 'Play scrolling logos' : 'Pause scrolling logos';
			}
		} );
	} );
}
