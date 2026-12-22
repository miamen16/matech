import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import {
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	ExternalLink,
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import metadata from '../../../../blocks/cta/block.json';
import { HiddenNotice, HiddenToggle, LinkFields } from '../components';

const data = window.matechCore || {};

function Edit( { attributes, setAttributes } ) {
	const {
		useGlobal,
		eyebrow,
		title,
		text,
		buttonLabel,
		buttonUrl,
		solution,
		showPhone,
		hidden,
	} = attributes;
	const blockProps = useBlockProps( {
		className: `c-cta${ hidden ? ' is-matech-hidden' : '' }`,
	} );
	const global = data.cta || {};

	const shownTitle = useGlobal ? title || global.title : title;
	const shownText = useGlobal ? global.text : text;
	const shownButton =
		( useGlobal ? '' : buttonLabel ) ||
		global.button ||
		__( 'Request a Quote', 'matech-core' );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Call to action', 'matech-core' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Use the texts from MATECH Settings',
							'matech-core'
						) }
						help={ __(
							'On: the same call to action as the rest of the site (edit it once in MATECH Settings). Off: write texts for this page.',
							'matech-core'
						) }
						checked={ useGlobal }
						onChange={ ( value ) =>
							setAttributes( { useGlobal: value } )
						}
					/>
					{ useGlobal && data.settingsUrl && (
						<p>
							<ExternalLink href={ data.settingsUrl }>
								{ __(
									'Edit in MATECH Settings',
									'matech-core'
								) }
							</ExternalLink>
						</p>
					) }
					{ useGlobal && (
						<TextControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __(
								'Title for this page (optional)',
								'matech-core'
							) }
							help={ __(
								'Replaces only the title; the text and button stay from MATECH Settings. Placeholders such as {title} work.',
								'matech-core'
							) }
							value={ title }
							onChange={ ( value ) =>
								setAttributes( { title: value } )
							}
						/>
					) }
					{ ! useGlobal && (
						<LinkFields
							title={ __( 'Button', 'matech-core' ) }
							label={ buttonLabel }
							url={ buttonUrl }
							urlHelp={ __(
								'Leave empty to link to the quote form page.',
								'matech-core'
							) }
							onChange={ ( next ) =>
								setAttributes( {
									buttonLabel: next.label,
									buttonUrl: next.url,
								} )
							}
						/>
					) }
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __(
							'Pre-select in the quote form',
							'matech-core'
						) }
						help={ __(
							'For quote-page links: which inquiry type the form opens with.',
							'matech-core'
						) }
						value={ solution }
						options={ data.solutions || [] }
						onChange={ ( value ) =>
							setAttributes( { solution: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Show the phone button', 'matech-core' ) }
						checked={ showPhone }
						onChange={ ( value ) =>
							setAttributes( { showPhone: value } )
						}
					/>
					<HiddenToggle
						hidden={ hidden }
						onChange={ ( value ) =>
							setAttributes( { hidden: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<section { ...blockProps }>
				<div className="l-container">
					<div className="c-cta__panel u-bg-grid">
						<div className="c-cta__inner">
							<div className="c-cta__content">
								<HiddenNotice hidden={ hidden } />
								<RichText
									tagName="p"
									className="c-cta__eyebrow"
									value={ eyebrow }
									allowedFormats={ [] }
									placeholder={ __(
										'Eyebrow (optional)',
										'matech-core'
									) }
									onChange={ ( value ) =>
										setAttributes( { eyebrow: value } )
									}
								/>
								{ useGlobal ? (
									<>
										<h2 className="c-cta__title">
											{ shownTitle ||
												__(
													'(Title from MATECH Settings)',
													'matech-core'
												) }
										</h2>
										{ shownText && (
											<p className="c-cta__text">
												{ shownText }
											</p>
										) }
									</>
								) : (
									<>
										<RichText
											tagName="h2"
											className="c-cta__title"
											value={ title }
											allowedFormats={ [] }
											placeholder={ __(
												'Title',
												'matech-core'
											) }
											onChange={ ( value ) =>
												setAttributes( {
													title: value,
												} )
											}
										/>
										<RichText
											tagName="p"
											className="c-cta__text"
											value={ text }
											allowedFormats={ [] }
											placeholder={ __(
												'Text',
												'matech-core'
											) }
											onChange={ ( value ) =>
												setAttributes( { text: value } )
											}
										/>
									</>
								) }
							</div>
							<div className="c-cta__action">
								<span className="c-button c-button--accent c-button--large">
									{ shownButton }
								</span>
								{ showPhone && global.phone && (
									<span className="c-button c-button--outline c-button--large">
										{ global.phone }
									</span>
								) }
							</div>
						</div>
					</div>
				</div>
			</section>
		</>
	);
}

registerBlockType( metadata.name, {
	...metadata,
	edit: Edit,
	save: () => null,
} );
