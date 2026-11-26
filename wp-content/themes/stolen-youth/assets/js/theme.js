/**
 * Stolen Youth — minimal frontend behaviour.
 *
 * Keeps the mobile navigation usable without a framework or jQuery.
 */
( function () {
	'use strict';

	var toggle = document.querySelector( '.sy-nav-toggle' );
	var nav = document.getElementById( 'sy-primary-nav' );

	if ( ! toggle || ! nav ) {
		return;
	}

	toggle.addEventListener( 'click', function () {
		var isOpen = nav.classList.toggle( 'is-open' );
		toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' !== event.key || ! nav.classList.contains( 'is-open' ) ) {
			return;
		}

		nav.classList.remove( 'is-open' );
		toggle.setAttribute( 'aria-expanded', 'false' );
		toggle.focus();
	} );
}() );
