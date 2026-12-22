/**
 * ESLint (flat config): @wordpress/scripts defaults. @wordpress/* packages
 * are provided by WordPress at runtime (externals), not installed here.
 */
const defaults = require( '@wordpress/scripts/config/eslint.config.cjs' );

module.exports = [
	...( Array.isArray( defaults ) ? defaults : [ defaults ] ),
	{
		rules: {
			'import/no-extraneous-dependencies': 'off',
			'import/no-unresolved': [ 'error', { ignore: [ '^@wordpress/' ] } ],
		},
	},
];
