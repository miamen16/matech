import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import {
	InnerBlocks,
	InspectorControls,
	MediaPlaceholder,
	RichText,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import metadata from '../../../../blocks/media-text/block.json';
import {
	HiddenNotice,
	HiddenToggle,
	ImageControl,
	MediaImage,
	headingOptions,
} from '../components';
import { HIGHLIGHT } from '../format-highlight';

const ALLOWED = [
	'core/paragraph',
	'core/list',
	'core/heading',
	'core/quote',
	'core/buttons',
	'matech/stats',
	'core/details',
];

function Edit( { attributes, setAttributes } ) {
	const {
		eyebrow,
		title,
		intro,
		headingLevel,
		imageId,
		imagePosition,
		background,
		media,
		teamEquipment,
		hidden,
	} = attributes;
	const bg = {
		default: '',
		muted: 'l-section--subtle',
		dark: 'l-section--dark',
	}[ background ];
	const blockProps = useBlockProps( {
		className: [
			'l-section',
			'c-media-text',
			bg,
			hidden ? 'is-matech-hidden' : '',
		]
			.filter( Boolean )
			.join( ' ' ),
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'c-media-text__body' },
		{
			allowedBlocks: ALLOWED,
			template: [
				[
					'core/paragraph',
					{
						placeholder: __(
							'Text, lists, quotes or buttons…',
							'matech-core'
						),
					},
				],
			],
			renderAppender: InnerBlocks.ButtonBlockAppender,
		}
	);
	const HeadingTag = `h${ headingLevel }`;

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Image & text', 'matech-core' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Media side shows', 'matech-core' ) }
						value={ media }
						options={ [
							{
								value: 'image',
								label: __( 'An image', 'matech-core' ),
							},
							{
								value: 'team',
								label: __(
									'Team & equipment card (Company facts)',
									'matech-core'
								),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { media: value } )
						}
					/>
					{ media === 'team' && (
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Show the equipment list on the card',
								'matech-core'
							) }
							checked={ teamEquipment }
							onChange={ ( value ) =>
								setAttributes( { teamEquipment: value } )
							}
						/>
					) }
					{ media !== 'team' && (
						<ImageControl
							label={ __( 'Image', 'matech-core' ) }
							id={ imageId }
							onChange={ ( id ) =>
								setAttributes( { imageId: id } )
							}
						/>
					) }
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __(
							'Image position (desktop)',
							'matech-core'
						) }
						value={ imagePosition }
						options={ [
							{
								value: 'right',
								label: __( 'Right', 'matech-core' ),
							},
							{
								value: 'left',
								label: __( 'Left', 'matech-core' ),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { imagePosition: value } )
						}
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Background', 'matech-core' ) }
						value={ background }
						options={ [
							{
								value: 'default',
								label: __( 'White', 'matech-core' ),
							},
							{
								value: 'muted',
								label: __( 'Light grey-blue', 'matech-core' ),
							},
							{
								value: 'dark',
								label: __( 'Navy', 'matech-core' ),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { background: value } )
						}
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Title level', 'matech-core' ) }
						value={ headingLevel }
						options={ headingOptions() }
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
				<div
					className={ `l-container l-split c-media-text__inner c-media-text--image-${ imagePosition }` }
				>
					<div className="c-media-text__content">
						<HiddenNotice hidden={ hidden } />
						<header className="c-section-heading c-section-heading--start">
							<div className="c-section-heading__text">
								<RichText
									tagName="p"
									className="c-section-heading__eyebrow"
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
								<RichText
									tagName={ HeadingTag }
									className="c-section-heading__title"
									value={ title }
									allowedFormats={ [ HIGHLIGHT ] }
									placeholder={ __( 'Title', 'matech-core' ) }
									onChange={ ( value ) =>
										setAttributes( { title: value } )
									}
								/>
								<RichText
									tagName="p"
									className="c-section-heading__intro"
									value={ intro }
									allowedFormats={ [] }
									placeholder={ __(
										'Introduction (optional)',
										'matech-core'
									) }
									onChange={ ( value ) =>
										setAttributes( { intro: value } )
									}
								/>
							</div>
						</header>
						<div { ...innerBlocksProps } />
					</div>
					{ media === 'team' ? (
						<div className="matech-team-placeholder">
							{ __(
								'Team & equipment card — team numbers and equipment from MATECH Settings → Team & clients.',
								'matech-core'
							) }
						</div>
					) : (
						<div className="c-media-text__media">
							{ imageId ? (
								<MediaImage
									id={ imageId }
									className="c-media-text__image"
								/>
							) : (
								<MediaPlaceholder
									icon="format-image"
									labels={ {
										title: __( 'Image', 'matech-core' ),
									} }
									accept="image/*"
									allowedTypes={ [ 'image' ] }
									onSelect={ ( item ) =>
										setAttributes( {
											imageId: item?.id || 0,
										} )
									}
								/>
							) }
						</div>
					) }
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
