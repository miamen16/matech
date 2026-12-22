/**
 * Dynamic blocks: Solution domains, Partner logos, Projects, Product
 * showcase. Content comes from WordPress; the editor shows a live preview
 * (server-rendered with the theme templates) and the options.
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	Button,
	CheckboxControl,
	ExternalLink,
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	TextareaControl,
	ToggleControl,
} from '@wordpress/components';
import solutionsMeta from '../../../../blocks/solutions/block.json';
import partnersMeta from '../../../../blocks/partners/block.json';
import projectsMeta from '../../../../blocks/projects/block.json';
import productsMeta from '../../../../blocks/products/block.json';
import {
	HiddenNotice,
	HiddenToggle,
	LinkFields,
	LivePreview,
	usePostOptions,
	useTermOptions,
} from '../components';

const adminUrl = ( path ) =>
	( window.matechCore?.adminUrl || '/wp-admin/' ) + path;

function Wrapper( { name, attributes, children } ) {
	const blockProps = useBlockProps( {
		className: attributes.hidden ? 'is-matech-hidden' : '',
	} );
	return (
		<>
			{ children }
			<div { ...blockProps }>
				<HiddenNotice hidden={ attributes.hidden } />
				<LivePreview block={ name } attributes={ attributes } />
			</div>
		</>
	);
}

// ── Solution domains ──────────────────────────────────────────────────────
function SolutionsEdit( { name, attributes, setAttributes } ) {
	const {
		showIntro,
		introLabel,
		introText,
		introLinks,
		cardLinkLabel,
		limit,
		hidden,
		layout,
		excludeCurrent,
		quoteLinkLabel,
		textSource,
	} = attributes;
	const links = [ 0, 1 ].map(
		( i ) => introLinks[ i ] || { label: '', url: '' }
	);
	const setLink = ( index, value ) =>
		setAttributes( {
			introLinks: links
				.map( ( link, i ) => ( i === index ? value : link ) )
				.filter( ( link ) => link.label || link.url ),
		} );

	return (
		<Wrapper name={ name } attributes={ attributes }>
			<InspectorControls>
				<PanelBody title={ __( 'Solution domains', 'matech-core' ) }>
					<p>
						{ __(
							'Shows the published pages that use the "Solution Domain" template, in page order. Edit the cards in each domain page (title, Core focus, Card icon).',
							'matech-core'
						) }
					</p>
					<p>
						<ExternalLink
							href={ adminUrl( 'edit.php?post_type=page' ) }
						>
							{ __( 'Manage pages', 'matech-core' ) }
						</ExternalLink>
					</p>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Layout', 'matech-core' ) }
						value={ layout }
						options={ [
							{
								value: 'cards',
								label: __( 'Cards (grid)', 'matech-core' ),
							},
							{
								value: 'rows',
								label: __(
									'Rows with components',
									'matech-core'
								),
							},
							{
								value: 'links',
								label: __( 'Compact links', 'matech-core' ),
							},
							{
								value: 'categories',
								label: __(
									'Product categories',
									'matech-core'
								),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { layout: value } )
						}
					/>
					{ layout === 'links' && (
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Leave out the current page',
								'matech-core'
							) }
							checked={ excludeCurrent }
							onChange={ ( value ) =>
								setAttributes( { excludeCurrent: value } )
							}
						/>
					) }
					{ layout !== 'links' && (
						<TextControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Card link label', 'matech-core' ) }
							help={ __( 'E.g. "Explore".', 'matech-core' ) }
							value={ cardLinkLabel }
							onChange={ ( value ) =>
								setAttributes( { cardLinkLabel: value } )
							}
						/>
					) }
					{ layout !== 'links' && (
						<SelectControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Domain text', 'matech-core' ) }
							help={ __(
								'The full introduction is the excerpt of each domain page (Page settings → Excerpt); the short summary is its Core focus field.',
								'matech-core'
							) }
							value={ textSource }
							options={ [
								{
									value: 'summary',
									label: __( 'Short summary', 'matech-core' ),
								},
								{
									value: 'intro',
									label: __(
										'Full introduction',
										'matech-core'
									),
								},
							] }
							onChange={ ( value ) =>
								setAttributes( { textSource: value } )
							}
						/>
					) }
					{ layout === 'rows' && (
						<TextControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Quote link label', 'matech-core' ) }
							value={ quoteLinkLabel }
							onChange={ ( value ) =>
								setAttributes( { quoteLinkLabel: value } )
							}
						/>
					) }
					<RangeControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __(
							'Maximum number of domains (0 = all)',
							'matech-core'
						) }
						min={ 0 }
						max={ 12 }
						value={ limit }
						onChange={ ( value ) =>
							setAttributes( { limit: value || 0 } )
						}
					/>
					<HiddenToggle
						hidden={ hidden }
						onChange={ ( value ) =>
							setAttributes( { hidden: value } )
						}
					/>
				</PanelBody>
				{ layout === 'cards' && (
					<PanelBody
						title={ __( 'Intro tile', 'matech-core' ) }
						initialOpen={ false }
					>
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Show the navy intro tile',
								'matech-core'
							) }
							help={ __(
								'Shows the live number of domains with a label, text and links.',
								'matech-core'
							) }
							checked={ showIntro }
							onChange={ ( value ) =>
								setAttributes( { showIntro: value } )
							}
						/>
						{ showIntro && (
							<>
								<TextControl
									__nextHasNoMarginBottom
									__next40pxDefaultSize
									label={ __(
										'Label under the number',
										'matech-core'
									) }
									value={ introLabel }
									onChange={ ( value ) =>
										setAttributes( { introLabel: value } )
									}
								/>
								<TextareaControl
									__nextHasNoMarginBottom
									label={ __( 'Text', 'matech-core' ) }
									value={ introText }
									onChange={ ( value ) =>
										setAttributes( { introText: value } )
									}
								/>
								{ links.map( ( link, index ) => (
									<LinkFields
										key={ index }
										title={ `${ __( 'Link', 'matech-core' ) } ${ index + 1 }` }
										label={ link.label }
										url={ link.url }
										onChange={ ( value ) =>
											setLink( index, value )
										}
									/>
								) ) }
							</>
						) }
					</PanelBody>
				) }
			</InspectorControls>
		</Wrapper>
	);
}

// ── Partner logos ─────────────────────────────────────────────────────────
function PartnersEdit( { name, attributes, setAttributes } ) {
	const { include, limit, showIndustry, hidden, layout } = attributes;
	const partners = usePostOptions( 'mt_partner' );
	const picked = include.map( String );
	const toggle = ( id, checked ) =>
		setAttributes( {
			include: checked
				? [ ...include, parseInt( id, 10 ) ]
				: include.filter( ( value ) => String( value ) !== id ),
		} );

	return (
		<Wrapper name={ name } attributes={ attributes }>
			<InspectorControls>
				<PanelBody title={ __( 'Partner logos', 'matech-core' ) }>
					<p>
						{ __(
							"Shows the published partners from the Partners menu (logo = the partner's Logo image).",
							'matech-core'
						) }
					</p>
					<p>
						<ExternalLink
							href={ adminUrl( 'edit.php?post_type=mt_partner' ) }
						>
							{ __( 'Manage partners', 'matech-core' ) }
						</ExternalLink>
					</p>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Layout', 'matech-core' ) }
						value={ layout }
						options={ [
							{
								value: 'logos',
								label: __( 'Logo grid', 'matech-core' ),
							},
							{
								value: 'directory',
								label: __(
									'Directory (logo, industry and description)',
									'matech-core'
								),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { layout: value } )
						}
					/>
					{ layout !== 'directory' && (
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Show the industry under each logo',
								'matech-core'
							) }
							checked={ showIndustry }
							onChange={ ( value ) =>
								setAttributes( { showIndustry: value } )
							}
						/>
					) }
					<RangeControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __(
							'Maximum number (0 = all)',
							'matech-core'
						) }
						min={ 0 }
						max={ 30 }
						value={ limit }
						onChange={ ( value ) =>
							setAttributes( { limit: value || 0 } )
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
					title={ __( 'Choose partners (optional)', 'matech-core' ) }
					initialOpen={ false }
				>
					<p>
						{ __(
							'Leave all unticked to show every partner. Ticked partners are shown in the order you tick them.',
							'matech-core'
						) }
					</p>
					{ partners.map( ( partner ) => (
						<CheckboxControl
							__nextHasNoMarginBottom
							key={ partner.value }
							label={ partner.label }
							checked={ picked.includes( partner.value ) }
							onChange={ ( checked ) =>
								toggle( partner.value, checked )
							}
						/>
					) ) }
					{ include.length > 0 && (
						<Button
							variant="link"
							onClick={ () => setAttributes( { include: [] } ) }
						>
							{ __( 'Show all partners again', 'matech-core' ) }
						</Button>
					) }
				</PanelBody>
			</InspectorControls>
		</Wrapper>
	);
}

// ── Projects ──────────────────────────────────────────────────────────────
function ProjectsEdit( { name, attributes, setAttributes } ) {
	const {
		layout,
		category,
		limit,
		showClients,
		governmentTitle,
		enterpriseTitle,
		hidden,
		featuredLabel,
		linkFeatured,
		turnkeyTitle,
		turnkeyIntro,
		turnkeyPoints,
		turnkeyLinkLabel,
		turnkeyLinkUrl,
	} = attributes;
	const categories = useTermOptions( 'mt_project_category' );
	const hasFeatured = layout === 'featured' || layout === 'turnkey';

	return (
		<Wrapper name={ name } attributes={ attributes }>
			<InspectorControls>
				<PanelBody title={ __( 'Projects', 'matech-core' ) }>
					<p>
						<ExternalLink
							href={ adminUrl( 'edit.php?post_type=mt_project' ) }
						>
							{ __( 'Manage projects', 'matech-core' ) }
						</ExternalLink>
					</p>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Layout', 'matech-core' ) }
						value={ layout }
						options={ [
							{
								value: 'featured',
								label: __(
									'Featured project + client portfolio',
									'matech-core'
								),
							},
							{
								value: 'turnkey',
								label: __(
									'Featured project + turnkey projects',
									'matech-core'
								),
							},
							{
								value: 'grid',
								label: __(
									'Grid of recent projects',
									'matech-core'
								),
							},
						] }
						help={
							hasFeatured
								? __(
										'Shows the newest project marked "Feature this project", else the newest project.',
										'matech-core'
									)
								: ''
						}
						onChange={ ( value ) =>
							setAttributes( { layout: value } )
						}
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Category', 'matech-core' ) }
						value={ category }
						options={ [
							{
								value: '',
								label: __( 'All projects', 'matech-core' ),
							},
							...categories,
						] }
						onChange={ ( value ) =>
							setAttributes( { category: value } )
						}
					/>
					{ hasFeatured && (
						<>
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __(
									'Featured card label',
									'matech-core'
								) }
								help={ __(
									'E.g. "Featured project".',
									'matech-core'
								) }
								value={ featuredLabel }
								onChange={ ( value ) =>
									setAttributes( { featuredLabel: value } )
								}
							/>
							<ToggleControl
								__nextHasNoMarginBottom
								label={ __(
									'Link the featured card to the project page',
									'matech-core'
								) }
								checked={ linkFeatured }
								onChange={ ( value ) =>
									setAttributes( { linkFeatured: value } )
								}
							/>
						</>
					) }
					{ layout === 'grid' && (
						<RangeControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Number of projects', 'matech-core' ) }
							min={ 1 }
							max={ 12 }
							value={ limit }
							onChange={ ( value ) =>
								setAttributes( { limit: value || 3 } )
							}
						/>
					) }
					<HiddenToggle
						hidden={ hidden }
						onChange={ ( value ) =>
							setAttributes( { hidden: value } )
						}
					/>
				</PanelBody>
				{ layout === 'featured' && (
					<PanelBody
						title={ __( 'Client portfolio', 'matech-core' ) }
						initialOpen={ false }
					>
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Show the client lists',
								'matech-core'
							) }
							help={ __(
								'Client names are edited in MATECH Settings → Team & clients.',
								'matech-core'
							) }
							checked={ showClients }
							onChange={ ( value ) =>
								setAttributes( { showClients: value } )
							}
						/>
						{ showClients && (
							<>
								<TextControl
									__nextHasNoMarginBottom
									__next40pxDefaultSize
									label={ __(
										'Government group title',
										'matech-core'
									) }
									value={ governmentTitle }
									onChange={ ( value ) =>
										setAttributes( {
											governmentTitle: value,
										} )
									}
								/>
								<TextControl
									__nextHasNoMarginBottom
									__next40pxDefaultSize
									label={ __(
										'Enterprise group title',
										'matech-core'
									) }
									value={ enterpriseTitle }
									onChange={ ( value ) =>
										setAttributes( {
											enterpriseTitle: value,
										} )
									}
								/>
							</>
						) }
					</PanelBody>
				) }
				{ layout === 'turnkey' && (
					<PanelBody
						title={ __( 'Turnkey projects', 'matech-core' ) }
						initialOpen={ false }
					>
						<p>
							{ __(
								'Lists the projects in the "Turnkey" project category (Projects menu) as an expandable list.',
								'matech-core'
							) }
						</p>
						<TextControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Title', 'matech-core' ) }
							value={ turnkeyTitle }
							onChange={ ( value ) =>
								setAttributes( { turnkeyTitle: value } )
							}
						/>
						<TextareaControl
							__nextHasNoMarginBottom
							label={ __( 'Introduction', 'matech-core' ) }
							value={ turnkeyIntro }
							onChange={ ( value ) =>
								setAttributes( { turnkeyIntro: value } )
							}
						/>
						<TextareaControl
							__nextHasNoMarginBottom
							label={ __(
								'Checklist when no turnkey projects exist',
								'matech-core'
							) }
							help={ __( 'One per line.', 'matech-core' ) }
							value={ turnkeyPoints }
							onChange={ ( value ) =>
								setAttributes( { turnkeyPoints: value } )
							}
						/>
						<LinkFields
							title={ __( 'Link', 'matech-core' ) }
							label={ turnkeyLinkLabel }
							url={ turnkeyLinkUrl }
							onChange={ ( value ) =>
								setAttributes( {
									turnkeyLinkLabel: value.label,
									turnkeyLinkUrl: value.url,
								} )
							}
						/>
					</PanelBody>
				) }
			</InspectorControls>
		</Wrapper>
	);
}

// ── Product showcase ──────────────────────────────────────────────────────
function ProductsEdit( { name, attributes, setAttributes } ) {
	const { category, brand, limit, columns, hidden, currentDomain } =
		attributes;
	const domains = useTermOptions( 'mt_solution', { parent: 0 } );
	const brands = usePostOptions( 'mt_partner', true );

	return (
		<Wrapper name={ name } attributes={ attributes }>
			<InspectorControls>
				<PanelBody title={ __( 'Product showcase', 'matech-core' ) }>
					<p>
						{ __(
							'Shows the newest published products. While none match, nothing is shown on the website (and a section holding only this block is hidden too).',
							'matech-core'
						) }
					</p>
					<p>
						<ExternalLink
							href={ adminUrl( 'edit.php?post_type=mt_product' ) }
						>
							{ __( 'Manage products', 'matech-core' ) }
						</ExternalLink>
					</p>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							"This domain page's products",
							'matech-core'
						) }
						help={ __(
							'On a solution domain page: shows the products of that domain.',
							'matech-core'
						) }
						checked={ currentDomain }
						onChange={ ( value ) =>
							setAttributes( { currentDomain: value } )
						}
					/>
					{ ! currentDomain && (
						<SelectControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Category', 'matech-core' ) }
							value={ category }
							options={ [
								{
									value: '',
									label: __(
										'All categories',
										'matech-core'
									),
								},
								...domains,
							] }
							onChange={ ( value ) =>
								setAttributes( { category: value } )
							}
						/>
					) }
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Brand', 'matech-core' ) }
						value={ brand }
						options={ [
							{
								value: '',
								label: __( 'All brands', 'matech-core' ),
							},
							...brands,
						] }
						onChange={ ( value ) =>
							setAttributes( { brand: value } )
						}
					/>
					<RangeControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Number of products', 'matech-core' ) }
						min={ 1 }
						max={ 12 }
						value={ limit }
						onChange={ ( value ) =>
							setAttributes( { limit: value || 4 } )
						}
					/>
					<RangeControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Columns (desktop)', 'matech-core' ) }
						min={ 2 }
						max={ 4 }
						value={ columns }
						onChange={ ( value ) =>
							setAttributes( { columns: value || 4 } )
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
		</Wrapper>
	);
}

registerBlockType( solutionsMeta.name, {
	...solutionsMeta,
	edit: SolutionsEdit,
	save: () => null,
} );
registerBlockType( partnersMeta.name, {
	...partnersMeta,
	edit: PartnersEdit,
	save: () => null,
} );
registerBlockType( projectsMeta.name, {
	...projectsMeta,
	edit: ProjectsEdit,
	save: () => null,
} );
registerBlockType( productsMeta.name, {
	...productsMeta,
	edit: ProductsEdit,
	save: () => null,
} );
