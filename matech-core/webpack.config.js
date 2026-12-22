/**
 * MATECH Core editor bundle:
 * assets/src/editor/index.js → build/editor.js (+ editor.css, editor.asset.php)
 */
const path = require( 'path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

module.exports = {
	...defaultConfig,
	entry: {
		editor: path.resolve( __dirname, 'assets/src/editor/index.js' ),
	},
	output: {
		...defaultConfig.output,
		path: path.resolve( __dirname, 'build' ),
	},
};
