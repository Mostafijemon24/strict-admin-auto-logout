/**
 * Nexus Admin Session Security & Session Integrity Control - admin screen interactions.
 * Enhancements only; all security decisions happen server-side.
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		initTimeoutPresets();
		initScopeToggle();
		initUsernameValidation();
		initWarningPreview();
	} );

	// Preset buttons sync the custom timeout input.
	function initTimeoutPresets() {
		var presets = document.getElementById( 'saalsg-presets' );
		var input = document.getElementById( 'saalsg-timeout' );
		if ( ! presets || ! input ) {
			return;
		}
		presets.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( '.saalsg-preset' );
			if ( ! btn ) {
				return;
			}
			var minutes = btn.getAttribute( 'data-minutes' );
			input.value = minutes;
			presets.querySelectorAll( '.saalsg-preset' ).forEach( function ( b ) {
				b.classList.toggle( 'is-active', b === btn );
			} );
		} );
		input.addEventListener( 'input', function () {
			var val = parseInt( input.value, 10 );
			presets.querySelectorAll( '.saalsg-preset' ).forEach( function ( b ) {
				b.classList.toggle( 'is-active', parseInt( b.getAttribute( 'data-minutes' ), 10 ) === val );
			} );
		} );
	}

	// Reveal custom-role checkboxes only for the "custom" scope.
	function initScopeToggle() {
		var box = document.getElementById( 'saalsg-custom-roles' );
		var radios = document.querySelectorAll( '.saalsg-scope-radio' );
		if ( ! box || ! radios.length ) {
			return;
		}
		function sync() {
			var selected = document.querySelector( '.saalsg-scope-radio:checked' );
			box.classList.toggle( 'saalsg-hidden', ! selected || 'custom' !== selected.value );
		}
		radios.forEach( function ( r ) { r.addEventListener( 'change', sync ); } );
		sync();
	}

	// Client-side username format hint (server re-validates authoritatively).
	function initUsernameValidation() {
		var input = document.getElementById( 'saalsg-new-username' );
		var out = document.getElementById( 'saalsg-validation' );
		var submit = document.getElementById( 'saalsg-submit-username' );
		if ( ! input || ! out ) {
			return;
		}
		var pattern = /^[A-Za-z0-9 ._@-]+$/;

		function validate() {
			var val = input.value.trim();
			out.classList.remove( 'is-ok', 'is-error' );
			if ( '' === val ) {
				out.textContent = '';
				if ( submit ) { submit.disabled = true; }
				return;
			}
			if ( ! pattern.test( val ) ) {
				out.textContent = out.getAttribute( 'data-invalid' ) || 'Contains characters that are not allowed.';
				out.classList.add( 'is-error' );
				if ( submit ) { submit.disabled = true; }
				return;
			}
			out.textContent = out.getAttribute( 'data-ok' ) || 'Format looks valid. Uniqueness is verified on the server.';
			out.classList.add( 'is-ok' );
			if ( submit ) { submit.disabled = false; }
		}

		// Localized hint strings.
		out.setAttribute( 'data-invalid', 'The username contains characters that are not allowed.' );
		out.setAttribute( 'data-ok', 'Format looks valid. Uniqueness is verified on the server.' );

		input.addEventListener( 'input', validate );
		validate();
	}

	// Preview the warning dialog UX on the Session Security screen.
	function initWarningPreview() {
		var btn = document.getElementById( 'saalsg-preview-warning' );
		if ( ! btn ) {
			return;
		}
		btn.addEventListener( 'click', function () {
			var secs = 20;
			var overlay = document.createElement( 'div' );
			overlay.id = 'saalsg-warning-overlay';
			overlay.innerHTML =
				'<div class="saalsg-dialog">' +
					'<h2>Session about to expire</h2>' +
					'<p>Preview only — no real session is affected. “Stay logged in” sends a server-verified activity confirmation in live mode.</p>' +
					'<div class="saalsg-countdown"><div class="saalsg-countdown__num">0:20</div><div class="saalsg-countdown__label">until automatic logout</div></div>' +
					'<div class="saalsg-dialog__btns">' +
						'<button type="button" class="button button-primary" data-close>Stay logged in</button>' +
						'<button type="button" class="button" data-close>Log out now</button>' +
					'</div>' +
				'</div>';
			document.body.appendChild( overlay );
			var num = overlay.querySelector( '.saalsg-countdown__num' );
			var iv = setInterval( function () {
				secs--;
				var m = Math.floor( secs / 60 );
				var s = secs % 60;
				num.textContent = m + ':' + ( s < 10 ? '0' + s : s );
				if ( secs <= 10 ) { num.classList.add( 'is-urgent' ); }
				if ( secs <= 0 ) { clearInterval( iv ); close(); }
			}, 1000 );
			function close() {
				clearInterval( iv );
				if ( overlay && overlay.parentNode ) { overlay.parentNode.removeChild( overlay ); }
			}
			overlay.querySelectorAll( '[data-close]' ).forEach( function ( b ) {
				b.addEventListener( 'click', close );
			} );
		} );
	}
}() );
