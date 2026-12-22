/**
 * Blocks of the inner pages whose content is mostly dynamic: Page hero,
 * Key facts, Departments, Equipment, Domain components, Services, Product
 * catalog, Client portfolio, Vendors, Contact & quote form, Map, On-page links.
 *
 * Each block shows a live preview (rendered by the server with the theme
 * templates) and its options in the sidebar, described by a small schema.
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	Button,
	ExternalLink,
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	TextareaControl,
	ToggleControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import pageHeroMeta from '../../../../blocks/page-hero/block.json';
import factsMeta from '../../../../blocks/facts/block.json';
import departmentsMeta from '../../../../blocks/departments/block.json';
import equipmentMeta from '../../../../blocks/equipment/block.json';
import componentsMeta from '../../../../blocks/components/block.json';
import servicesMeta from '../../../../blocks/services/block.json';
import catalogMeta from '../../../../blocks/catalog/block.json';
import clientsMeta from '../../../../blocks/clients/block.json';
import vendorsMeta from '../../../../blocks/vendors/block.json';
import contactMeta from '../../../../blocks/contact/block.json';
import mapMeta from '../../../../blocks/map/block.json';
import pageNavMeta from '../../../../blocks/page-nav/block.json';
import {
	HiddenNotice,
	HiddenToggle,
	IconPicker,
	LinkFields,
	LivePreview,
} from '../components';

const adminUrl = ( path ) =>
	( window.matechCore?.adminUrl || '/wp-admin/' ) + path;

const PLACEHOLDER_HELP = __(
	'Placeholders: {solutions} {partners} {projects} {products} {government_clients} {enterprise_clients} {year_founded} {headquarters} {tagline} {title}.',
	'matech-core'
);

/**
 * Client group select (Clients → Groups); falls back to the two default
 * groups before the terms load or without any.
 *
 * @param {Object}                 props          Props.
 * @param {string}                 props.label    Label.
 * @param {string}                 props.value    Group slug.
 * @param {(slug: string) => void} props.onChange Change handler.
 */
function ClientGroupSelect( { label, value, onChange } ) {
	const terms = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords(
				'taxonomy',
				'mt_client_group',
				{ per_page: 100, _fields: 'id,slug,name' }
			),
		[]
	);
	const options = terms?.length
		? terms.map( ( term ) => ( { value: term.slug, label: term.name } ) )
		: [
				{
					value: 'government',
					label: __( 'Government & institutional', 'matech-core' ),
				},
				{
					value: 'enterprise',
					label: __( 'Enterprise', 'matech-core' ),
				},
			];

	return (
		<SelectControl
			__nextHasNoMarginBottom
			__next40pxDefaultSize
			label={ label }
			value={ value || 'government' }
			options={ options }
			onChange={ onChange }
		/>
	);
}

/**
 * Published solution domain pages as options.
 *
 * @return {Array<{value: string, label: string}>} Options.
 */
function useDomainPages() {
	const pages = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'postType', 'page', {
				per_page: 100,
				status: 'publish',
				orderby: 'menu_order',
				order: 'asc',
				_fields: 'id,title,template',
			} ),
		[]
	);
	return ( pages || [] )
		.filter(
			( page ) => page.template === 'page-templates/solution-domain.php'
		)
		.map( ( page ) => ( {
			value: String( page.id ),
			label: page.title?.rendered || String( page.id ),
		} ) );
}

/**
 * Repeater for a list of small objects (e.g. label/value pairs).
 *
 * @param {Object}                 props
 * @param {Array}                  props.value    Items.
 * @param {Array}                  props.fields   Sub fields: { key, label, help }.
 * @param {string}                 props.addLabel Add button label.
 * @param {(items: Array) => void} props.onChange Receives the new items.
 */
