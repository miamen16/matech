/**
 * Shared editor controls for the MATECH blocks.
 */
import { __ } from '@wordpress/i18n';
import {
	BaseControl,
	Button,
	ComboboxControl,
	Notice,
	TextControl,
	ToggleControl,
	__experimentalHStack as HStack, // eslint-disable-line @wordpress/no-unsafe-wp-apis
} from '@wordpress/components';
import {
	MediaUpload,
	MediaUploadCheck,
	URLInput,
} from '@wordpress/block-editor';
import { useSelect } from '@wordpress/data';
import { useInstanceId } from '@wordpress/compose';
import ServerSideRender from '@wordpress/server-side-render';
import { store as coreStore } from '@wordpress/core-data';

const data = window.matechCore || {};

/**
 * Icon from the theme's sprite (editor preview).
 *
 * @param {Object} props
 * @param {string} props.name Icon name.
 */
export function Icon( { name } ) {
	if ( ! name ) {
		return null;
	}
	const href = `${ data.sprite || '' }#icon-${ name }`;
	return (
		<svg
			className={ `c-icon c-icon--${ name }` }
			aria-hidden="true"
			focusable="false"
		>
			<use href={ href } />
		</svg>
	);
}

/**
 * Icon picker (searchable list of the theme's icons).
 *
 * @param {Object}                  props
 * @param {string}                  props.value    Selected icon.
 * @param {(value: string) => void} props.onChange Change handler.
 * @param {string}                  props.label    Label.
 */
export function IconPicker( {
	value,
	onChange,
	label = __( 'Icon', 'matech-core' ),
} ) {
	const options = [
		{ value: '', label: __( 'No icon', 'matech-core' ) },
	].concat(
		( data.icons || [] ).map( ( name ) => ( {
			value: name,
			label: name.replace( /-/g, ' ' ),
		} ) )
	);

	return (
		<HStack alignment="bottom" className="matech-icon-picker">
			<ComboboxControl
				__nextHasNoMarginBottom
				label={ label }
				value={ value }
				options={ options }
				onChange={ ( next ) => onChange( next || '' ) }
				__experimentalRenderItem={ ( { item } ) => (
					<span className="matech-icon-picker__item">
						<Icon name={ item.value } />
						{ item.label }
					</span>
				) }
			/>
			<span className="matech-icon-picker__preview">
				<Icon name={ value } />
			</span>
		</HStack>
	);
}

/**
 * Image preview from an attachment ID.
 *
 * @param {Object} props
 * @param {number} props.id        Attachment ID.
 * @param {string} props.className Image class.
 * @param {string} props.size      Preferred size.
 */
export function MediaImage( { id, className, size = 'large' } ) {
	const media = useSelect(
		( select ) =>
			id ? select( coreStore ).getMedia( id, { context: 'view' } ) : null,
		[ id ]
	);
	const src =
		media?.media_details?.sizes?.[ size ]?.source_url || media?.source_url;
	return src ? <img src={ src } alt="" className={ className } /> : null;
}

/**
 * Image picker with preview and remove button.
 *
 * @param {Object}                  props
 * @param {number}                  props.id       Attachment ID.
 * @param {(value: number) => void} props.onChange Receives the new ID (0 to remove).
 * @param {string}                  props.label    Label.
 * @param {string}                  props.help     Help text.
 */
