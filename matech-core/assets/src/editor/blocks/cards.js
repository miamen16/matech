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
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	TextareaControl,
	ToggleControl,
} from '@wordpress/components';
import cardsMeta from '../../../../blocks/cards/block.json';
import cardMeta from '../../../../blocks/card/block.json';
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

const VARIANTS = [
	{ value: 'default', label: __( 'Bordered', 'matech-core' ) },
	{ value: 'elevated', label: __( 'Raised (shadow)', 'matech-core' ) },
	{
		value: 'feature',
		label: __( 'Feature (accent top line)', 'matech-core' ),
	},
	{ value: 'dark', label: __( 'Dark (for navy sections)', 'matech-core' ) },
	{
		value: 'capability',
		label: __(
			'Capability panels (navy section, checklist)',
			'matech-core'
		),
	},
	{
		value: 'sector',
		label: __( 'Industry tiles (icon, title, text)', 'matech-core' ),
	},
	{
		value: 'pillar',
		label: __( 'Pillars (large panels with a list)', 'matech-core' ),
	},
	{
		value: 'pillar-dark',
		label: __( 'Pillars on navy (for navy sections)', 'matech-core' ),
	},
	{
		value: 'service',
		label: __( 'Service tiles (for navy sections)', 'matech-core' ),
	},
	{
		value: 'related',
		label: __( 'Compact links (icon, title, text)', 'matech-core' ),
	},
	{
		value: 'info',
		label: __( 'Info card (single, with button)', 'matech-core' ),
	},
];

// Styles with their own grid layout (no column setting).
const OWN_GRID = [ 'capability', 'service', 'info' ];

function gridClass( variant, columns ) {
	switch ( variant ) {
		case 'capability':
			return 'c-capabilities c-block-cards';
		case 'sector':
			return `c-sectors${
				columns === 4 ? ' c-sectors--4' : ''
			} c-block-cards`;
		case 'service':
			return 'c-service-grid c-block-cards';
		case 'related':
			return `c-related-grid${
				columns === 3 ? ' c-related-grid--3' : ''
			} c-block-cards`;
		case 'info':
			return 'c-block-cards c-block-cards--single';
		default:
			return `l-grid l-grid--${ columns } c-block-cards`;
	}
}

function CardsEdit( { attributes, setAttributes } ) {
	const { columns, variant, cardHeadingLevel, numbered, hidden } = attributes;
	const blockProps = useBlockProps( {
		className: hidden ? 'is-matech-hidden' : '',
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: gridClass( variant, columns ) },
		{
			allowedBlocks: [ 'matech/card' ],
			template: [
				[ 'matech/card' ],
				[ 'matech/card' ],
				[ 'matech/card' ],
			],
			orientation: 'horizontal',
			renderAppender: InnerBlocks.ButtonBlockAppender,
		}
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Card grid', 'matech-core' ) }>
					{ ! OWN_GRID.includes( variant ) && (
						<RangeControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Columns (desktop)', 'matech-core' ) }
							help={ __(
								'Tablets show 2 and phones 1.',
								'matech-core'
							) }
							min={ 2 }
							max={ 4 }
							value={ columns }
							onChange={ ( value ) =>
								setAttributes( { columns: value } )
							}
						/>
					) }
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Card style', 'matech-core' ) }
						value={ variant }
						options={ VARIANTS }
						onChange={ ( value ) =>
							setAttributes( { variant: value } )
						}
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Card title level', 'matech-core' ) }
						help={ __(
							'One level below the section title (usually H3).',
							'matech-core'
						) }
						value={ cardHeadingLevel }
						options={ headingOptions() }
						onChange={ ( value ) =>
							setAttributes( {
								cardHeadingLevel: parseInt( value, 10 ),
							} )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Number the cards (01, 02…)',
							'matech-core'
						) }
						checked={ numbered }
						onChange={ ( value ) =>
							setAttributes( { numbered: value } )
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
			<div { ...blockProps }>
				<HiddenNotice hidden={ hidden } />
				<div { ...innerBlocksProps } />
			</div>
		</>
	);
}