function ItemsControl( { value, fields, addLabel, onChange } ) {
	const items = Array.isArray( value ) ? value : [];
	const update = ( index, key, next ) =>
		onChange(
			items.map( ( item, i ) =>
				i === index ? { ...item, [ key ]: next } : item
			)
		);
	const move = ( index, offset ) => {
		const next = [ ...items ];
		const [ item ] = next.splice( index, 1 );
		next.splice( index + offset, 0, item );
		onChange( next );
	};
	const empty = Object.fromEntries( fields.map( ( f ) => [ f.key, '' ] ) );

	return (
		<div className="matech-items">
			{ items.map( ( item, index ) => (
				<div className="matech-items__item" key={ index }>
					<p className="matech-link-fields__title">
						{ `${ __( 'Item', 'matech-core' ) } ${ index + 1 }` }
					</p>
					{ fields.map( ( field ) => (
						<TextControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							key={ field.key }
							label={ field.label }
							help={ field.help }
							value={ item[ field.key ] || '' }
							onChange={ ( next ) =>
								update( index, field.key, next )
							}
						/>
					) ) }
					<div className="matech-items__actions">
						<Button
							size="small"
							variant="tertiary"
							disabled={ index === 0 }
							onClick={ () => move( index, -1 ) }
						>
							{ __( 'Move up', 'matech-core' ) }
						</Button>
						<Button
							size="small"
							variant="tertiary"
							disabled={ index === items.length - 1 }
							onClick={ () => move( index, 1 ) }
						>
							{ __( 'Move down', 'matech-core' ) }
						</Button>
						<Button
							size="small"
							variant="link"
							isDestructive
							onClick={ () =>
								onChange(
									items.filter( ( _, i ) => i !== index )
								)
							}
						>
							{ __( 'Remove', 'matech-core' ) }
						</Button>
					</div>
				</div>
			) ) }
			<Button
				variant="secondary"
				onClick={ () => onChange( [ ...items, empty ] ) }
			>
				{ addLabel || __( 'Add item', 'matech-core' ) }
			</Button>
		</div>
	);
}

/**
 * One control described by the schema.
 *
 * @param {Object}                  props
 * @param {Object}                  props.field         Field schema.
 * @param {Object}                  props.attributes    Block attributes.
 * @param {(attrs: Object) => void} props.setAttributes Setter.
 */
function Field( { field, attributes, setAttributes } ) {
	const domainPages = useDomainPages();
	const value = attributes[ field.key ];
	const set = ( next ) => setAttributes( { [ field.key ]: next } );

	if ( field.showIf && ! field.showIf( attributes ) ) {
		return null;
	}

	switch ( field.type ) {
		case 'info':
			return (
				<p className="matech-field-info">
					{ field.text }
					{ field.link && (
						<>
							{ ' ' }
							<ExternalLink href={ adminUrl( field.link[ 1 ] ) }>
								{ field.link[ 0 ] }
							</ExternalLink>
						</>
					) }
				</p>
			);
		case 'textarea':
			return (
				<TextareaControl
					__nextHasNoMarginBottom
					label={ field.label }
					help={ field.help }
					value={ value || '' }
					onChange={ set }
				/>
			);
		case 'toggle':
			return (
				<ToggleControl
					__nextHasNoMarginBottom
					label={ field.label }
					help={ field.help }
					checked={ !! value }
					onChange={ set }
				/>
			);
		case 'select':
			return (
				<SelectControl
					__nextHasNoMarginBottom
					__next40pxDefaultSize
					label={ field.label }
					help={ field.help }
					value={ value }
					options={ field.options }
					onChange={ set }
				/>
			);
		case 'range':
			return (
				<RangeControl
					__nextHasNoMarginBottom
					__next40pxDefaultSize
					label={ field.label }
					help={ field.help }
					min={ field.min }
					max={ field.max }
					value={ value }
					onChange={ ( next ) => set( next || field.min ) }
				/>
			);
		case 'icon':
			return (
				<IconPicker
					label={ field.label }
					value={ value }
					onChange={ set }
				/>
			);
		case 'link':
			return (
				<LinkFields
					title={ field.label }
					label={ attributes[ field.keys[ 0 ] ] }
					url={ attributes[ field.keys[ 1 ] ] }
					urlHelp={ field.help }
					onChange={ ( next ) =>
						setAttributes( {
							[ field.keys[ 0 ] ]: next.label,
							[ field.keys[ 1 ] ]: next.url,
						} )
					}
				/>
			);
		case 'items':
			return (
				<ItemsControl
					value={ value }
					fields={ field.fields }
					addLabel={ field.addLabel }
					onChange={ set }
				/>
			);
		case 'clientGroup':
			return (
				<ClientGroupSelect
					label={ field.label }
					value={ value }
					onChange={ set }
				/>
			);
		case 'domainPage':
			return (
				<SelectControl
					__nextHasNoMarginBottom
					__next40pxDefaultSize
					label={ field.label }
					help={ field.help }
					value={ String( value || 0 ) }
					options={ [
						{
							value: '0',
							label: __( 'This page', 'matech-core' ),
						},
						...domainPages,
					] }
					onChange={ ( next ) => set( parseInt( next, 10 ) || 0 ) }
				/>
			);
		default:
			return (
				<TextControl
					__nextHasNoMarginBottom
					__next40pxDefaultSize
					label={ field.label }
					help={ field.help }
					value={ value || '' }
					onChange={ set }
				/>
			);
	}
}

