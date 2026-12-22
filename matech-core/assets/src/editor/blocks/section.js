import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import {
	InnerBlocks,
	InspectorControls,
	RichText,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import metadata from '../../../../blocks/section/block.json';
import {
	HiddenNotice,
	HiddenToggle,
	ImageControl,
	LinkFields,
	headingOptions,
} from '../components';
import { HIGHLIGHT } from '../format-highlight';

const BACKGROUNDS = {
	default: '',
	muted: 'l-section--subtle',
	dark: 'l-section--dark',
	deep: 'l-section--deep',
};

function Edit( { attributes, setAttributes } ) {
	const {
		eyebrow,
		title,
		intro,
		headingLevel,
		headingSize,
		headingAlign,
		background,
		spacing,
		backgroundImageId,
		actionLabel,
		actionUrl,
		decoration,
		hidden,
	} = attributes;
	const className = [
		'l-section',
		'c-block-section',
		BACKGROUNDS[ background ],
		spacing === 'small' ? 'l-section--sm' : '',
		spacing === 'tight' ? 'l-section--tight' : '',
		spacing === 'none' ? 'c-block-section--flush' : '',
		decoration ? 'c-block-section--pattern u-bg-grid' : '',
		hidden ? 'is-matech-hidden' : '',
	]
		.filter( Boolean )
		.join( ' ' );

	const blockProps = useBlockProps( { className } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'c-block-section__body' },
		{
			templateLock: false,
			renderAppender: InnerBlocks.ButtonBlockAppender,
			template: [ [ 'core/paragraph' ] ],
		}
	);
	const HeadingTag = `h${ headingLevel }`;

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Section', 'matech-core' ) }>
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
							{
								value: 'deep',
								label: __( 'Deep navy', 'matech-core' ),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { background: value } )
						}
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Spacing', 'matech-core' ) }
						value={ spacing }
						options={ [
							{
								value: 'default',
								label: __( 'Normal', 'matech-core' ),
							},
							{
								value: 'small',
								label: __( 'Small', 'matech-core' ),
							},
							{
								value: 'tight',
								label: __( 'Compact', 'matech-core' ),
							},
							{
								value: 'none',
								label: __(
									'None (joins the next section)',
									'matech-core'
								),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { spacing: value } )
						}
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Heading alignment', 'matech-core' ) }
						value={ headingAlign }
						options={ [
							{
								value: 'start',
								label: __( 'Left', 'matech-core' ),
							},
							{
								value: 'center',
								label: __( 'Centered', 'matech-core' ),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { headingAlign: value } )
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
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Title size', 'matech-core' ) }
						value={ headingSize }
						options={ [
							{
								value: 'default',
								label: __( 'Large', 'matech-core' ),
							},
							{
								value: 'small',
								label: __(
									'Small label (e.g. "Explore further")',
									'matech-core'
								),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { headingSize: value } )
						}
					/>
					<ImageControl
						label={ __(
							'Background image (optional)',
							'matech-core'
						) }
						help={ __(
							'Shown behind the section with a dark overlay. Use with a navy background.',
							'matech-core'
						) }
						id={ backgroundImageId }
						onChange={ ( id ) =>
							setAttributes( { backgroundImageId: id } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Decorative network pattern',
							'matech-core'
						) }
						help={ __(
							'Subtle grid and lines behind the content. Best on navy backgrounds.',
							'matech-core'
						) }
						checked={ !! decoration }
						onChange={ ( value ) =>
							setAttributes( { decoration: value } )
						}
					/>
					<HiddenToggle
						hidden={ hidden }
						onChange={ ( value ) =>
							setAttributes( { hidden: value } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Heading link (optional)', 'matech-core' ) }
					initialOpen={ false }
				>
					<LinkFields
						label={ actionLabel }
						url={ actionUrl }
						urlHelp={ __(
							'Shown next to the title, e.g. "View all solutions". Not shown with centered headings.',
							'matech-core'
						) }
						onChange={ ( next ) =>
							setAttributes( {
								actionLabel: next.label,
								actionUrl: next.url,
							} )
						}
					/>
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<div className="l-container">
					<HiddenNotice hidden={ hidden } />
					<header
						className={ `c-section-heading c-section-heading--${ headingAlign }` }
					>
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
								allowedFormats={ [
									HIGHLIGHT,
									'core/bold',
									'core/italic',
								] }
								placeholder={ __(
									'Section title (optional)',
									'matech-core'
								) }
								onChange={ ( value ) =>
									setAttributes( { title: value } )
								}
							/>
							<RichText
								tagName="p"
								className="c-section-heading__intro"
								value={ intro }
								allowedFormats={ [
									'core/bold',
									'core/italic',
									'core/link',
								] }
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
			</section>
		</>
	);
}

registerBlockType( metadata.name, {
	...metadata,
	edit: Edit,
	save: () => <InnerBlocks.Content />,
} );
