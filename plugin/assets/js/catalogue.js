/**
 * Product catalogue conveniences. The catalogue works without this file
 * (it is a normal GET form); this adds:
 *
 * - wide screens: filters and sort apply as soon as they change;
 * - narrow screens: the filters open as a bottom sheet with a live
 *   "Show N products" count, closed with Esc, the close button or a tap
 *   outside, with focus kept inside while it is open.
 *
 * The breakpoint matches the CSS in the theme (theme/assets/css/theme.css).
 */
( function () {
	'use strict';

	var NARROW = window.matchMedia( '(max-width: 899px)' );

	function init( root ) {
		var form = root.querySelector( '.polan-catalogue__form' );
		var sheet = root.querySelector( '.polan-filters' );
		var toggle = root.querySelector( '.polan-filters-toggle' );
		var close = root.querySelector( '.polan-filters__close' );
		var apply = root.querySelector( '.polan-filters__apply' );
		var sort = root.querySelector( '.polan-sort__select' );
		if ( ! form || ! sheet ) {
			return;
		}

		var index = [];
		try {
			index = JSON.parse( form.getAttribute( 'data-index' ) || '[]' );
		} catch ( e ) {
			index = [];
		}

		root.classList.add( 'is-enhanced' );
		if ( toggle ) {
			toggle.hidden = false;
		}
		if ( close ) {
			close.hidden = false;
		}

		var backdrop = document.createElement( 'div' );
		backdrop.className = 'polan-filters-backdrop';
		backdrop.hidden = true;
		sheet.parentNode.insertBefore( backdrop, sheet );

		var lastFocus = null;

		function boxes() {
			return Array.prototype.slice.call( sheet.querySelectorAll( 'input[type="checkbox"][data-group]' ) );
		}

		function matchingCount() {
			var selected = {};
			boxes().forEach( function ( box ) {
				if ( box.checked ) {
					var g = box.getAttribute( 'data-group' );
					( selected[ g ] = selected[ g ] || [] ).push( box.value );
				}
			} );
			return index.filter( function ( row ) {
				return Object.keys( selected ).every( function ( g ) {
					return ( row[ g ] || [] ).some( function ( slug ) {
						return selected[ g ].indexOf( slug ) !== -1;
					} );
				} );
			} ).length;
		}

		function updateApply() {
			if ( ! apply ) {
				return;
			}
			var n = matchingCount();
			var label;
			if ( n === 0 ) {
				label = apply.getAttribute( 'data-label-none' );
			} else if ( n === 1 ) {
				label = apply.getAttribute( 'data-label-one' );
			} else {
				label = ( apply.getAttribute( 'data-label-many' ) || '%s' ).replace( '%s', n.toLocaleString() );
			}
			apply.textContent = label;
			apply.disabled = n === 0;
		}

		function focusables() {
			return Array.prototype.slice.call(
				sheet.querySelectorAll( 'a[href], button:not([disabled]):not([hidden]), input:not([disabled]), select, summary' )
			).filter( function ( node ) {
				return node.offsetParent !== null;
			} );
		}

		function open() {
			lastFocus = document.activeElement;
			sheet.classList.add( 'is-open' );
			sheet.setAttribute( 'role', 'dialog' );
			sheet.setAttribute( 'aria-modal', 'true' );
			backdrop.hidden = false;
			document.documentElement.classList.add( 'polan-sheet-open' );
			if ( toggle ) {
				toggle.setAttribute( 'aria-expanded', 'true' );
			}
			updateApply();
			var first = focusables()[ 0 ];
			if ( first ) {
				first.focus();
			}
		}

		function shut( restore ) {
			if ( ! sheet.classList.contains( 'is-open' ) ) {
				return;
			}
			sheet.classList.remove( 'is-open' );
			sheet.setAttribute( 'role', 'group' );
			sheet.removeAttribute( 'aria-modal' );
			backdrop.hidden = true;
			document.documentElement.classList.remove( 'polan-sheet-open' );
			if ( toggle ) {
				toggle.setAttribute( 'aria-expanded', 'false' );
			}
			if ( restore !== false && lastFocus && lastFocus.focus ) {
				lastFocus.focus();
			}
		}

		if ( toggle ) {
			toggle.addEventListener( 'click', open );
		}
		if ( close ) {
			close.addEventListener( 'click', function () {
				shut();
			} );
		}
		backdrop.addEventListener( 'click', function () {
			shut();
		} );

		sheet.addEventListener( 'keydown', function ( event ) {
			if ( ! sheet.classList.contains( 'is-open' ) ) {
				return;
			}
			if ( event.key === 'Escape' ) {
				event.preventDefault();
				shut();
				return;
			}
			if ( event.key === 'Tab' ) {
				var items = focusables();
				if ( ! items.length ) {
					return;
				}
				var first = items[ 0 ];
				var last = items[ items.length - 1 ];
				if ( event.shiftKey && document.activeElement === first ) {
					event.preventDefault();
					last.focus();
				} else if ( ! event.shiftKey && document.activeElement === last ) {
					event.preventDefault();
					first.focus();
				}
			}
		} );

		sheet.addEventListener( 'change', function ( event ) {
			if ( ! event.target.matches( 'input[type="checkbox"]' ) ) {
				return;
			}
			if ( NARROW.matches ) {
				updateApply();
			} else {
				form.submit();
			}
		} );

		if ( sort ) {
			sort.addEventListener( 'change', function () {
				form.submit();
			} );
		}

		// Leaving the narrow layout with the sheet open: close it quietly.
		var onBreakpoint = function () {
			if ( ! NARROW.matches ) {
				shut( false );
			}
		};
		if ( NARROW.addEventListener ) {
			NARROW.addEventListener( 'change', onBreakpoint );
		}
	}

	function start() {
		Array.prototype.forEach.call( document.querySelectorAll( '.polan-catalogue' ), init );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
} )();
