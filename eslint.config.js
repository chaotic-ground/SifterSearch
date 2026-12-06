'use strict';

const wikimedia = require( 'eslint-config-wikimedia/flat' );

/**
 * @param {Object} config Flat config object
 * @return {boolean} The config object is a global ignore
 */
const isGlobalIgnore = ( config ) => Object.keys( config ).length === 1 &&
	Array.isArray( config.ignores );

module.exports = [
	{ ignores: [ 'vendor/**', 'node_modules/**' ] },
	// Everything outside resources/ runs on the server (Gruntfile.js, JSON files).
	...wikimedia( 'server' ).map( ( config ) => isGlobalIgnore( config ) ? config : {
		...config,
		ignores: [ ...( config.ignores || [] ), 'resources/**' ]
	} ),
	// resources/ is browser code loaded by ResourceLoader.
	...wikimedia( 'client', 'mediawiki', 'jquery' ).map( ( config ) => isGlobalIgnore( config ) ? config : {
		...config,
		basePath: 'resources'
	} ),
	{
		basePath: 'resources',
		languageOptions: { ecmaVersion: 2022 }
	}
];
