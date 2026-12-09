/* Live preview for the Vertex Customizer settings. */
( function ( $ ) {
	'use strict';
	if ( ! window.wp || ! wp.customize ) { return; }

	wp.customize( 'blogname', function ( value ) {
		value.bind( function ( to ) { $( '.logo' ).attr( 'aria-label', to ); } );
	} );

	wp.customize( 'vls_accent_color', function ( value ) {
		value.bind( function ( to ) {
			var id = 'vls-customizer-css';
			var el = document.getElementById( id );
			if ( ! el ) {
				el = document.createElement( 'style' );
				el.id = id;
				document.head.appendChild( el );
			}
			el.innerHTML = ':root{--accent:' + to + ';--accent-dark:' + to + ';}';
		} );
	} );

	wp.customize( 'vls_topbar_text', function ( value ) {
		value.bind( function ( to ) { $( '.topbar > .container > span' ).text( to ); } );
	} );

	wp.customize( 'vls_footer_copyright', function ( value ) {
		value.bind( function ( to ) {
			var year = new Date().getFullYear();
			$( '.footer-bottom' ).text( '© ' + year + ' ' + to );
		} );
	} );
} )( jQuery );