/**
 * Registers a block with a live preview and schema-based settings.
 *
 * @param {Object} meta   block.json.
 * @param {Array}  panels Panels: { title, initialOpen, fields }.
 */
function register( meta, panels ) {
	function Edit( { name, attributes, setAttributes } ) {
		const blockProps = useBlockProps( {
			className: attributes.hidden ? 'is-matech-hidden' : '',
		} );

		return (
			<>
				<InspectorControls>
					{ panels.map( ( panel, index ) => (
						<PanelBody
							key={ panel.title }
							title={ panel.title }
							initialOpen={ panel.initialOpen ?? index === 0 }
						>
							{ panel.fields.map( ( field, i ) => (
								<Field
									key={
										field.key || `${ field.type }-${ i }`
									}
									field={ field }
									attributes={ attributes }
									setAttributes={ setAttributes }
								/>
							) ) }
							{ index === 0 && (
								<HiddenToggle
									hidden={ attributes.hidden }
									onChange={ ( value ) =>
										setAttributes( { hidden: value } )
									}
								/>
							) }
						</PanelBody>
					) ) }
				</InspectorControls>
				<div { ...blockProps }>
					<HiddenNotice hidden={ attributes.hidden } />
					<LivePreview block={ name } attributes={ attributes } />
				</div>
			</>
		);
	}

	registerBlockType( meta.name, {
		...meta,
		edit: Edit,
		save: () => null,
	} );
}

// ── Page hero ─────────────────────────────────────────────────────────────
register( pageHeroMeta, [
	{
		title: __( 'Page hero', 'matech-core' ),
		fields: [
			{
				type: 'info',
				text: __(
					'Leave the title empty to use the page title, and the introduction empty to use the page excerpt (Page → Excerpt), which is also the search-engine description.',
					'matech-core'
				),
			},
			{
				key: 'eyebrow',
				label: __( 'Eyebrow', 'matech-core' ),
				help: __(
					'Small label above the title. {domain_number} and {domain_total} give e.g. "02" and "07" on a domain page.',
					'matech-core'
				),
			},
			{ key: 'title', label: __( 'Title (optional)', 'matech-core' ) },
			{
				key: 'intro',
				type: 'textarea',
				label: __( 'Introduction (optional)', 'matech-core' ),
			},
			{
				key: 'showBreadcrumbs',
				type: 'toggle',
				label: __( 'Show breadcrumbs', 'matech-core' ),
			},
		],
	},
	{
		title: __( 'Buttons', 'matech-core' ),
		initialOpen: false,
		fields: [
			{
				key: 'primaryQuote',
				type: 'toggle',
				label: __( 'Request-a-quote button', 'matech-core' ),
				help: __(
					'Gold button to the quote form. Without a label it uses the button text from MATECH Settings.',
					'matech-core'
				),
			},
			{
				key: 'primaryLabel',
				label: __( 'Gold button label', 'matech-core' ),
			},
			{
				key: 'primarySolution',
				label: __( 'Preselect in the quote form', 'matech-core' ),
				help: __(
					'A solution slug (e.g. fiber-optics), distribution or turnkey.',
					'matech-core'
				),
				showIf: ( a ) => a.primaryQuote,
			},
			{
				key: 'primaryUrl',
				label: __( 'Gold button link (optional)', 'matech-core' ),
				help: __(
					'Leave empty to link to the quote form.',
					'matech-core'
				),
			},
			{
				type: 'link',
				keys: [ 'secondaryLabel', 'secondaryUrl' ],
				label: __( 'Second button', 'matech-core' ),
				help: __(
					'A link, or #anchor of a section on this page.',
					'matech-core'
				),
			},
		],
	},
	{
		title: __( 'Background & panel', 'matech-core' ),
		initialOpen: false,
		fields: [
			{
				key: 'background',
				type: 'select',
				label: __( 'Background', 'matech-core' ),
				options: [
					{
						value: 'pattern',
						label: __( 'Navy with network pattern', 'matech-core' ),
					},
					{
						value: 'featured',
						label: __(
							'Featured image of the page (photo)',
							'matech-core'
						),
					},
					{ value: 'none', label: __( 'Plain navy', 'matech-core' ) },
				],
			},
			{
				key: 'panel',
				type: 'select',
				label: __( 'Panel on the right', 'matech-core' ),
				options: [
					{ value: 'none', label: __( 'None', 'matech-core' ) },
					{
						value: 'domain',
						label: __(
							'Domain icon & components (domain pages)',
							'matech-core'
						),
					},
					{
						value: 'services',
						label: __( 'Services checklist', 'matech-core' ),
					},
					{
						value: 'lines',
						label: __( 'Icon & lines', 'matech-core' ),
					},
				],
			},
			{
				key: 'panelIcon',
				type: 'icon',
				label: __( 'Panel icon', 'matech-core' ),
				showIf: ( a ) => a.panel === 'services' || a.panel === 'lines',
			},
			{
				key: 'panelLines',
				type: 'textarea',
				label: __( 'Panel lines (one per line)', 'matech-core' ),
				showIf: ( a ) => a.panel === 'lines',
			},
			{
				key: 'panelCaption',
				label: __( 'Panel caption', 'matech-core' ),
				showIf: ( a ) => a.panel === 'services' || a.panel === 'lines',
			},
		],
	},
] );

