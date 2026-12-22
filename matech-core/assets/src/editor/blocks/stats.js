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
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import statsMeta from '../../../../blocks/stats/block.json';
import statMeta from '../../../../blocks/stat/block.json';
import { HiddenNotice, HiddenToggle } from '../components';

function StatsEdit( { attributes, setAttributes, context } ) {
	const { columns, animate, hidden } = attributes;
	const inHero = !! context[ 'matech/inHero' ];
	const blockProps = useBlockProps( {
		className: hidden ? 'is-matech-hidden' : '',
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{
			className: inHero
				? 'c-home-hero__stats'
				: `l-grid l-grid--${ columns } c-block-stats`,
		},
		{
			allowedBlocks: [ 'matech/stat' ],
			template: [
				[ 'matech/stat' ],
				[ 'matech/stat' ],
				[ 'matech/stat' ],
			],
			orientation: 'horizontal',
			renderAppender: InnerBlocks.ButtonBlockAppender,
		}
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Statistics', 'matech-core' ) }>
					{ ! inHero && (
						<RangeControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Columns (desktop)', 'matech-core' ) }
							min={ 2 }
							max={ 4 }
							value={ columns }
							onChange={ ( value ) =>
								setAttributes( { columns: value } )
							}
						/>
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Count up when visible', 'matech-core' ) }
						help={ __(
							'Whole numbers up to 999 count up; others are shown as typed. Visitors who prefer reduced motion see the final number.',
							'matech-core'
						) }
						checked={ animate }
						onChange={ ( value ) =>
							setAttributes( { animate: value } )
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

function StatEdit( { attributes, setAttributes, context } ) {
	const { value, prefix, suffix, label } = attributes;
	const inHero = !! context[ 'matech/inHero' ];
	const blockProps = useBlockProps( {
		className: inHero ? 'c-home-hero__stat' : 'c-stat',
	} );

	const settings = (
		<InspectorControls>
			<PanelBody title={ __( 'Statistic', 'matech-core' ) }>
				<TextControl
					__nextHasNoMarginBottom
					__next40pxDefaultSize
					label={ __( 'Prefix (optional)', 'matech-core' ) }
					value={ prefix }
					onChange={ ( next ) => setAttributes( { prefix: next } ) }
				/>
				<TextControl
					__nextHasNoMarginBottom
					__next40pxDefaultSize
					label={ __( 'Suffix (optional)', 'matech-core' ) }
					help={ __( 'E.g. "+" or "%".', 'matech-core' ) }
					value={ suffix }
					onChange={ ( next ) => setAttributes( { suffix: next } ) }
				/>
			</PanelBody>
		</InspectorControls>
	);

	const valueField = (
		<RichText
			tagName="span"
			value={ value }
			allowedFormats={ [] }
			placeholder={ __( 'Number', 'matech-core' ) }
			onChange={ ( next ) => setAttributes( { value: next } ) }
		/>
	);
	const labelField = (
		<RichText
			tagName={ inHero ? 'span' : 'p' }
			className={ inHero ? '' : 'c-stat__label' }
			value={ label }
			allowedFormats={ [] }
			placeholder={ __( 'Label', 'matech-core' ) }
			onChange={ ( next ) => setAttributes( { label: next } ) }
		/>
	);

	if ( inHero ) {
		return (
			<>
				{ settings }
				<div { ...blockProps }>
					<div className="c-home-hero__stat-label">
						{ labelField }
					</div>
					<div className="c-home-hero__stat-value">
						{ prefix }
						{ valueField }
						{ suffix }
					</div>
				</div>
			</>
		);
	}

	return (
		<>
			{ settings }
			<div { ...blockProps }>
				<p className="c-stat__value">
					{ prefix }
					{ valueField }
					{ suffix }
				</p>
				{ labelField }
			</div>
		</>
	);
}

registerBlockType( statsMeta.name, {
	...statsMeta,
	edit: StatsEdit,
	save: () => <InnerBlocks.Content />,
} );
registerBlockType( statMeta.name, {
	...statMeta,
	edit: StatEdit,
	save: () => null,
} );
