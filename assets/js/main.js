/**
 * Fresh Consultant: interaksi halaman.
 *
 * 1. Header: menempel saat di-scroll, tombol menu (ponsel/tablet), panel pencarian, submenu,
 *    serta tombol kembali ke atas.
 * 2. Tab halaman detail: penanda tab mengikuti bagian yang sedang dibaca.
 *    Filter daftar pelatihan langsung diterapkan saat pilihan diubah.
 * 3. Notifikasi (toast) sukses/error.
 * 4. Form: validasi per kolom dengan pesan detail, form 3 langkah (Enter = lanjut),
 *    draf isian tersimpan sementara, kirim lewat AJAX.
 * 5. Efek muncul saat di-scroll (dilewati jika pengguna memilih "kurangi animasi").
 *
 * Semua teks dan pesan error berasal dari PHP (fcData), sama dengan validasi di server.
 */
( function () {
	'use strict';

	var data = window.fcData || { messages: {}, text: {} };
	var M = data.messages;
	var T = data.text;
	var body = document.body;

	/** Isi template "%1$s ... %2$d" dengan nilai. */
	function fmt( tpl, a, b ) {
		return String( tpl || '' ).replace( '%1$s', a ).replace( '%1$d', a ).replace( '%2$d', b ).replace( '%d', a );
	}

	/* ------------------------------------------------------------------
	 * 1. Header
	 * ---------------------------------------------------------------- */
	var navToggle = document.querySelector( '.nav-toggle' );
	var searchToggle = document.querySelector( '.search-toggle' );
	var searchPanel = document.getElementById( 'search-panel' );
	var mobileNav = window.matchMedia( '(max-width: 1100px)' );
	var header = document.querySelector( '.site-header' );
	var toTop = document.getElementById( 'to-top' );
	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/** Header putih (bukan transparan di atas foto) saat di-scroll, pencarian terbuka, atau menu ponsel terbuka. */
	function updateHeader() {
		var scrolled = window.scrollY > 10;
		header.classList.toggle( 'is-scrolled', scrolled );
		header.classList.toggle( 'is-solid', scrolled || body.classList.contains( 'nav-open' ) || ( searchPanel && ! searchPanel.hidden ) );
		if ( toTop ) {
			toTop.classList.toggle( 'is-visible', window.scrollY > 600 );
		}
	}

	if ( toTop ) {
		toTop.hidden = false;
		toTop.addEventListener( 'click', function () {
			window.scrollTo( { top: 0, behavior: reduceMotion ? 'auto' : 'smooth' } );
			// Tombol ini hilang di atas halaman; pindahkan fokus ke logo agar pengguna keyboard tidak kehilangan posisi.
			var home = document.querySelector( '.site-header__logo a' );
			if ( home ) {
				home.focus( { preventScroll: true } );
			}
		} );
	}

	function setNav( open ) {
		if ( ! navToggle ) {
			return;
		}
		body.classList.toggle( 'nav-open', open );
		navToggle.setAttribute( 'aria-expanded', String( open ) );
		navToggle.setAttribute( 'aria-label', open ? T.closeMenu : T.openMenu );
		updateHeader();
	}

	function setSearch( open, returnFocus ) {
		if ( ! searchPanel ) {
			return;
		}
		searchPanel.hidden = ! open;
		searchToggle.setAttribute( 'aria-expanded', String( open ) );
		updateHeader();
		if ( open ) {
			setNav( false );
			searchPanel.querySelector( 'input' ).focus();
		} else if ( returnFocus ) {
			searchToggle.focus();
		}
	}

	function closeSubmenus( except ) {
		document.querySelectorAll( '.main-nav .is-open' ).forEach( function ( li ) {
			if ( li !== except ) {
				li.classList.remove( 'is-open' );
				li.querySelector( '.submenu-toggle' ).setAttribute( 'aria-expanded', 'false' );
			}
		} );
	}

	if ( navToggle ) {
		navToggle.addEventListener( 'click', function () {
			var open = ! body.classList.contains( 'nav-open' );
			setNav( open );
			if ( open ) {
				setSearch( false );
			}
		} );
		// Kembali ke layar lebar: panel menu ponsel ditutup.
		mobileNav.addEventListener( 'change', function ( e ) {
			if ( ! e.matches ) {
				setNav( false );
			}
		} );
	}

	if ( searchToggle ) {
		searchToggle.addEventListener( 'click', function () {
			setSearch( searchPanel.hidden );
		} );
	}

	if ( header ) {
		updateHeader();
		window.addEventListener( 'scroll', updateHeader, { passive: true } );
	}

	document.querySelectorAll( '.submenu-toggle' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			var li = btn.parentElement;
			var open = ! li.classList.contains( 'is-open' );
			closeSubmenus( li );
			li.classList.toggle( 'is-open', open );
			btn.setAttribute( 'aria-expanded', String( open ) );
		} );
	} );

	// Klik link pagar (#kontak) di panel menu ponsel: tutup panel agar tujuan terlihat.
	document.querySelectorAll( '.main-nav a, .header-cta' ).forEach( function ( a ) {
		a.addEventListener( 'click', function () {
			setNav( false );
		} );
	} );

	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' !== e.key ) {
			return;
		}
		if ( searchPanel && ! searchPanel.hidden ) {
			setSearch( false, true );
		} else if ( body.classList.contains( 'nav-open' ) ) {
			setNav( false );
			navToggle.focus();
		} else {
			closeSubmenus();
		}
	} );

	document.addEventListener( 'click', function ( e ) {
		if ( ! e.target.closest( '.menu-item-has-children' ) ) {
			closeSubmenus();
		}
	} );

	/* ------------------------------------------------------------------
	 * 2. Tab halaman detail
	 * ---------------------------------------------------------------- */
	var tabLinks = Array.prototype.slice.call( document.querySelectorAll( '.tabs__link' ) );

	function activateTab( id ) {
		tabLinks.forEach( function ( a ) {
			var on = a.getAttribute( 'href' ) === '#' + id;
			a.classList.toggle( 'is-active', on );
			if ( on ) {
				a.setAttribute( 'aria-current', 'true' );
				// Di ponsel daftar tab bisa digeser; pastikan tab aktif terlihat.
				a.parentElement.parentElement.scrollLeft = a.offsetLeft - 24;
			} else {
				a.removeAttribute( 'aria-current' );
			}
		} );
	}

	if ( tabLinks.length && 'IntersectionObserver' in window ) {
		var spy = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					activateTab( entry.target.id );
				}
			} );
		}, { rootMargin: '-25% 0px -65% 0px' } );

		tabLinks.forEach( function ( a ) {
			var section = document.querySelector( a.getAttribute( 'href' ) );
			if ( section ) {
				spy.observe( section );
			}
			a.addEventListener( 'click', function () {
				activateTab( a.getAttribute( 'href' ).slice( 1 ) );
			} );
		} );
	}

	// Filter daftar pelatihan: pilihan baru langsung diterapkan (tombol "Terapkan" hanya ada tanpa JavaScript).
	document.querySelectorAll( '.filters__form select' ).forEach( function ( select ) {
		select.addEventListener( 'change', function () {
			if ( select.form.requestSubmit ) {
				select.form.requestSubmit();
			} else {
				select.form.submit();
			}
		} );
	} );

	/* ------------------------------------------------------------------
	 * 3. Notifikasi (toast)
	 * ---------------------------------------------------------------- */
	var toastRegion;

	function toast( type, title, message ) {
		if ( ! toastRegion ) {
			toastRegion = document.createElement( 'div' );
			toastRegion.className = 'toast-region';
			body.appendChild( toastRegion );
		}
		// Notifikasi dengan judul sama diganti, bukan ditumpuk.
		toastRegion.querySelectorAll( '.toast' ).forEach( function ( old ) {
			if ( old.dataset.title === title || ( 'success' === type && old.classList.contains( 'toast--error' ) ) ) {
				old.remove();
			}
			body.classList.toggle( 'has-toast', toastRegion.children.length > 0 );
		} );

		var el = document.createElement( 'div' );
		el.className = 'toast toast--' + type;
		el.dataset.title = title;
		el.setAttribute( 'role', 'error' === type ? 'alert' : 'status' );
		el.innerHTML = '<div class="toast__body"><p class="toast__title"></p><p class="toast__text"></p></div>' +
			'<button type="button" class="toast__close"><span aria-hidden="true">&times;</span></button>';
		el.querySelector( '.toast__title' ).textContent = title;
		el.querySelector( '.toast__text' ).textContent = message;
		el.querySelector( '.toast__close' ).setAttribute( 'aria-label', T.close );
		function close() {
			el.remove();
			// Tombol "ke atas" disembunyikan selama notifikasi tampil di pojok yang sama.
			body.classList.toggle( 'has-toast', toastRegion.children.length > 0 );
		}
		el.querySelector( '.toast__close' ).addEventListener( 'click', close );
		toastRegion.appendChild( el );
		body.classList.add( 'has-toast' );
		setTimeout( close, 'error' === type ? 9000 : 6000 );
	}

	/* ------------------------------------------------------------------
	 * 4. Form pendaftaran
	 * ---------------------------------------------------------------- */

	/** Pesan error untuk satu kolom, atau '' jika isinya sudah benar. Aturan sama dengan server. */
	function checkField( el ) {
		var v = el.value.trim();
		var label = el.dataset.label;
		var rule = el.dataset.rule;
		var lower = label.toLowerCase();
		var max = el.maxLength > 0 ? el.maxLength : 0;
		var min = el.minLength > 0 ? el.minLength : 0;

		// Isian angka/tanggal yang tidak bisa dibaca browser menghasilkan value kosong.
		if ( el.validity && el.validity.badInput ) {
			return 'date' === rule ? M.date : fmt( M.number, label );
		}
		if ( ! v ) {
			return 'choice' === rule || 'date' === rule ? fmt( M.choose, lower ) : fmt( M.required, label );
		}
		if ( max && v.length > max ) {
			return fmt( M.long, label, max );
		}
		if ( min && v.length < min ) {
			return fmt( M.min, label, min );
		}
		switch ( rule ) {
			case 'name':
				return /^[\p{L}\s.'-]+$/u.test( v ) ? '' : fmt( M.name, label );
			case 'email':
				return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test( v ) ? '' : M.email;
			case 'phone':
				return /^\+?[0-9]{9,15}$/.test( v.replace( /[\s\-().]/g, '' ) ) ? '' : M.phone;
			case 'number':
				return /^\d+$/.test( v ) && +v >= 1 && +v <= 1000 ? '' : fmt( M.number, label );
			case 'date':
				return el.min && v < el.min ? fmt( M.past, label ) : '';
		}
		return '';
	}

	function showError( el, message ) {
		var error = document.getElementById( el.getAttribute( 'aria-describedby' ) );
		el.closest( '.field' ).classList.toggle( 'is-invalid', !! message );
		if ( message ) {
			el.setAttribute( 'aria-invalid', 'true' );
		} else {
			el.removeAttribute( 'aria-invalid' );
		}
		if ( error ) {
			error.textContent = message;
		}
	}

	/** Periksa sekumpulan kolom; kembalikan daftar kolom yang salah. */
	function validate( fields ) {
		return fields.filter( function ( el ) {
			var message = checkField( el );
			showError( el, message );
			return !! message;
		} );
	}

	document.querySelectorAll( '.js-form' ).forEach( function ( form ) {
		var fields = Array.prototype.slice.call( form.querySelectorAll( '[data-rule]' ) );
		var steps = Array.prototype.slice.call( form.querySelectorAll( '.step' ) );
		var isSteps = form.classList.contains( 'js-steps' ) && steps.length > 1;
		var prevBtn = form.querySelector( '[data-step-prev]' );
		var nextBtn = form.querySelector( '[data-step-next]' );
		var submitBtn = form.querySelector( '[data-submit]' );
		var bars = form.querySelectorAll( '.stepper__bar' );
		var current = 0;

		function fieldsOf( index ) {
			return Array.prototype.slice.call( steps[ index ].querySelectorAll( '[data-rule]' ) );
		}

		function showStep( index, focus ) {
			current = index;
			steps.forEach( function ( step, i ) {
				step.hidden = i !== index;
			} );
			bars.forEach( function ( bar, i ) {
				bar.classList.toggle( 'is-done', i <= index );
			} );
			form.querySelector( '.step-count' ).textContent = fmt( T.stepOf, index + 1, steps.length );
			form.querySelector( '.step-name' ).textContent = steps[ index ].querySelector( 'legend' ).textContent;
			prevBtn.hidden = 0 === index;
			nextBtn.hidden = index === steps.length - 1;
			submitBtn.hidden = index !== steps.length - 1;
			if ( focus ) {
				var top = form.getBoundingClientRect().top;
				if ( top < 0 ) {
					form.scrollIntoView( { block: 'start' } );
				}
				fieldsOf( index )[ 0 ].focus( { preventScroll: true } );
			}
		}

		/** Tampilkan error, buka langkahnya, fokus ke kolom pertama yang salah. */
		function reportInvalid( invalid ) {
			if ( isSteps ) {
				var stepIndex = steps.indexOf( invalid[ 0 ].closest( '.step' ) );
				if ( stepIndex !== current ) {
					showStep( stepIndex );
				}
			}
			invalid[ 0 ].focus();
			toast( 'error', T.fixTitle, fmt( T.fixCount, invalid.length ) );
		}

		if ( isSteps ) {
			showStep( 0 );
			form.classList.add( 'is-ready' ); // Lepas aturan CSS sementara yang mencegah kedipan.
			nextBtn.addEventListener( 'click', function () {
				var invalid = validate( fieldsOf( current ) );
				if ( invalid.length ) {
					reportInvalid( invalid );
				} else {
					showStep( current + 1, true );
				}
			} );
			prevBtn.addEventListener( 'click', function () {
				showStep( current - 1, true );
			} );
			// Enter di kolom isian = lanjut ke langkah berikutnya, bukan langsung mengirim form.
			form.addEventListener( 'keydown', function ( e ) {
				if ( 'Enter' === e.key && 'INPUT' === e.target.tagName && current < steps.length - 1 ) {
					e.preventDefault();
					nextBtn.click();
				}
			} );
		}

		// Draf: isian disimpan sementara di tab ini, jadi tidak hilang bila halaman tidak sengaja dimuat ulang.
		var draftKey = isSteps ? 'fc-draft-' + form.elements.form.value : '';
		function clearDraft() {
			try {
				sessionStorage.removeItem( draftKey );
			} catch ( err ) {}
		}
		if ( draftKey ) {
			try {
				var draft = JSON.parse( sessionStorage.getItem( draftKey ) || 'null' );
				var restored = false;
				if ( draft ) {
					fields.forEach( function ( el ) {
						if ( ! el.value && draft[ el.name ] ) {
							el.value = draft[ el.name ];
							restored = true;
						}
					} );
				}
				if ( restored ) {
					toast( 'info', T.draftTitle, T.draftText );
				}
				form.addEventListener( 'input', function () {
					var values = {};
					fields.forEach( function ( el ) {
						if ( el.value ) {
							values[ el.name ] = el.value;
						}
					} );
					sessionStorage.setItem( draftKey, JSON.stringify( values ) );
				} );
				form.addEventListener( 'change', function () {
					form.dispatchEvent( new Event( 'input' ) );
				} );
			} catch ( err ) {
				// Penyimpanan diblokir (mode privat): form tetap berfungsi tanpa draf.
			}
		}

		// Pesan muncul setelah kolom ditinggalkan, lalu hilang begitu isinya diperbaiki.
		fields.forEach( function ( el ) {
			el.addEventListener( 'blur', function () {
				if ( el.value.trim() || el.closest( '.field' ).classList.contains( 'is-invalid' ) ) {
					showError( el, checkField( el ) );
				}
			} );
			el.addEventListener( 'input', function () {
				if ( el.closest( '.field' ).classList.contains( 'is-invalid' ) ) {
					showError( el, checkField( el ) );
				}
			} );
			el.addEventListener( 'change', function () {
				if ( 'SELECT' === el.tagName || 'date' === el.type ) {
					showError( el, checkField( el ) );
				}
			} );
		} );

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var invalid = validate( fields );
			if ( invalid.length ) {
				reportInvalid( invalid );
				return;
			}

			var label = submitBtn.innerHTML;
			submitBtn.disabled = true;
			submitBtn.textContent = T.sending;
			form.setAttribute( 'aria-busy', 'true' );

			fetch( data.ajaxUrl, { method: 'POST', body: new FormData( form ), credentials: 'same-origin' } )
				.then( function ( res ) {
					return res.json();
				} )
				.then( function ( json ) {
					if ( json.success ) {
						showSuccess( json.data.message );
						return;
					}
					var errors = ( json.data && json.data.errors ) || {};
					var bad = fields.filter( function ( el ) {
						showError( el, errors[ el.name ] || '' );
						return !! errors[ el.name ];
					} );
					if ( bad.length ) {
						reportInvalid( bad );
					} else {
						toast( 'error', T.errorTitle, ( json.data && json.data.message ) || T.network );
					}
				} )
				.catch( function () {
					toast( 'error', T.errorTitle, T.network );
				} )
				.then( function () {
					submitBtn.disabled = false;
					submitBtn.innerHTML = label;
					form.removeAttribute( 'aria-busy' );
				} );
		} );

		/** Ganti isi form dengan pesan sukses dan tombol untuk mengisi lagi. */
		function showSuccess( message ) {
			var panel = document.createElement( 'div' );
			panel.className = 'form-success';
			panel.setAttribute( 'role', 'status' );
			panel.setAttribute( 'tabindex', '-1' );
			panel.innerHTML = '<span class="form-success__icon" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>' +
				'<h3 class="form-success__title"></h3><p class="form-success__text"></p>' +
				'<button type="button" class="btn btn--outline"></button>';
			panel.querySelector( '.form-success__title' ).textContent = T.successTitle;
			panel.querySelector( '.form-success__text' ).textContent = message;
			panel.querySelector( 'button' ).textContent = T.again;
			panel.querySelector( 'button' ).addEventListener( 'click', function () {
				form.reset();
				fields.forEach( function ( el ) {
					showError( el, '' );
				} );
				panel.remove();
				form.hidden = false;
				if ( isSteps ) {
					showStep( 0 );
				}
				fields[ 0 ].focus();
			} );

			clearDraft();
			form.hidden = true;
			form.parentNode.insertBefore( panel, form.nextSibling );
			panel.focus();
			toast( 'success', T.successTitle, message );
		}
	} );

	/* ------------------------------------------------------------------
	 * 5. Efek muncul saat di-scroll
	 * ---------------------------------------------------------------- */
	if ( 'IntersectionObserver' in window && ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		var reveal = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-visible' );
					reveal.unobserve( entry.target );
				}
			} );
		}, { rootMargin: '0px 0px -8% 0px' } );

		document.querySelectorAll( '.card, .detail-section, .section-title' ).forEach( function ( el ) {
			// Elemen yang sudah terlihat saat halaman dibuka tidak dianimasikan.
			if ( el.getBoundingClientRect().top < window.innerHeight ) {
				return;
			}
			el.classList.add( 'reveal' );
			reveal.observe( el );
		} );
	}
}() );