// ── Key facts ─────────────────────────────────────────────────────────────
register( factsMeta, [
	{
		title: __( 'Key facts', 'matech-core' ),
		fields: [
			{ type: 'info', text: PLACEHOLDER_HELP },
			{
				key: 'items',
				type: 'items',
				addLabel: __( 'Add fact', 'matech-core' ),
				fields: [
					{ key: 'label', label: __( 'Label', 'matech-core' ) },
					{ key: 'value', label: __( 'Value', 'matech-core' ) },
				],
			},
		],
	},
] );

// ── Departments ───────────────────────────────────────────────────────────
register( departmentsMeta, [
	{
		title: __( 'Departments', 'matech-core' ),
		fields: [
			{
				type: 'info',
				text: __(
					'The departments come from MATECH Settings → Team & clients.',
					'matech-core'
				),
				link: [
					__( 'Edit departments', 'matech-core' ),
					'admin.php?page=matech-settings&tab=company',
				],
			},
			{
				key: 'extra',
				type: 'textarea',
				label: __( 'Extra chips on this page', 'matech-core' ),
				help: __( 'One per line (optional).', 'matech-core' ),
			},
		],
	},
] );

// ── Equipment ─────────────────────────────────────────────────────────────
register( equipmentMeta, [
	{
		title: __( 'Equipment', 'matech-core' ),
		fields: [
			{
				type: 'info',
				text: __(
					'The equipment list comes from MATECH Settings → Team & clients.',
					'matech-core'
				),
				link: [
					__( 'Edit equipment', 'matech-core' ),
					'admin.php?page=matech-settings&tab=company',
				],
			},
			{
				key: 'columns',
				type: 'range',
				label: __( 'Columns (desktop)', 'matech-core' ),
				min: 2,
				max: 4,
			},
		],
	},
] );

// ── Domain components ─────────────────────────────────────────────────────
register( componentsMeta, [
	{
		title: __( 'Domain components', 'matech-core' ),
		fields: [
			{
				type: 'info',
				text: __(
					"The list is the 'Components' field of the domain page (Page content box below the editor).",
					'matech-core'
				),
			},
			{
				key: 'page',
				type: 'domainPage',
				label: __( 'Domain', 'matech-core' ),
			},
			{
				key: 'linkLabel',
				label: __( 'Link label', 'matech-core' ),
				help: __( 'E.g. "Request a quote".', 'matech-core' ),
			},
		],
	},
] );

// ── Services ──────────────────────────────────────────────────────────────
register( servicesMeta, [
	{
		title: __( 'Services', 'matech-core' ),
		fields: [
			{
				type: 'info',
				text: __(
					"The services are the 'Services' field of the System Integration page (Page content box). Changes appear everywhere this block is used.",
					'matech-core'
				),
			},
			{
				key: 'layout',
				type: 'select',
				label: __( 'Style', 'matech-core' ),
				options: [
					{
						value: 'cards',
						label: __( 'Numbered cards', 'matech-core' ),
					},
					{
						value: 'tiles',
						label: __( 'Tiles (on a navy section)', 'matech-core' ),
					},
					{
						value: 'checklist',
						label: __( 'Checklist', 'matech-core' ),
					},
				],
			},
			{
				key: 'columns',
				type: 'range',
				label: __( 'Columns (desktop)', 'matech-core' ),
				min: 1,
				max: 4,
				showIf: ( a ) => a.layout === 'cards',
			},
		],
	},
] );

// ── Product catalog ───────────────────────────────────────────────────────
register( catalogMeta, [
	{
		title: __( 'Product catalog', 'matech-core' ),
		fields: [
			{
				type: 'info',
				text: __(
					'Filterable list of all published products. Nothing is shown on the website until products are published.',
					'matech-core'
				),
				link: [
					__( 'Manage products', 'matech-core' ),
					'edit.php?post_type=mt_product',
				],
			},
		],
	},
] );

