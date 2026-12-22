import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import {
	InnerBlocks,
	InspectorControls,
	RichText,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import metadata from '../../../../blocks/hero/block.json';
import {
	HiddenNotice,
	HiddenToggle,
	Icon,
	IconPicker,
	ImageControl,
	LinkFields,
	MediaImage,
	headingOptions,
} from '../components';
import { HIGHLIGHT } from '../format-highlight';

const data = window.matechCore || {};

function Badges( { badges, onChange } ) {
	const update = ( index, patch ) =>
		onChange(
			badges.map( ( badge, i ) =>
				i === index ? { ...badge, ...patch } : badge
			)
		);

	return (
		<>
			{ badges.map( ( badge, index ) => (
				<div className="matech-repeater-item" key={ index }>
					<p className="matech-repeater-item__title">
						{ index === 0
							? __( 'Top badge', 'matech-core' )
							: __( 'Bottom badge', 'matech-core' ) }
					</p>
					<IconPicker
						value={ badge.icon || '' }
						onChange={ ( icon ) => update( index, { icon } ) }
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Title', 'matech-core' ) }
						value={ badge.title || '' }
						onChange={ ( title ) => update( index, { title } ) }
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Text', 'matech-core' ) }
						value={ badge.text || '' }
						onChange={ ( text ) => update( index, { text } ) }
					/>
					<Button
						variant="link"
						isDestructive
						onClick={ () =>
							onChange( badges.filter( ( _, i ) => i !== index ) )
						}
					>
						{ __( 'Remove badge', 'matech-core' ) }
					</Button>
				</div>
			) ) }
			{ badges.length < 2 && (
				<Button
					variant="secondary"
					onClick={ () =>
						onChange( [
							...badges,
							{ icon: '', title: '', text: '' },
						] )
					}
				>
					{ __( 'Add badge', 'matech-core' ) }
				</Button>
			) }
		</>
	);
}

function Edit( { attributes, setAttributes } ) {
	const {
		eyebrow,
		title,
		text,
		headingLevel,
		primaryLabel,
		primaryUrl,
		primaryQuote,
		secondaryLabel,
		secondaryUrl,
		visual,
		imageId,
		badges,
		hidden,
	} = attributes;
	const blockProps = useBlockProps( {
		className: `c-home-hero c-block-hero u-bg-grid${ hidden ? ' is-matech-hidden' : '' }`,
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'l-container c-block-hero__stats' },
		{
			allowedBlocks: [ 'matech/stats' ],
			templateLock: false,
			renderAppender: false,
		}
	);
	const HeadingTag = `h${ headingLevel }`;
	const primary =
		primaryLabel ||
		data.cta?.button ||
		__( 'Request a Quote', 'matech-core' );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Buttons', 'matech-core' ) }>
					<LinkFields
						title={ __( 'Main button (gold)', 'matech-core' ) }
						label={ primaryLabel }
						url={ primaryUrl }
						urlHelp={
							primaryQuote
								? __(
										'Leave empty: links to the quote form page from MATECH Settings.',
										'matech-core'
									)
								: ''
						}
						onChange={ ( next ) =>
							setAttributes( {
								primaryLabel: next.label,
								primaryUrl: next.url,
							} )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Use the quote page when the link is empty',
							'matech-core'
						) }
						checked={ primaryQuote }
						onChange={ ( value ) =>
							setAttributes( { primaryQuote: value } )
						}
					/>
					<LinkFields
						title={ __( 'Second button (outline)', 'matech-core' ) }
						label={ secondaryLabel }
						url={ secondaryUrl }
						urlHelp={ __(
							'Leave the label empty to hide this button.',
							'matech-core'
						) }
						onChange={ ( next ) =>
							setAttributes( {
								secondaryLabel: next.label,
								secondaryUrl: next.url,
							} )
						}
					/>
				</PanelBody>
				<PanelBody title={ __( 'Visual', 'matech-core' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Right-hand side', 'matech-core' ) }
						value={ visual }
						options={ [
							{
								value: 'illustration',
								label: __(
									'Network rack illustration',
									'matech-core'
								),
							},
							{
								value: 'image',
								label: __( 'Image', 'matech-core' ),
							},
							{
								value: 'none',
								label: __(
									'Nothing (text only)',
									'matech-core'
								),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { visual: value } )
						}
					/>
					{ visual === 'image' && (
						<ImageControl
							label={ __( 'Hero image', 'matech-core' ) }
							help={ __(
								'At least 1200 px wide.',
								'matech-core'
							) }
							id={ imageId }
							onChange={ ( id ) =>
								setAttributes( { imageId: id } )
							}
						/>
					) }
				</PanelBody>
				<PanelBody
					title={ __( 'Floating badges', 'matech-core' ) }
					initialOpen={ false }
				>
					<Badges
						badges={ badges }
						onChange={ ( value ) =>
							setAttributes( { badges: value } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Settings', 'matech-core' ) }
					initialOpen={ false }
				>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Title level', 'matech-core' ) }
						help={ __(
							'Use H1 when this hero opens the page.',
							'matech-core'
						) }
						value={ headingLevel }
						options={ headingOptions( true ) }
						onChange={ ( value ) =>
							setAttributes( {
								headingLevel: parseInt( value, 10 ),
							} )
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
				<div className="l-container c-home-hero__inner">
					<div className="c-home-hero__content">
						<HiddenNotice hidden={ hidden } />
						<p className="c-home-hero__eyebrow">
							<span
								className="c-home-hero__signal"
								aria-hidden="true"
							></span>
							<RichText
								tagName="span"
								value={ eyebrow }
								allowedFormats={ [] }
								placeholder={ __( 'Eyebrow', 'matech-core' ) }
								onChange={ ( value ) =>
									setAttributes( { eyebrow: value } )
								}
							/>
						</p>
						<RichText
							tagName={ HeadingTag }
							className="c-home-hero__title"
							value={ title }
							allowedFormats={ [ HIGHLIGHT ] }
							placeholder={ __(
								'Hero title — select words and use "Highlight" for gold',
								'matech-core'
							) }
							onChange={ ( value ) =>
								setAttributes( { title: value } )
							}
						/>
						<RichText
							tagName="p"
							className="c-home-hero__text"
							value={ text }
							allowedFormats={ [ 'core/bold', 'core/italic' ] }
							placeholder={ __(
								'Short introduction',
								'matech-core'
							) }
							onChange={ ( value ) =>
								setAttributes( { text: value } )
							}
						/>
						<div className="c-home-hero__actions">
							<span className="c-button c-button--accent c-button--large">
								{ primary }
							</span>
							{ secondaryLabel && (
								<span className="c-button c-button--outline c-button--large">
									{ secondaryLabel }
								</span>
							) }
						</div>
					</div>
					<div className="c-home-hero__visual c-block-hero__visual">
						{ visual === 'illustration' && (
							<div className="c-block-hero__placeholder">
								{ __(
									'Network rack illustration',
									'matech-core'
								) }
							</div>
						) }
						{ visual === 'image' && ! imageId && (
							<div className="c-block-hero__placeholder">
								{ __(
									'Select an image in the block settings',
									'matech-core'
								) }
							</div>
						) }
						{ visual === 'image' && !! imageId && (
							<div className="c-home-hero__photo">
								<MediaImage
									id={ imageId }
									className="c-home-hero__image"
								/>
							</div>
						) }
						{ badges.map( ( badge, index ) => (
							<div
								key={ index }
								className={ `c-float-card c-float-card--${ index === 0 ? 'top' : 'bottom' }` }
							>
								<span className="c-float-card__icon">
									<Icon name={ badge.icon } />
								</span>
								<span className="c-float-card__text">
									<strong>{ badge.title }</strong>
									<span>{ badge.text }</span>
								</span>
							</div>
						) ) }
					</div>
				</div>
				<div { ...innerBlocksProps } />
				<div className="l-container c-block-hero__add">
					<InnerBlocks.ButtonBlockAppender />
				</div>
			</section>
		</>
	);
}

registerBlockType( metadata.name, {
	...metadata,
	edit: Edit,
	save: () => <InnerBlocks.Content />,
} );
