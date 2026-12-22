/**
 * Animates numbers marked with [data-count-to] when they scroll into view.
 *
 * The server renders the final number, so the value is correct without
 * JavaScript and for users who prefer reduced motion (no animation then).
 */

const DURATION = 1200;

/**
 * @param {HTMLElement}       element
 * @param {Intl.NumberFormat} format
 */
function animate( element, format ) {
	const target = parseInt( element.dataset.countTo, 10 );
	const start = window.performance.now();

	const step = ( now ) => {
		const progress = Math.min( ( now - start ) / DURATION, 1 );
		const eased = 1 - Math.pow( 1 - progress, 3 );

		element.textContent = format.format( Math.round( target * eased ) );

		if ( progress < 1 ) {
			window.requestAnimationFrame( step );
		}
	};

	window.requestAnimationFrame( step );
}

export function initCounters() {
	const elements = [
		...document.querySelectorAll( '[data-count-to]' ),
	].filter( ( element ) =>
		Number.isFinite( parseInt( element.dataset.countTo, 10 ) )
	);

	if (
		! elements.length ||
		! ( 'IntersectionObserver' in window ) ||
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches
	) {
		return;
	}

	const format = new Intl.NumberFormat(
		document.documentElement.lang || undefined
	);

	const observer = new window.IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				if ( entry.isIntersecting ) {
					observer.unobserve( entry.target );
					animate( entry.target, format );
				}
			} );
		},
		{ threshold: 0.5 }
	);

	elements.forEach( ( element ) => {
		element.textContent = format.format( 0 );
		observer.observe( element );
	} );
}
