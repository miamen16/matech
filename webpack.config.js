/**
 * Extends the @wordpress/scripts webpack config with the theme's entries.
 *
 * - main:   global JS + SCSS (front end) → build/main.js, build/main.css
 * - editor: block editor styles          → build/editor.css
 *
 * Page-specific bundles (catalog, contact) are added here in later stages.
 */
const path = require( 'path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

module.exports = {
	...defaultConfig,
	entry: {
		main: path.resolve( __dirname, 'assets/src/js/main.js' ),
		editor: path.resolve( __dirname, 'assets/src/scss/editor.scss' ),
		pages: path.resolve( __dirname, 'assets/src/scss/pages.scss' ),
		blocks: path.resolve( __dirname, 'assets/src/scss/blocks.scss' ),
		contact: path.resolve( __dirname, 'assets/src/js/contact.js' ),
		'design-system': path.resolve(
			__dirname,
			'assets/src/scss/design-system.scss'
		),
	},
	output: {
		...defaultConfig.output,
		path: path.resolve( __dirname, 'build' ),
	},
};
