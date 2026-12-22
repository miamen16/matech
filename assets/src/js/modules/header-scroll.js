/**
 * Adds `.is-scrolled` to the sticky header once the page scrolls,
 * so it can gain a shadow. Throttled with requestAnimationFrame.
 */
export function initHeaderScroll() {
	const header = document.querySelector( '[data-site-header]' );

	if ( ! header ) {
		return;
	}

	let ticking = false;

	const update = () => {
		header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
		ticking = false;
	};

	window.addEventListener(
		'scroll',
		() => {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		},
		{ passive: true }
	);

	// First check on the next frame: reading scrollY right after the other
	// modules changed the DOM would force a synchronous layout.
	window.requestAnimationFrame( update );
}
