/* A Tao Echo – click the phrase, and another echo arrives. */
( function () {
	'use strict';

	var data = window.aTaoEcho || {};
	var phrases = Array.isArray( data.phrases ) ? data.phrases : [];
	var box = document.getElementById( 'a-te' );

	if ( ! box ) {
		return;
	}

	var button = box.querySelector( '.a-te-echo' );
	var text = box.querySelector( '.a-te-text' );
	var still = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var busy = false;
	var COLORS = 7;
	var KEY = 'aTaoEchoColor';
	var color = -1;

	/* The rainbow: each echo takes the next colour, remembered between pages. */
	try {
		color = parseInt( window.localStorage.getItem( KEY ), 10 );
	} catch ( e ) {}

	if ( isNaN( color ) || color < -1 || color >= COLORS ) {
		color = Math.floor( Math.random() * COLORS ) - 1;
	}

	function nextColor() {
		color = ( color + 1 ) % COLORS;
		box.setAttribute( 'data-color', String( color ) );

		try {
			window.localStorage.setItem( KEY, String( color ) );
		} catch ( e ) {}
	}

	nextColor();

	if ( phrases.length < 2 ) {
		return;
	}

	function nextPhrase() {
		var current = text.textContent;
		var choice = current;

		while ( choice === current ) {
			choice = phrases[ Math.floor( Math.random() * phrases.length ) ];
		}

		return choice;
	}

	button.addEventListener( 'click', function () {
		if ( busy ) {
			return;
		}

		if ( still ) {
			text.textContent = nextPhrase();
			nextColor();
			return;
		}

		busy = true;
		box.classList.add( 'is-fading' );

		window.setTimeout( function () {
			text.textContent = nextPhrase();
			nextColor();
			box.classList.remove( 'is-fading' );
			busy = false;
		}, 600 );
	} );
}() );
