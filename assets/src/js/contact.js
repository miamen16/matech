/**
 * Contact page: inquiry form enhancements + click-to-load map.
 *
 * The form submits normally (server-side validation in the matech-core plugin);
 * this script only adds instant field feedback and a sending state.
 */

/**
 * @param {HTMLInputElement|HTMLSelectElement|HTMLTextAreaElement} field
 * @return {boolean} Whether the field is valid.
 */
function checkField( field ) {
	const valid = field.checkValidity();

	field.setAttribute( 'aria-invalid', String( ! valid ) );

	return valid;
}

/**
 * Page caches can serve the form with an expired security token. On first
 * interaction, swap in a fresh nonce + timestamp. If the request fails the
 * server still recovers (it asks the visitor to send again, input kept).
 *
 * @param {HTMLFormElement} form
 */
function refreshToken( form ) {
	const url = form.dataset.tokenUrl;

	if ( ! url || ! window.fetch ) {
		return;
	}

	const refresh = () => {
		window
			.fetch( url, { credentials: 'same-origin', cache: 'no-store' } )
			.then( ( response ) => ( response.ok ? response.json() : null ) )
			.then( ( json ) => {
				if ( ! json || ! json.success ) {
					return;
				}
				const nonce = form.querySelector(
					'[name="matech_inquiry_nonce"]'
				);
				const stamp = form.querySelector( '[name="form_ts"]' );

				if ( nonce && json.data.nonce ) {
					nonce.value = json.data.nonce;
				}
				// Keep the original timestamp unless it is over a day old:
				// it also measures how long the visitor took to fill the form.
				const issued = parseInt( stamp?.value || '0', 10 );
				if (
					stamp &&
					json.data.ts &&
					Date.now() / 1000 - issued > 86400
				) {
					stamp.value = json.data.ts;
				}
			} )
			.catch( () => {} );
	};

	form.addEventListener( 'focusin', refresh, { once: true } );
}

function initInquiryForm() {
	const form = document.querySelector( '[data-inquiry-form]' );

	if ( ! form ) {
		return;
	}

	refreshToken( form );

	const fields = form.querySelectorAll(
		'input[required], select[required], textarea[required], input[type="email"]'
	);

	fields.forEach( ( field ) => {
		field.addEventListener( 'blur', () => {
			if ( field.value !== '' || field.type === 'checkbox' ) {
				checkField( field );
			}
		} );
		field.addEventListener( 'input', () => {
			if ( field.getAttribute( 'aria-invalid' ) === 'true' ) {
				checkField( field );
			}
		} );
	} );

	form.addEventListener( 'submit', ( event ) => {
		const invalid = [ ...fields ].filter(
			( field ) => ! checkField( field )
		);

		if ( invalid.length ) {
			event.preventDefault();
			invalid[ 0 ].focus();
			return;
		}

		const button = form.querySelector( '[data-submit]' );

		if ( button ) {
			button.classList.add( 'is-loading' );
			button.setAttribute( 'aria-disabled', 'true' );
		}
	} );

	// After a redirect, move focus to the status message for screen readers.
	const status = document.querySelector( '[data-form-status]' );

	if ( status ) {
		status.focus( { preventScroll: true } );
	}
}

function initMap() {
	const map = document.querySelector( '[data-map]' );
	const button = map?.querySelector( '[data-map-load]' );

	if ( ! map || ! button ) {
		return;
	}

	button.hidden = false;

	button.addEventListener( 'click', () => {
		const iframe = document.createElement( 'iframe' );

		iframe.src = map.dataset.mapSrc;
		iframe.title = map.dataset.mapTitle || '';
		iframe.loading = 'lazy';
		iframe.referrerPolicy = 'no-referrer-when-downgrade';
		iframe.allowFullscreen = true;
		iframe.className = 'c-map__frame';

		map.classList.add( 'is-loaded' );
		map.appendChild( iframe );
		iframe.focus();
	} );
}

initInquiryForm();
initMap();
