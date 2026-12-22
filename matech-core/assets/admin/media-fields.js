/**
 * Media pickers for MATECH Core fields (image, gallery, PDF file).
 * Uses the WordPress media modal (wp.media); stores attachment IDs in a
 * hidden input; the server validates them again on save.
 */
/* global wp, matechCoreMedia */
( function () {
	'use strict';

	const i18n = window.matechCoreMedia || {};

	function render( field, attachments ) {
		const type = field.dataset.matechMedia;
		const input = field.querySelector( 'input[type="hidden"]' );
		const preview = field.querySelector( '.matech-media__preview' );
		const clear = field.querySelector( '.matech-media__clear' );

		input.value = attachments.map( ( a ) => a.id ).join( ',' );
		preview.textContent = '';

		attachments.forEach( ( a ) => {
			const li = document.createElement( 'li' );

			if ( type === 'file' ) {
				li.className = 'matech-media__file';
				li.textContent = a.filename || a.title || String( a.id );
			} else {
				const img = document.createElement( 'img' );
				const sizes = a.sizes || {};
				img.src = ( sizes.thumbnail || sizes.full || {} ).url || a.url;
				img.alt = '';
				li.appendChild( img );
			}

			preview.appendChild( li );
		} );

		clear.hidden = attachments.length === 0;
	}

	function open( field ) {
		const type = field.dataset.matechMedia;
		const frame = wp.media( {
			title:
				type === 'file'
					? i18n.choosePdf
					: type === 'gallery'
					? i18n.chooseImages
					: i18n.chooseImage,
			button: { text: i18n.useSelection },
			multiple: type === 'gallery' ? 'add' : false,
			library: { type: type === 'file' ? 'application/pdf' : 'image' },
		} );

		frame.on( 'select', () => {
			render(
				field,
				frame
					.state()
					.get( 'selection' )
					.map( ( model ) => model.toJSON() )
			);
		} );

		frame.open();
	}

	document.addEventListener( 'click', ( event ) => {
		const field = event.target.closest( '[data-matech-media]' );

		if ( ! field ) {
			return;
		}

		if ( event.target.closest( '.matech-media__select' ) ) {
			event.preventDefault();
			open( field );
		} else if ( event.target.closest( '.matech-media__clear' ) ) {
			event.preventDefault();
			render( field, [] );
		}
	} );
} )();
