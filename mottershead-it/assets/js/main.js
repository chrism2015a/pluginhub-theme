( function () {
	'use strict';

	var toggle = document.querySelector( '.nav-toggle' );
	var nav = document.getElementById( 'site-nav' );
	if ( toggle && nav ) {
		toggle.addEventListener( 'click', function () {
			var open = nav.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', open );
		} );
	}

	var subs = document.querySelectorAll( '.submenu-toggle' );
	function closeSubs( except ) {
		subs.forEach( function ( b ) {
			if ( b !== except ) {
				b.setAttribute( 'aria-expanded', 'false' );
			}
		} );
	}
	subs.forEach( function ( b ) {
		b.addEventListener( 'click', function () {
			closeSubs( b );
			b.setAttribute( 'aria-expanded', b.getAttribute( 'aria-expanded' ) !== 'true' );
		} );
	} );
	document.addEventListener( 'click', function ( e ) {
		if ( ! e.target.closest( '.menu-item-has-children' ) ) {
			closeSubs();
		}
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key !== 'Escape' ) {
			return;
		}
		var open = document.querySelector( '.submenu-toggle[aria-expanded="true"]' );
		if ( open ) {
			closeSubs();
			open.focus();
		} else if ( nav && nav.classList.contains( 'is-open' ) ) {
			nav.classList.remove( 'is-open' );
			toggle.setAttribute( 'aria-expanded', 'false' );
			toggle.focus();
		}
	} );

	// Home page: pointing at a job shows its plugin.
	var jobs = document.querySelectorAll( '.job' );
	var art = document.querySelectorAll( '.job-art img' );
	jobs.forEach( function ( job, i ) {
		function show() {
			jobs.forEach( function ( j, n ) {
				j.classList.toggle( 'is-on', n === i );
				if ( art[ n ] ) {
					art[ n ].classList.toggle( 'is-on', n === i );
				}
			} );
		}
		job.addEventListener( 'mouseenter', show );
		job.addEventListener( 'focus', show );
	} );
}() );