// ── Client portfolio ──────────────────────────────────────────────────────
register( clientsMeta, [
	{
		title: __( 'Client portfolio', 'matech-core' ),
		fields: [
			{
				type: 'info',
				text: __(
					'Clients (names, logos, groups, order, visibility) are managed in the Clients menu. Technology partners are managed separately in the Partners menu.',
					'matech-core'
				),
				link: [
					__( 'Manage clients', 'matech-core' ),
					'edit.php?post_type=mt_client',
				],
			},
			{
				key: 'group',
				type: 'clientGroup',
				label: __( 'Client group', 'matech-core' ),
			},
			{
				key: 'layout',
				type: 'select',
				label: __( 'Layout', 'matech-core' ),
				options: [
					{
						value: 'list',
						label: __( 'List of names with notes', 'matech-core' ),
					},
					{
						value: 'directory',
						label: __(
							'Directory by sub-group (sector, description)',
							'matech-core'
						),
					},
					{
						value: 'logos',
						label: __( 'Logo wall', 'matech-core' ),
					},
				],
			},
			{
				key: 'showNames',
				type: 'toggle',
				label: __( 'Show names under the logos', 'matech-core' ),
				help: __(
					'Clients without a logo always show their name.',
					'matech-core'
				),
				showIf: ( attributes ) => attributes.layout === 'logos',
			},
		],
	},
] );

// ── Vendors ───────────────────────────────────────────────────────────────
register( vendorsMeta, [
	{
		title: __( 'Vendors', 'matech-core' ),
		fields: [
			{
				type: 'info',
				text: __(
					'Vendors (names, logos, texts, order, visibility) are managed in the Vendors menu. Technology partners are managed separately in the Partners menu.',
					'matech-core'
				),
				link: [
					__( 'Manage vendors', 'matech-core' ),
					'edit.php?post_type=mt_vendor',
				],
			},
			{
				key: 'layout',
				type: 'select',
				label: __( 'Layout', 'matech-core' ),
				options: [
					{
						value: 'cards',
						label: __( 'Cards with logo and text', 'matech-core' ),
					},
					{
						value: 'logos',
						label: __( 'Logo wall', 'matech-core' ),
					},
				],
			},
			{
				key: 'showText',
				type: 'toggle',
				label: __( 'Show the descriptions', 'matech-core' ),
				showIf: ( attributes ) => attributes.layout !== 'logos',
			},
			{
				key: 'limit',
				type: 'range',
				label: __( 'Number of vendors (0 = all)', 'matech-core' ),
				min: 0,
				max: 24,
			},
		],
	},
] );

// ── Contact & quote form ──────────────────────────────────────────────────
register( contactMeta, [
	{
		title: __( 'Contact & quote form', 'matech-core' ),
		fields: [
			{
				type: 'info',
				text: __(
					'Phone, email, address and inquiry recipients come from MATECH Settings.',
					'matech-core'
				),
				link: [
					__( 'MATECH Settings', 'matech-core' ),
					'admin.php?page=matech-settings',
				],
			},
			{ key: 'formTitle', label: __( 'Form title', 'matech-core' ) },
			{
				key: 'formIntro',
				type: 'textarea',
				label: __( 'Form introduction', 'matech-core' ),
			},
			{
				key: 'detailsTitle',
				label: __( 'Contact details title', 'matech-core' ),
			},
		],
	},
] );

// ── Map ───────────────────────────────────────────────────────────────────
register( mapMeta, [
	{
		title: __( 'Map', 'matech-core' ),
		fields: [
			{
				type: 'info',
				text: __(
					'Shows the address and map link from MATECH Settings → Contact.',
					'matech-core'
				),
			},
			{ key: 'title', label: __( 'Title', 'matech-core' ) },
		],
	},
] );

// ── On-page links ─────────────────────────────────────────────────────────
register( pageNavMeta, [
	{
		title: __( 'On-page links', 'matech-core' ),
		fields: [
			{
				type: 'info',
				text: __(
					'Each link jumps to a block on this page with that HTML anchor (block settings → Advanced → HTML anchor).',
					'matech-core'
				),
			},
			{
				key: 'items',
				type: 'items',
				addLabel: __( 'Add link', 'matech-core' ),
				fields: [
					{ key: 'label', label: __( 'Label', 'matech-core' ) },
					{
						key: 'anchor',
						label: __( 'Anchor (without #)', 'matech-core' ),
					},
					{
						key: 'count',
						label: __( 'Count (optional)', 'matech-core' ),
						help: __( 'E.g. {government_clients}.', 'matech-core' ),
					},
				],
			},
		],
	},
] );
