/**
 * Settings page: color pickers and live style preview.
 */
( function ( $ ) {
	'use strict';

	var preview = document.getElementById( 'emm-preview' );
	var fallbacks = ( window.emmAdmin && window.emmAdmin.fonts ) || {};
	var SYSTEM = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif';

	function fontStack( family ) {
		return fallbacks[ family ] ? '"' + family + '", ' + fallbacks[ family ] : SYSTEM;
	}

	// Same black/white contrast rule as EMM_Plugin::contrast_color().
	function contrast( hex ) {
		hex = String( hex || '' ).replace( '#', '' );
		if ( hex.length === 3 ) {
			hex = hex.replace( /(.)/g, '$1$1' );
		}
		if ( ! /^[0-9a-f]{6}$/i.test( hex ) ) {
			return '#111111';
		}
		var c = [ 0, 2, 4 ].map( function ( i ) {
			var v = parseInt( hex.substr( i, 2 ), 16 ) / 255;
			return v <= 0.03928 ? v / 12.92 : Math.pow( ( v + 0.055 ) / 1.055, 2.4 );
		} );
		var l = 0.2126 * c[ 0 ] + 0.7152 * c[ 1 ] + 0.0722 * c[ 2 ];
		return 1.05 / ( l + 0.05 ) >= ( l + 0.05 ) / 0.0556 ? '#ffffff' : '#111111';
	}

	function setColor( key, value ) {
		if ( ! preview || ! value ) {
			return;
		}
		preview.style.setProperty( '--emm-' + key, value );
		preview.style.setProperty( '--emm-on-' + key, contrast( value ) );
	}

	$( function () {
		$( '.emm-color-field' ).wpColorPicker( {
			change: function ( event, ui ) {
				setColor( $( event.target ).data( 'preview' ), ui.color.toString() );
			},
			clear: function ( event ) {
				var $input = $( event.target ).closest( '.wp-picker-container' ).find( '.emm-color-field' );
				setColor( $input.data( 'preview' ), $input.data( 'default-color' ) );
			},
		} );

		$( '.emm-font-select' ).on( 'change', function () {
			if ( ! preview ) {
				return;
			}
			var key = $( this ).data( 'preview' ) === 'heading_font' ? '--emm-font-heading' : '--emm-font-body';
			preview.style.setProperty( key, fontStack( this.value ) );
		} );
	} );
} )( jQuery );
