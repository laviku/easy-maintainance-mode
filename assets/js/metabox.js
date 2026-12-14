/**
 * Maintenance page options meta box: toggles the HTML field and loads the code editor.
 */
( function ( $ ) {
	'use strict';

	$( function () {
		var $box = $( '.emm-metabox' );
		if ( ! $box.length ) {
			return;
		}

		var $field = $box.find( '.emm-html-field' );
		var editor = null;

		function initEditor() {
			var settings = window.emmMetabox && window.emmMetabox.codeEditor;
			if ( editor || ! settings || ! wp.codeEditor || ! document.getElementById( 'emm-html' ) ) {
				return;
			}
			editor = wp.codeEditor.initialize( 'emm-html', settings );
			// Keep the textarea in sync so the block editor's meta box save picks up changes.
			editor.codemirror.on( 'change', function ( cm ) {
				cm.save();
			} );
		}

		function toggle() {
			var isHtml = $box.find( 'input[name="emm_source"]:checked' ).val() === 'html';
			$field.prop( 'hidden', ! isHtml );
			if ( isHtml ) {
				initEditor();
				if ( editor ) {
					editor.codemirror.refresh();
				}
			}
		}

		$box.on( 'change', 'input[name="emm_source"]', toggle );
		toggle();
	} );
} )( jQuery );