export function ImageControl( { id, onChange, label, help } ) {
	const media = useSelect(
		( select ) =>
			id ? select( coreStore ).getMedia( id, { context: 'view' } ) : null,
		[ id ]
	);
	const preview =
		media?.media_details?.sizes?.medium?.source_url || media?.source_url;

	return (
		<BaseControl
			__nextHasNoMarginBottom
			help={ help }
			className="matech-image-control"
		>
			{ label && (
				<BaseControl.VisualLabel>{ label }</BaseControl.VisualLabel>
			) }
			{ preview && (
				<img
					src={ preview }
					alt=""
					className="matech-image-control__preview"
				/>
			) }
			<MediaUploadCheck>
				<MediaUpload
					allowedTypes={ [ 'image' ] }
					value={ id }
					onSelect={ ( item ) => onChange( item?.id || 0 ) }
					render={ ( { open } ) => (
						<HStack justify="flex-start">
							<Button variant="secondary" onClick={ open }>
								{ id
									? __( 'Replace image', 'matech-core' )
									: __( 'Select image', 'matech-core' ) }
							</Button>
							{ !! id && (
								<Button
									variant="link"
									isDestructive
									onClick={ () => onChange( 0 ) }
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

/**
 * Button label + link fields.
 *
 * @param {Object}                                        props
 * @param {string}                                        props.title    Group title.
 * @param {string}                                        props.label    Label value.
 * @param {string}                                        props.url      URL value.
 * @param {(value: {label: string, url: string}) => void} props.onChange Receives { label, url }.
 * @param {string}                                        props.urlHelp  Help under the link field.
 */
export function LinkFields( { title, label, url, onChange, urlHelp } ) {
	const inputId = useInstanceId( LinkFields, 'matech-link-url' );

	return (
		<div className="matech-link-fields">
			{ title && <p className="matech-link-fields__title">{ title }</p> }
			<TextControl
				__nextHasNoMarginBottom
				__next40pxDefaultSize
				label={ __( 'Label', 'matech-core' ) }
				value={ label }
				onChange={ ( value ) => onChange( { label: value, url } ) }
			/>
			<BaseControl
				__nextHasNoMarginBottom
				id={ inputId }
				label={ __( 'Link', 'matech-core' ) }
				help={ urlHelp }
			>
				<URLInput
					__nextHasNoMarginBottom
					id={ inputId }
					value={ url }
					onChange={ ( value ) => onChange( { label, url: value } ) }
				/>
			</BaseControl>
		</div>
	);
}

/**
 * "Hide this section" toggle.
 *
 * @param {Object}                   props
 * @param {boolean}                  props.hidden   Current value.
 * @param {(value: boolean) => void} props.onChange Change handler.
 */
export function HiddenToggle( { hidden, onChange } ) {
	return (
		<ToggleControl
			__nextHasNoMarginBottom
			label={ __( 'Hide on the website', 'matech-core' ) }
			help={ __(
				'Keeps the content here but does not show it to visitors.',
				'matech-core'
			) }
			checked={ !! hidden }
			onChange={ onChange }
		/>
	);
}

/**
 * Notice shown on hidden blocks in the editor.
 *
 * @param {Object}  props
 * @param {boolean} props.hidden Whether the block is hidden.
 */
export function HiddenNotice( { hidden } ) {
	if ( ! hidden ) {
		return null;
	}
	return (
		<Notice
			status="warning"
			isDismissible={ false }
			className="matech-hidden-notice"
		>
			{ __(
				'Hidden on the website. Turn off "Hide on the website" in the block settings to show it.',
				'matech-core'
			) }
		</Notice>
	);
}

/**
 * Heading level select options (h2–h4, or h1 for heroes).
 *
 * @param {boolean} withH1 Include H1.
 */
export function headingOptions( withH1 = false ) {
	const levels = withH1 ? [ 1, 2, 3 ] : [ 2, 3, 4 ];
	return levels.map( ( level ) => ( {
		value: level,
		label: `H${ level }`,
	} ) );
}

/**
 * Live preview of a dynamic block, rendered by the server with the theme
 * templates (exactly what visitors see).
 *
 * @param {Object} props
 * @param {string} props.block      Block name.
 * @param {Object} props.attributes Block attributes.
 */
export function LivePreview( { block, attributes } ) {
	return (
		<div className="matech-live-preview">
			<ServerSideRender
				block={ block }
				attributes={ attributes }
				httpMethod="POST"
				skipBlockSupportAttributes
			/>
		</div>
	);
}

/**
 * Published posts of a type as select options (value = slug or ID).
 *
 * @param {string}  postType Post type.
 * @param {boolean} bySlug   Use slugs as values (else IDs).
 * @return {Array<{value: string, label: string}>} Options.
 */
export function usePostOptions( postType, bySlug = false ) {
	const posts = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'postType', postType, {
				per_page: 100,
				orderby: 'title',
				order: 'asc',
				_fields: 'id,slug,title',
			} ),
		[ postType ]
	);
	return ( posts || [] ).map( ( post ) => ( {
		value: bySlug ? post.slug : String( post.id ),
		label: post.title?.rendered || post.slug,
	} ) );
}

/**
 * Terms of a taxonomy as select options (value = slug).
 *
 * @param {string} taxonomy Taxonomy.
 * @param {Object} query    Extra query args (e.g. { parent: 0 }).
 * @return {Array<{value: string, label: string}>} Options.
 */
export function useTermOptions( taxonomy, query = {} ) {
	const key = JSON.stringify( query );
	const terms = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'taxonomy', taxonomy, {
				per_page: 100,
				orderby: 'name',
				order: 'asc',
				_fields: 'id,slug,name',
				...JSON.parse( key ),
			} ),
		[ taxonomy, key ]
	);
	return ( terms || [] ).map( ( term ) => ( {
		value: term.slug,
		label: term.name,
	} ) );
}
