/**
 * Sidebar panel with the Project / Product / Partner details, generated
 * from the plugin's field definitions (includes/fields.php → window.matechCore).
 * Values are saved as post meta together with the post.
 */
import { __ } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';
import {
	PluginDocumentSettingPanel,
	store as editorStore,
} from '@wordpress/editor';
import { useEntityProp, store as coreStore } from '@wordpress/core-data';
import { useDispatch, useSelect } from '@wordpress/data';
import { useEffect } from '@wordpress/element';
import {
	BaseControl,
	Button,
	CheckboxControl,
	SelectControl,
	TextControl,
	TextareaControl,
	__experimentalHStack as HStack, // eslint-disable-line @wordpress/no-unsafe-wp-apis
} from '@wordpress/components';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';

const data = window.matechCore || {};
const PANEL_ID = 'matech-details/matech-details';

const ids = ( value ) =>
	String( value || '' )
		.split( ',' )
		.map( ( id ) => parseInt( id, 10 ) )
		.filter( Boolean );

function MediaField( { field, value, onChange } ) {
	const list = ids( value );
	const isGallery = field.type === 'gallery';
	const isFile = field.type === 'file';
	let selectLabel = __( 'Select image', 'matech-core' );
	if ( isFile ) {
		selectLabel = __( 'Select PDF', 'matech-core' );
	} else if ( isGallery ) {
		selectLabel = __( 'Select images', 'matech-core' );
	}
	const media = useSelect(
		( select ) =>
			ids( value )
				.map( ( id ) =>
					select( coreStore ).getMedia( id, { context: 'view' } )
				)
				.filter( Boolean ),
		[ value ]
	);

	return (
		<BaseControl __nextHasNoMarginBottom help={ field.help }>
			<BaseControl.VisualLabel>{ field.label }</BaseControl.VisualLabel>
			{ media.length > 0 && (
				<ul className="matech-panel-media">
					{ media.map( ( item ) => (
						<li key={ item.id }>
							{ isFile ? (
								<span className="matech-panel-media__file">
									{ item.title?.rendered ||
										item.source_url.split( '/' ).pop() }
								</span>
							) : (
								<img
									src={
										item.media_details?.sizes?.thumbnail
											?.source_url || item.source_url
									}
									alt=""
								/>
							) }
						</li>
					) ) }
				</ul>
			) }
			<MediaUploadCheck>
				<MediaUpload
					multiple={ isGallery ? 'add' : false }
					gallery={ false }
					allowedTypes={
						isFile ? [ 'application/pdf' ] : [ 'image' ]
					}
					value={ isGallery ? list : list[ 0 ] }
					onSelect={ ( selection ) => {
						const items = Array.isArray( selection )
							? selection
							: [ selection ];
						onChange(
							items.map( ( item ) => item.id ).join( ',' )
						);
					} }
					render={ ( { open } ) => (
						<HStack justify="flex-start">
							<Button variant="secondary" onClick={ open }>
								{ selectLabel }
							</Button>
							{ list.length > 0 && (
								<Button
									variant="link"
									isDestructive
									onClick={ () => onChange( '' ) }
								>
									{ __( 'Remove', 'matech-core' ) }
								</Button>
							) }
						</HStack>
					) }
				/>
			</MediaUploadCheck>
		</BaseControl>
	);
}

function PostSelectField( { field, value, onChange } ) {
	const posts = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'postType', field.postType, {
				per_page: 100,
				orderby: 'title',
				order: 'asc',
				status: 'publish,draft',
				_fields: 'id,title',
			} ),
		[ field.postType ]
	);

	const options = [
		{ value: '', label: __( '— None —', 'matech-core' ) },
	].concat(
		( posts || [] ).map( ( post ) => ( {
			value: String( post.id ),
			label: post.title?.rendered || `#${ post.id }`,
		} ) )
	);

	return (
		<SelectControl
			__nextHasNoMarginBottom
			__next40pxDefaultSize
			label={ field.label }
			help={ field.help }
			value={ String( value || '' ) }
			options={ options }
			onChange={ onChange }
		/>
	);
}

function Field( { field, value, onChange } ) {
	const common = {
		__nextHasNoMarginBottom: true,
		label: field.label,
		help: field.help,
	};

	switch ( field.type ) {
		case 'textarea':
			return (
				<TextareaControl
					{ ...common }
					rows={ 4 }
					value={ value || '' }
					onChange={ onChange }
				/>
			);
		case 'checkbox':
			return (
				<CheckboxControl
					{ ...common }
					checked={ value === '1' }
					onChange={ ( checked ) => onChange( checked ? '1' : '' ) }
				/>
			);
		case 'select':
			return (
				<SelectControl
					{ ...common }
					__next40pxDefaultSize
					value={ value || '' }
					options={ Object.entries( field.choices || {} ).map(
						( [ key, label ] ) => ( { value: key, label } )
					) }
					onChange={ onChange }
				/>
			);
		case 'post':
			return (
				<PostSelectField
					field={ field }
					value={ value }
					onChange={ onChange }
				/>
			);
		case 'image':
		case 'gallery':
		case 'file':
			return (
				<MediaField
					field={ field }
					value={ value }
					onChange={ onChange }
				/>
			);
		default:
			return (
				<TextControl
					{ ...common }
					__next40pxDefaultSize
					type={ field.type === 'url' ? 'url' : 'text' }
					value={ value || '' }
					onChange={ onChange }
				/>
			);
	}
}

function DetailsPanel() {
	const { toggleEditorPanelOpened } = useDispatch( editorStore );
	const isOpen = useSelect(
		( select ) => select( editorStore ).isEditorPanelOpened( PANEL_ID ),
		[]
	);

	// Open the details the first time someone edits this kind of post, so
	// the fields are easy to find; afterwards their own choice is kept.
	useEffect( () => {
		const key = 'matechDetailsOpened';
		let seen = false;
		try {
			seen = window.localStorage.getItem( key ) === '1';
			window.localStorage.setItem( key, '1' );
		} catch {
			// Storage unavailable (private mode): just open the panel.
		}
		if ( ! seen && ! isOpen ) {
			toggleEditorPanelOpened( PANEL_ID );
		}
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, [] );

	const postType = useSelect(
		( select ) => select( editorStore ).getCurrentPostType(),
		[]
	);
	const [ meta, setMeta ] = useEntityProp( 'postType', postType, 'meta' );

	if ( ! data.fields?.length || postType !== data.postType || ! meta ) {
		return null;
	}

	return (
		<PluginDocumentSettingPanel
			name="matech-details"
			title={ data.panelTitle }
			className="matech-details-panel"
		>
			<div className="matech-details-panel__fields">
				{ data.fields.map( ( field ) => (
					<Field
						key={ field.key }
						field={ field }
						value={ meta[ field.key ] }
						onChange={ ( value ) =>
							setMeta( { ...meta, [ field.key ]: value } )
						}
					/>
				) ) }
			</div>
		</PluginDocumentSettingPanel>
	);
}

if ( data.fields?.length ) {
	registerPlugin( 'matech-details', { render: DetailsPanel } );
}
