/**
 * Temporary actions: links to "#pending-<key>" open the matching message
 * (printed by includes/pending-actions.php) in a modal dialog.
 * Forms with data-polan-pending="<key>" show the message instead of sending.
 *
 * Without JavaScript the link still works: it jumps to the message, which
 * the theme shows with :target.
 */
( function () {
	'use strict';

	var dialog = null;
	var lastTrigger = null;

	function messageFor( key ) {
		return document.getElementById( 'pending-' + key );
	}

	function ensureDialog() {
		if ( dialog ) {
			return dialog;
		}
		dialog = document.createElement( 'dialog' );
		dialog.className = 'polan-dialog';
		dialog.setAttribute( 'aria-labelledby', 'polan-dialog-title' );
		dialog.innerHTML =
			'<h2 class="polan-dialog__title" id="polan-dialog-title"></h2>' +
			'<p class="polan-dialog__message"></p>' +
			'<form method="dialog"><button class="polan-dialog__close" type="submit"></button></form>';
		dialog.querySelector( '.polan-dialog__close' ).textContent =
			( window.polanPending && window.polanPending.close ) || 'Close';
		dialog.addEventListener( 'close', function () {
			if ( lastTrigger && typeof lastTrigger.focus === 'function' ) {
				lastTrigger.focus();
			}
		} );
		// Clicking the backdrop closes the dialog.
		dialog.addEventListener( 'click', function ( event ) {
			if ( event.target === dialog ) {
				dialog.close();
			}
		} );
		document.body.appendChild( dialog );
		return dialog;
	}

	function open( key, trigger ) {
		var source = messageFor( key );
		if ( ! source ) {
			return false;
		}
		var d = ensureDialog();
		if ( typeof d.showModal !== 'function' ) {
			return false; // Old browser: fall back to the :target message.
		}
		d.querySelector( '.polan-dialog__title' ).textContent =
			source.querySelector( '.polan-pending__title' ).textContent;
		d.querySelector( '.polan-dialog__message' ).textContent =
			source.querySelector( '.polan-pending__message' ).textContent;
		lastTrigger = trigger || null;
		d.showModal();
		d.querySelector( '.polan-dialog__close' ).focus();
		return true;
	}

	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest( 'a[href*="#pending-"]' );
		if ( ! link ) {
			return;
		}
		var key = link.getAttribute( 'href' ).split( '#pending-' )[ 1 ];
		if ( key && open( key, link ) ) {
			event.preventDefault();
		}
	} );

	document.addEventListener( 'submit', function ( event ) {
		var form = event.target.closest( 'form[data-polan-pending]' );
		if ( ! form ) {
			return;
		}
		if ( open( form.getAttribute( 'data-polan-pending' ), form.querySelector( '[type="submit"]' ) ) ) {
			event.preventDefault();
		}
	} );
} )();
