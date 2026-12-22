/**
 * Scroll reveal for elements marked [data-reveal].
 *
 * Adds html.has-reveal (which hides pending elements via CSS) only when
 * IntersectionObserver is available and the visitor allows motion, so
 * content is never hidden without a way to show it.
 * Children of [data-reveal-group] get a staggered --reveal-delay.
 */

const STAGGER_MS = 80;
const MAX_DELAY_MS = 480;

export function initReveal() {
	const elements = document.querySelectorAll( '[data-reveal]' );

	if (
		! elements.length ||
		! ( 'IntersectionObserver' in window ) ||
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches
	) {
		return;
	}

	document.querySelectorAll( '[data-reveal-group]' ).forEach( ( group ) => {
		group
			.querySelectorAll( ':scope > [data-reveal]' )
			.forEach( ( child, index ) => {
				const delay = Math.min( index * STAGGER_MS, MAX_DELAY_MS );
				child.style.setProperty( '--reveal-delay', `${ delay }ms` );
			} );
	} );

	const observer = new window.IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-revealed' );
					observer.unobserve( entry.target );
				}
			} );
		},
		{ threshold: 0.12, rootMargin: '0px 0px -8% 0px' }
	);

	document.documentElement.classList.add( 'has-reveal' );
	elements.forEach( ( element ) => observer.observe( element ) );
}
