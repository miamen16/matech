/**
 * Mobile off-canvas navigation (below the lg breakpoint).
 *
 * - The toggle button controls the panel via aria-expanded.
 * - While open: page scroll is locked, Tab cycles between the toggle and
 *   the menu, Escape closes and returns focus to the toggle.
 * - Resizing to desktop closes the panel.
 */

// Keep in sync with $breakpoints.lg in scss/settings/_breakpoints.scss.
const DESKTOP_QUERY = window.matchMedia( '(min-width: 1024px)' );

const FOCUSABLE = 'a[href], button:not([disabled]), input, select, textarea';

/**
 * @param {Element} element
 * @return {boolean} Whether the element is rendered.
 */
function isVisible( element ) {
	return element.getClientRects().length > 0;
}

export function initMobileNav() {
	const toggle = document.querySelector( '[data-menu-toggle]' );
	const nav = toggle
		? document.getElementById( toggle.getAttribute( 'aria-controls' ) )
		: null;

	if ( ! toggle || ! nav ) {
		return;
	}

	const label = toggle.querySelector( '[data-menu-toggle-label]' );
	const i18n = window.matechTheme?.i18n ?? {};

	const isOpen = () => toggle.getAttribute( 'aria-expanded' ) === 'true';

	const setOpen = ( open, { restoreFocus = true } = {} ) => {
		toggle.setAttribute( 'aria-expanded', String( open ) );
		nav.classList.toggle( 'is-open', open );
		document.body.classList.toggle( 'has-nav-open', open );

		if ( label ) {
			label.textContent = open
				? ( i18n.closeMenu ?? 'Close menu' )
				: ( i18n.openMenu ?? 'Open menu' );
		}

		if ( ! open && restoreFocus ) {
			toggle.focus();
		}
	};

	const trapFocus = ( event ) => {
		const items = [ toggle, ...nav.querySelectorAll( FOCUSABLE ) ].filter(
			isVisible
		);
		const first = items[ 0 ];
		const last = items[ items.length - 1 ];
		const active = toggle.ownerDocument.activeElement;

		if ( event.shiftKey && active === first ) {
			event.preventDefault();
			last.focus();
		} else if ( ! event.shiftKey && active === last ) {
			event.preventDefault();
			first.focus();
		}
	};

	toggle.addEventListener( 'click', () => setOpen( ! isOpen() ) );

	document.addEventListener( 'keydown', ( event ) => {
		if ( ! isOpen() ) {
			return;
		}

		if ( event.key === 'Escape' ) {
			setOpen( false );
		} else if ( event.key === 'Tab' ) {
			trapFocus( event );
		}
	} );

	// Same-page anchor links: close the panel so the target is visible.
	nav.addEventListener( 'click', ( event ) => {
		const link = event.target.closest( 'a[href*="#"]' );

		if ( link && isOpen() && link.pathname === window.location.pathname ) {
			setOpen( false, { restoreFocus: false } );
		}
	} );

	DESKTOP_QUERY.addEventListener( 'change', ( event ) => {
		if ( event.matches && isOpen() ) {
			setOpen( false, { restoreFocus: false } );
		}
	} );
}
