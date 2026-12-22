/**
 * "Highlight" text format: wraps selected words in the gold highlight used
 * in MATECH titles (<span class="t-highlight">).
 */
import { __ } from '@wordpress/i18n';
import { registerFormatType, toggleFormat } from '@wordpress/rich-text';
import { RichTextToolbarButton } from '@wordpress/block-editor';

const NAME = 'matech/highlight';

registerFormatType( NAME, {
	title: __( 'Highlight', 'matech-core' ),
	tagName: 'span',
	className: 't-highlight',
	edit( { isActive, value, onChange } ) {
		return (
			<RichTextToolbarButton
				icon="admin-customizer"
				title={ __( 'Highlight', 'matech-core' ) }
				isActive={ isActive }
				onClick={ () =>
					onChange( toggleFormat( value, { type: NAME } ) )
				}
			/>
		);
	},
} );

export const HIGHLIGHT = NAME;
