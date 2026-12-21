/* Bulk Plugin Installer – admin screen. Installs one plugin per request, in order. */
( function () {
	'use strict';

	var cfg = window.BPI;
	if ( ! cfg ) {
		return;
	}
	var t = cfg.i18n;
	var $ = function ( id ) {
		return document.getElementById( id );
	};

	var state = { tab: 'wporg', files: [], running: false, presets: cfg.presets || {} };

	/* ---------- Tabs ---------- */
	document.querySelectorAll( '.bpi-tabs .nav-tab' ).forEach( function ( tab ) {
		tab.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			if ( state.running ) {
				return;
			}
			state.tab = tab.dataset.tab;
			document.querySelectorAll( '.bpi-tabs .nav-tab' ).forEach( function ( el ) {
				el.classList.toggle( 'nav-tab-active', el === tab );
			} );
			document.querySelectorAll( '.bpi-panel' ).forEach( function ( panel ) {
				panel.hidden = panel.id !== 'bpi-tab-' + state.tab;
			} );
		} );
	} );

	/* ---------- Slug parsing (mirrors the PHP side) ---------- */
	function parseSlugs( text ) {
		var seen = {};
		var out = [];
		text.split( /[\s,]+/ ).forEach( function ( item ) {
			item = item.trim().toLowerCase();
			if ( ! item ) {
				return;
			}
			var m = item.match( /wordpress\.org\/plugins?\/([a-z0-9_\-]+)/ ) ||
				item.match( /downloads\.wordpress\.org\/plugin\/([a-z0-9_\-]+?)(?:\.[0-9.]+)?\.zip/ );
			if ( m ) {
				item = m[ 1 ];
			}
			item = item.replace( /[^a-z0-9_\-]/g, '' );
			if ( item && ! seen[ item ] ) {
				seen[ item ] = true;
				out.push( item );
			}
		} );
		return out;
	}

	/* ---------- Presets ---------- */
	function renderPresets( selected ) {
		var select = $( 'bpi-preset-select' );
		select.innerHTML = '';
		var first = document.createElement( 'option' );
		first.value = '';
		first.textContent = t.choose;
		select.appendChild( first );
		Object.keys( state.presets ).forEach( function ( name ) {
			var opt = document.createElement( 'option' );
			opt.value = name;
			opt.textContent = name + ' (' + state.presets[ name ].split( '\n' ).length + ')';
			if ( name === selected ) {
				opt.selected = true;
			}
			select.appendChild( opt );
		} );
	}

	function post( action, data ) {
		var body = data instanceof FormData ? data : new FormData();
		if ( ! ( data instanceof FormData ) ) {
			Object.keys( data || {} ).forEach( function ( k ) {
				body.append( k, data[ k ] );
			} );
		}
		body.append( 'action', action );
		body.append( 'nonce', cfg.nonce );
		return fetch( cfg.ajaxUrl, { method: 'POST', body: body, credentials: 'same-origin' } ).then( function ( r ) {
			return r.text().then( function ( text ) {
				try {
					return JSON.parse( text );
				} catch ( e ) {
					// A plugin printed output (or PHP failed) – try to find the JSON at the end.
					var at = text.lastIndexOf( '{"success"' );
					if ( at !== -1 ) {
						return JSON.parse( text.slice( at ) );
					}
					throw new Error( 'bad-response' );
				}
			} );
		} );
	}

	$( 'bpi-preset-load' ).addEventListener( 'click', function () {
		var name = $( 'bpi-preset-select' ).value;
		if ( name && state.presets[ name ] ) {
			$( 'bpi-slugs' ).value = state.presets[ name ];
		}
	} );

	$( 'bpi-preset-save' ).addEventListener( 'click', function () {
		var slugs = parseSlugs( $( 'bpi-slugs' ).value );
		if ( ! slugs.length ) {
			window.alert( t.nothing );
			return;
		}
		var name = window.prompt( t.presetName, $( 'bpi-preset-select' ).value || '' );
		if ( ! name ) {
			return;
		}
		post( 'bpi_save_preset', { name: name, slugs: slugs.join( '\n' ) } ).then( function ( res ) {
			if ( res.success ) {
				state.presets = res.data.presets;
				renderPresets( name );
			} else {
				window.alert( res.data && res.data.message ? res.data.message : t.network );
			}
		} );
	} );

	$( 'bpi-preset-delete' ).addEventListener( 'click', function () {
		var name = $( 'bpi-preset-select' ).value;
		if ( ! name || ! window.confirm( t.confirmDel ) ) {
			return;
		}
		post( 'bpi_delete_preset', { name: name } ).then( function ( res ) {
			if ( res.success ) {
				state.presets = res.data.presets;
				renderPresets( '' );
			}
		} );
	} );

	$( 'bpi-copy-installed' ).addEventListener( 'click', function () {
		$( 'bpi-slugs' ).value = ( cfg.installed || [] ).join( '\n' );
	} );

	/* ---------- ZIP selection ---------- */
	function addFiles( list ) {
		Array.prototype.forEach.call( list, function ( file ) {
			var dup = state.files.some( function ( f ) {
				return f.name === file.name && f.size === file.size;
			} );
			if ( ! dup ) {
				state.files.push( file );
			}
		} );
		renderFiles();
	}

	function renderFiles() {
		var ul = $( 'bpi-file-list' );
		ul.innerHTML = '';
		state.files.forEach( function ( file, i ) {
			var li = document.createElement( 'li' );
			var label = document.createElement( 'span' );
			label.textContent = file.name + ' · ' + ( file.size / 1048576 ).toFixed( 2 ) + ' MB';
			var rm = document.createElement( 'button' );
			rm.type = 'button';
			rm.className = 'button-link button-link-delete';
			rm.textContent = '×';
			rm.setAttribute( 'aria-label', 'Remove ' + file.name );
			rm.addEventListener( 'click', function () {
				if ( ! state.running ) {
					state.files.splice( i, 1 );
					renderFiles();
				}
			} );
			li.appendChild( label );
			li.appendChild( rm );
			ul.appendChild( li );
		} );
	}

	var input = $( 'bpi-files' );
	var drop = $( 'bpi-drop' );
	input.addEventListener( 'change', function () {
		addFiles( input.files );
		input.value = '';
	} );
	[ 'dragenter', 'dragover' ].forEach( function ( ev ) {
		drop.addEventListener( ev, function ( e ) {
			e.preventDefault();
			drop.classList.add( 'is-over' );
		} );
	} );
	[ 'dragleave', 'drop' ].forEach( function ( ev ) {
		drop.addEventListener( ev, function ( e ) {
			e.preventDefault();
			drop.classList.remove( 'is-over' );
		} );
	} );
	drop.addEventListener( 'drop', function ( e ) {
		if ( e.dataTransfer && e.dataTransfer.files ) {
			addFiles( e.dataTransfer.files );
		}
	} );

	/* ---------- Run queue ---------- */
	function logRow( label ) {
		var li = document.createElement( 'li' );
		li.className = 'is-queued';
		var name = document.createElement( 'strong' );
		name.textContent = label;
		var badge = document.createElement( 'span' );
		badge.className = 'bpi-badge';
		badge.textContent = t.queued;
		var msg = document.createElement( 'span' );
		msg.className = 'bpi-msg';
		li.appendChild( name );
		li.appendChild( badge );
		li.appendChild( msg );
		$( 'bpi-log' ).appendChild( li );
		return {
			set: function ( status, text, title ) {
				li.className = 'is-' + status;
				badge.textContent = t[ status ] || status;
				msg.textContent = text || '';
				if ( title ) {
					name.textContent = title + ' (' + label + ')';
				}
				if ( status === 'working' ) {
					li.scrollIntoView( { block: 'nearest' } );
				}
			},
		};
	}

	function setProgress( done, total ) {
		var wrap = document.querySelector( '.bpi-progress' );
		wrap.hidden = false;
		wrap.firstElementChild.style.width = Math.round( ( done / total ) * 100 ) + '%';
	}

	$( 'bpi-start' ).addEventListener( 'click', function () {
		if ( state.running ) {
			return;
		}
		var jobs = [];
		if ( state.tab === 'wporg' ) {
			parseSlugs( $( 'bpi-slugs' ).value ).forEach( function ( slug ) {
				jobs.push( { label: slug, action: 'bpi_install_slug', slug: slug } );
			} );
		} else {
			state.files.forEach( function ( file ) {
				jobs.push( { label: file.name, action: 'bpi_install_zip', file: file } );
			} );
		}
		if ( ! jobs.length ) {
			window.alert( t.nothing );
			return;
		}

		var activate = $( 'bpi-activate' ) && $( 'bpi-activate' ).checked ? '1' : '';
		var overwrite = $( 'bpi-overwrite' ).checked ? '1' : '';
		var counts = { installed: 0, exists: 0, error: 0 };

		state.running = true;
		$( 'bpi-start' ).disabled = true;
		$( 'bpi-log' ).innerHTML = '';
		$( 'bpi-after' ).hidden = true;
		$( 'bpi-summary' ).textContent = '0 / ' + jobs.length;
		jobs.forEach( function ( job ) {
			job.row = logRow( job.label );
		} );
		setProgress( 0, jobs.length );

		var i = 0;
		( function next() {
			if ( i >= jobs.length ) {
				state.running = false;
				$( 'bpi-start' ).disabled = false;
				$( 'bpi-summary' ).textContent = t.done
					.replace( '%1$d', counts.installed )
					.replace( '%2$d', counts.exists )
					.replace( '%3$d', counts.error );
				$( 'bpi-after' ).hidden = false;
				if ( state.tab === 'zip' ) {
					state.files = [];
					renderFiles();
				}
				return;
			}
			var job = jobs[ i ];
			job.row.set( 'working' );

			var data = new FormData();
			data.append( 'activate', activate );
			data.append( 'overwrite', overwrite );
			data.append( 'network', cfg.network ? '1' : '' );
			if ( job.file ) {
				if ( ! /\.zip$/i.test( job.file.name ) ) {
					finish( { success: false, data: { message: t.notZip } } );
					return;
				}
				if ( cfg.maxUpload && job.file.size > cfg.maxUpload ) {
					finish( { success: false, data: { message: t.tooBig } } );
					return;
				}
				data.append( 'package', job.file, job.file.name );
			} else {
				data.append( 'slug', job.slug );
			}

			post( job.action, data ).then( finish, function () {
				finish( { success: false, data: { message: t.network } } );
			} );

			function finish( res ) {
				var d = res && res.data ? res.data : {};
				var status = res && res.success ? d.status || 'installed' : 'error';
				counts[ status ] = ( counts[ status ] || 0 ) + 1;
				job.row.set( status, d.message || '', d.name || '' );
				i++;
				setProgress( i, jobs.length );
				$( 'bpi-summary' ).textContent = i + ' / ' + jobs.length;
				next();
			}
		} )();
	} );

	window.addEventListener( 'beforeunload', function ( e ) {
		if ( state.running ) {
			e.preventDefault();
			e.returnValue = t.leave;
			return t.leave;
		}
	} );

	renderPresets( '' );
} )();
