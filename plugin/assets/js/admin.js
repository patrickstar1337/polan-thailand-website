/**
 * "Named shades" table in the Product details box: add and remove rows.
 * Without this script the table still works: it always has three empty
 * rows, and clearing a name removes that shade.
 */
( function () {
	'use strict';

	function init( box ) {
		var body = box.querySelector( 'tbody' );
		var template = box.querySelector( '.polan-shades-editor__template' );
		var add = box.querySelector( '.polan-shades-editor__add' );
		if ( ! body || ! template || ! add ) {
			return;
		}
		var next = body.children.length;

		// Keep one empty row instead of three now that rows can be added.
		var empties = Array.prototype.filter.call( body.querySelectorAll( 'input[type="text"]' ), function ( input ) {
			return input.value === '';
		} );
		empties.slice( 1 ).forEach( function ( input ) {
			body.removeChild( input.closest( 'tr' ) );
		} );

		function showRemoveButtons() {
			Array.prototype.forEach.call( body.querySelectorAll( '.polan-shades-editor__remove' ), function ( button ) {
				button.hidden = false;
			} );
		}

		add.hidden = false;
		showRemoveButtons();

		add.addEventListener( 'click', function () {
			var html = template.innerHTML.replace( /__i__/g, String( next++ ) );
			body.insertAdjacentHTML( 'beforeend', html );
			showRemoveButtons();
			var rows = body.querySelectorAll( 'tr' );
			rows[ rows.length - 1 ].querySelector( 'input[type="text"]' ).focus();
		} );

		body.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( '.polan-shades-editor__remove' );
			if ( ! button ) {
				return;
			}
			var row = button.closest( 'tr' );
			var focusTarget = row.nextElementSibling || row.previousElementSibling;
			body.removeChild( row );
			( focusTarget ? focusTarget.querySelector( 'input[type="text"]' ) : add ).focus();
		} );
	}

	Array.prototype.forEach.call( document.querySelectorAll( '.polan-shades-editor' ), init );
} )();
