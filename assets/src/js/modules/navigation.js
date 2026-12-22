/**
 * Submenu disclosure buttons for the primary navigation.
 *
 * - Click a toggle to open/close its submenu (siblings close).
 * - Escape closes the nearest open submenu and returns focus to its toggle.
 * - Clicking outside, or tabbing out of the menu, closes everything.
 */

const OPEN_TOGGLE = '.c-nav__toggle[aria-expanded="true"]';

/**
 * @param {HTMLElement} toggle
 * @param {boolean}     expanded
 */
function setExpanded( toggle, expanded ) {
	toggle.setAttribute( 'aria-expanded', String( expanded ) );
}

/**
 * Closes a toggle and every open submenu nested inside its item.
 *
 * @param {HTMLElement} toggle
 */
function closeToggle( toggle ) {
	setExpanded( toggle, false );
	toggle
		.closest( 'li' )
		?.querySelectorAll( OPEN_TOGGLE )
		.forEach( ( nested ) => setExpanded( nested, false ) );
}

/**
 * @param {HTMLElement} nav
 */
function closeAll( nav ) {
	nav.querySelectorAll( OPEN_TOGGLE ).forEach( ( toggle ) =>
		setExpanded( toggle, false )
	);
}

/**
 * Closes the other open submenus at the same level.
 *
 * @param {HTMLElement} toggle
 */
function closeSiblings( toggle ) {
	const list = toggle.closest( 'li' )?.parentElement;

	list?.querySelectorAll( `:scope > li > ${ OPEN_TOGGLE }` ).forEach(
		( other ) => {
			if ( other !== toggle ) {
				closeToggle( other );
			}
		}
	);
}

/**
 * Finds the open toggle that controls the submenu containing `start`.
 *
 * @param {Element}     start
 * @param {HTMLElement} nav
 * @return {HTMLElement|null} Open toggle, if any.
 */
function findOpenToggle( start, nav ) {
	let element = start;

	while ( element && element !== nav ) {
		if ( element.matches( OPEN_TOGGLE ) ) {
			return element;
		}

		if ( element.tagName === 'LI' ) {
			const toggle = element.querySelector( `:scope > ${ OPEN_TOGGLE }` );
			if ( toggle ) {
				return toggle;
			}
		}

		element = element.parentElement;
	}

	return null;
}

export function initNavigation() {
	const nav = document.querySelector( '[data-nav]' );

	if ( ! nav ) {
		return;
	}

	nav.addEventListener( 'click', ( event ) => {
		const toggle = event.target.closest( '.c-nav__toggle' );

		if ( ! toggle || ! nav.contains( toggle ) ) {
			return;
		}

		if ( toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
			closeToggle( toggle );
		} else {
			closeSiblings( toggle );
			setExpanded( toggle, true );
		}
	} );

	nav.addEventListener( 'keydown', ( event ) => {
		if ( event.key !== 'Escape' ) {
			return;
		}

		const toggle = findOpenToggle( event.target, nav );

		if ( toggle ) {
			// Handled here; do not also close the mobile panel.
			event.stopPropagation();
			closeToggle( toggle );
			toggle.focus();
		}
	} );

	// Desktop: hovering another top-level item closes click-opened panels,
	// so two panels are never visible at once.
	const canHover = window.matchMedia(
		'(hover: hover) and (min-width: 1024px)'
	);

	nav.querySelectorAll( '.c-nav__menu > li' ).forEach( ( item ) => {
		item.addEventListener( 'pointerenter', () => {
			if ( ! canHover.matches ) {
				return;
			}

			nav.querySelectorAll( OPEN_TOGGLE ).forEach( ( toggle ) => {
				if ( ! item.contains( toggle ) ) {
					closeToggle( toggle );
				}
			} );
		} );
	} );

	nav.addEventListener( 'focusout', ( event ) => {
		if ( event.relatedTarget && ! nav.contains( event.relatedTarget ) ) {
			closeAll( nav );
		}
	} );

	document.addEventListener( 'click', ( event ) => {
		if ( ! nav.contains( event.target ) ) {
			closeAll( nav );
		}
	} );
}