function CardEdit( { attributes, setAttributes, context } ) {
	const {
		icon,
		imageId,
		meta,
		title,
		text,
		url,
		linkLabel,
		points,
		rangeStart,
		rangeEnd,
		pointsStyle,
		hidden,
	} = attributes;
	const variant = context[ 'matech/cardVariant' ] || 'default';
	const isCapability = variant === 'capability';
	const isSector = variant === 'sector';
	const isPillar = variant === 'pillar' || variant === 'pillar-dark';
	const hasPoints = isCapability || isPillar;
	const hasRange = isCapability || variant === 'info';
	const isComponentCard = [
		'default',
		'elevated',
		'feature',
		'dark',
	].includes( variant );
	const HeadingTag = `h${ context[ 'matech/cardHeading' ] || 3 }`;

	const ownClass = {
		capability: 'c-capability',
		sector: 'c-sector',
		pillar: 'c-pillar',
		'pillar-dark': 'c-pillar c-pillar--dark',
		service: 'c-service',
		related: 'c-related-link',
		info: 'c-info-card',
	};
	const className =
		ownClass[ variant ] ||
		`c-card c-card--${ variant }${ url ? ' c-card--link' : '' }`;
	const blockProps = useBlockProps( {
		className: `${ className }${ hidden ? ' is-matech-hidden' : '' }`,
	} );

	const titleField = (
		<RichText
			tagName={ HeadingTag }
			className={ `${ className.split( ' ' )[ 0 ] }__title` }
			value={ title }
			allowedFormats={ [] }
			placeholder={ __( 'Card title', 'matech-core' ) }
			onChange={ ( value ) => setAttributes( { title: value } ) }
		/>
	);
	const textField = (
		<RichText
			tagName="p"
			className={ `${ className.split( ' ' )[ 0 ] }__text` }
			value={ text }
			allowedFormats={ [] }
			placeholder={ __( 'Short description', 'matech-core' ) }
			onChange={ ( value ) => setAttributes( { text: value } ) }
		/>
	);
	const pointList = String( points || '' )
		.split( '\n' )
		.map( ( line ) => line.trim() )
		.filter( Boolean );

	let preview;
	if ( isCapability ) {
		preview = (
			<article { ...blockProps }>
				<HiddenNotice hidden={ hidden } />
				<div className="c-capability__head">
					{ icon && (
						<span className="c-capability__icon">
							<Icon name={ icon } />
						</span>
					) }
					<span
						className="c-capability__number"
						aria-hidden="true"
					></span>
				</div>
				{ titleField }
				{ textField }
				{ pointList.length > 0 && (
					<ul className="c-checklist c-checklist--inverse">
						{ pointList.map( ( point, index ) => (
							<li key={ index }>
								<Icon name="check-circle" />
								<span>{ point }</span>
							</li>
						) ) }
					</ul>
				) }
				{ rangeStart && rangeEnd && (
					<div className="c-rack-range">
						<span className="c-rack-range__end">
							{ rangeStart }
						</span>
						<span
							className="c-rack-range__track"
							aria-hidden="true"
						></span>
						<span className="c-rack-range__end">{ rangeEnd }</span>
					</div>
				) }
				{ url && linkLabel && (
					<div className="c-capability__action">
						<span className="c-button c-button--link">
							{ linkLabel }
						</span>
					</div>
				) }
			</article>
		);
	} else if ( isPillar ) {
		preview = (
			<article { ...blockProps }>
				<HiddenNotice hidden={ hidden } />
				<div className="c-pillar__head">
					{ icon && (
						<span className="c-pillar__icon">
							<Icon name={ icon } />
						</span>
					) }
					{ titleField }
				</div>
				{ textField }
				{ pointList.length > 0 && pointsStyle === 'rows' && (
					<dl className="c-pillar__rows">
						{ pointList.map( ( point, index ) => {
							const [ term, ...rest ] = point.split( ':' );
							return (
								<div className="c-pillar__row" key={ index }>
									<dt>{ term.trim() }</dt>
									<dd>{ rest.join( ':' ).trim() }</dd>
								</div>
							);
						} ) }
					</dl>
				) }
				{ pointList.length > 0 && pointsStyle !== 'rows' && (
					<ul className="c-checklist">
						{ pointList.map( ( point, index ) => (
							<li key={ index }>
								<Icon name="check-circle" />
								<span>{ point }</span>
							</li>
						) ) }
					</ul>
				) }
				{ url && linkLabel && (
					<div className="c-pillar__action">
						<span className="c-button c-button--link">
							{ linkLabel }
						</span>
					</div>
				) }
			</article>
		);
	} else if ( variant === 'service' ) {
		preview = (
			<div { ...blockProps }>
				<HiddenNotice hidden={ hidden } />
				{ icon && (
					<span className="c-service__icon">
						<Icon name={ icon } />
					</span>
				) }
				{ titleField }
				{ textField }
			</div>
		);
	} else if ( variant === 'related' ) {
		preview = (
			<div { ...blockProps }>
				<HiddenNotice hidden={ hidden } />
				{ icon && (
					<span className="c-related-link__icon">
						<Icon name={ icon } />
					</span>
				) }
				<span className="c-related-link__text">
					<RichText
						tagName="span"
						className="c-related-link__title"
						value={ title }
						allowedFormats={ [] }
						placeholder={ __( 'Link title', 'matech-core' ) }
						onChange={ ( value ) =>
							setAttributes( { title: value } )
						}
					/>
					<RichText
						tagName="span"
						className="c-related-link__meta"
						value={ text }
						allowedFormats={ [] }
						placeholder={ __( 'Short description', 'matech-core' ) }
						onChange={ ( value ) =>
							setAttributes( { text: value } )
						}
					/>
				</span>
				<Icon name="arrow-right" />
			</div>
		);
	} else if ( variant === 'info' ) {
		preview = (
			<div { ...blockProps }>
				<HiddenNotice hidden={ hidden } />
				{ icon && (
					<span className="c-info-card__icon">
						<Icon name={ icon } />
					</span>
				) }
				{ meta && <p className="c-info-card__eyebrow">{ meta }</p> }
				<RichText
					tagName="p"
					className="c-info-card__title"
					value={ title }
					allowedFormats={ [] }
					placeholder={ __( 'Card title', 'matech-core' ) }
					onChange={ ( value ) => setAttributes( { title: value } ) }
				/>
				{ textField }
				{ rangeStart && rangeEnd && (
					<div className="c-rack-range">
						<span className="c-rack-range__end">
							{ rangeStart }
						</span>
						<span
							className="c-rack-range__track"
							aria-hidden="true"
						></span>
						<span className="c-rack-range__end">{ rangeEnd }</span>
					</div>
				) }
				{ url && linkLabel && (
					<span className="c-button c-button--primary c-button--block">
						{ linkLabel }
					</span>
				) }
			</div>
		);
	} else if ( isSector ) {
		preview = (
			<div { ...blockProps }>
				<HiddenNotice hidden={ hidden } />
				{ icon && (
					<span className="c-sector__icon">
						<Icon name={ icon } />
					</span>
				) }
				{ titleField }
				{ textField }
			</div>
		);
	} else {
		preview = (
			<article { ...blockProps }>
				{ !! imageId && (
					<div className="c-card__media">
						<MediaImage
							id={ imageId }
							className="c-card__image"
							size="medium_large"
						/>
					</div>
				) }
				<div className="c-card__body">
					<HiddenNotice hidden={ hidden } />
					{ icon && ! imageId && (
						<div className="c-card__top">
							<span className="c-card__icon">
								<Icon name={ icon } />
							</span>
						</div>
					) }
					{ meta && <p className="c-card__meta">{ meta }</p> }
					{ titleField }
					{ textField }
					{ url && linkLabel && (
						<span className="c-card__cta">{ linkLabel }</span>
					) }
				</div>
			</article>
		);
	}

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Card', 'matech-core' ) }>
					<IconPicker
						value={ icon }
						onChange={ ( value ) =>
							setAttributes( { icon: value } )
						}
					/>
					{ ( isComponentCard || variant === 'info' ) && (
						<>
							{ isComponentCard && (
								<ImageControl
									label={ __(
										'Image (optional)',
										'matech-core'
									) }
									help={ __(
										'Shown at the top of the card instead of an icon.',
										'matech-core'
									) }
									id={ imageId }
									onChange={ ( id ) =>
										setAttributes( { imageId: id } )
									}
								/>
							) }
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __(
									'Small label above the title (optional)',
									'matech-core'
								) }
								value={ meta }
								onChange={ ( value ) =>
									setAttributes( { meta: value } )
								}
							/>
						</>
					) }
					{ isPillar && (
						<SelectControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'List style', 'matech-core' ) }
							value={ pointsStyle }
							options={ [
								{
									value: 'checklist',
									label: __( 'Checklist', 'matech-core' ),
								},
								{
									value: 'rows',
									label: __(
										'Rows (Label: text per line)',
										'matech-core'
									),
								},
							] }
							onChange={ ( value ) =>
								setAttributes( { pointsStyle: value } )
							}
						/>
					) }
					{ hasPoints && (
						<TextareaControl
							__nextHasNoMarginBottom
							label={ __(
								'List (one point per line)',
								'matech-core'
							) }
							value={ points }
							onChange={ ( value ) =>
								setAttributes( { points: value } )
							}
						/>
					) }
					{ hasRange && (
						<>
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __(
									'Range bar: from (optional)',
									'matech-core'
								) }
								help={ __(
									'E.g. "6U". The bar shows when both ends are filled.',
									'matech-core'
								) }
								value={ rangeStart }
								onChange={ ( value ) =>
									setAttributes( { rangeStart: value } )
								}
							/>
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __(
									'Range bar: to (optional)',
									'matech-core'
								) }
								value={ rangeEnd }
								onChange={ ( value ) =>
									setAttributes( { rangeEnd: value } )
								}
							/>
						</>
					) }
					<LinkFields
						title={ __( 'Link (optional)', 'matech-core' ) }
						label={ linkLabel }
						url={ url }
						urlHelp={
							isCapability
								? __(
										'Shown as a text link at the bottom of the panel (needs a label).',
										'matech-core'
									)
								: __(
										'With a link, the card is clickable. The label is shown at the bottom, e.g. "Explore".',
										'matech-core'
									)
						}
						onChange={ ( next ) =>
							setAttributes( {
								linkLabel: next.label,
								url: next.url,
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
			{ preview }
		</>
	);
}

registerBlockType( cardsMeta.name, {
	...cardsMeta,
	edit: CardsEdit,
	save: () => <InnerBlocks.Content />,
} );
registerBlockType( cardMeta.name, {
	...cardMeta,
	edit: CardEdit,
	save: () => null,
} );
