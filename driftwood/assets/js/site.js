/* Driftwood Cove: the live availability calendar, the price breakdown, guest counts and the stay enquiry. */
( function () {
	'use strict';
	if ( ! window.cw ) { return; }
	var d = document;
	var DAY = 86400000;
	var iso = function ( t ) { return new Date( t ).toISOString().slice( 0, 10 ); };
	var parse = function ( s ) { var p = s.split( '-' ); return Date.UTC( +p[ 0 ], +p[ 1 ] - 1, +p[ 2 ] ); };
	var add = function ( s, n ) { return iso( parse( s ) + n * DAY ); };
	var nights = function ( a, b ) { return Math.round( ( parse( b ) - parse( a ) ) / DAY ); };
	var fmt = function ( s, opts ) { return new Date( parse( s ) ).toLocaleDateString( 'en-GB', Object.assign( { timeZone: 'UTC' }, opts ) ); };
	var label = function ( s ) { return fmt( s, { weekday: 'short', day: 'numeric', month: 'short' } ); };
	var money = function ( n ) { return 'US$' + Math.round( n ).toLocaleString( 'en-US' ); };
	var season = function ( s ) {
		var md = s.slice( 5 );
		if ( md >= '12-20' || md <= '01-02' ) { return 'festive'; }
		if ( md >= '12-15' || md <= '04-15' ) { return 'high'; }
		return 'low';
	};
	var esc = function ( t ) { var e = d.createElement( 'span' ); e.textContent = t == null ? '' : String( t ); return e.innerHTML; };

	/* ---------- The booking widget ---------- */
	d.querySelectorAll( '[data-drift-book]' ).forEach( function ( root ) {
		var form = root.querySelector( 'form' );
		var villaEl = root.querySelector( '[data-drift-villa]' );
		var calEl = root.querySelector( '[data-drift-cal]' );
		var quoteEl = root.querySelector( '[data-drift-quote]' );
		var arriveIn = root.querySelector( '[data-drift-arrive]' );
		var leaveIn = root.querySelector( '[data-drift-leave]' );
		var datesField = root.querySelector( '.drift-dates' );
		var datesError = datesField.querySelector( '.cw-f__error' );
		var ends = root.querySelectorAll( '[data-drift-end]' );
		var st = { cal: null, taken: {}, arrive: arriveIn.value || root.getAttribute( 'data-arrive' ) || '', leave: leaveIn.value || root.getAttribute( 'data-leave' ) || '', end: 'arrive', month: null, hover: '', quote: null, sending: false };
		var reqId = 0;

		var villa = function () { return villaEl ? villaEl.value : ''; };
		var guests = function () {
			var a = root.querySelector( 'input[name=adults]' ), c = root.querySelector( 'input[name=children]' );
			return { adults: a ? +a.value || 0 : 2, children: c ? +c.value || 0 : 0 };
		};
		var perPage = function () { return calEl.clientWidth < 620 ? 1 : 2; };
		var minFor = function ( s ) { return st.cal ? st.cal.min[ season( s ) ] : 1; };
		var freeRun = function ( a, b ) { for ( var x = a; x < b; x = add( x, 1 ) ) { if ( st.taken[ x ] ) { return x; } } return ''; };

		var setError = function ( msg ) {
			datesField.classList.toggle( 'has-error', !! msg );
			datesError.textContent = msg || '';
		};
		var showEnds = function () {
			root.querySelector( '[data-drift-show=arrive]' ).textContent = st.arrive ? label( st.arrive ) : 'Add date';
			root.querySelector( '[data-drift-show=leave]' ).textContent = st.leave ? label( st.leave ) : 'Add date';
			ends.forEach( function ( b ) { b.classList.toggle( 'is-active', b.getAttribute( 'data-drift-end' ) === st.end ); b.classList.toggle( 'is-set', !! ( b.getAttribute( 'data-drift-end' ) === 'arrive' ? st.arrive : st.leave ) ); } );
			arriveIn.value = st.arrive;
			leaveIn.value = st.leave;
		};

		/* Draw the months. */
		var draw = function () {
			if ( ! st.cal ) { return; }
			var n = perPage();
			var first = st.cal.first, last = st.cal.last;
			if ( ! st.month ) { st.month = ( st.arrive && st.arrive >= first ? st.arrive : first ).slice( 0, 7 ); }
			var firstMonth = first.slice( 0, 7 ), lastMonth = last.slice( 0, 7 );
			var monthAdd = function ( m, k ) { var y = +m.slice( 0, 4 ), mo = +m.slice( 5 ) - 1 + k; y += Math.floor( mo / 12 ); mo = ( ( mo % 12 ) + 12 ) % 12; return y + '-' + ( mo < 9 ? '0' : '' ) + ( mo + 1 ); };
			if ( st.month < firstMonth ) { st.month = firstMonth; }
			if ( monthAdd( st.month, n - 1 ) > lastMonth ) { st.month = monthAdd( lastMonth, 1 - n ); }
			var choosingLeave = st.end === 'leave' && st.arrive;
			var limit = '';
			if ( choosingLeave ) {
				var stop = freeRun( st.arrive, add( st.arrive, st.cal.maxNights ) );
				limit = stop ? stop : add( st.arrive, st.cal.maxNights );
			}
			var rangeEnd = st.leave || ( choosingLeave && st.hover > st.arrive && st.hover <= limit ? st.hover : '' );
			var html = '<div class="drift-cal__nav"><button type="button" class="drift-cal__prev" data-cal-move="-1" aria-label="Earlier months"' + ( st.month <= firstMonth ? ' disabled' : '' ) + '>' + '‹' + '</button>';
			html += '<p class="drift-cal__status" aria-live="polite">' + esc( choosingLeave ? 'Now choose the day you leave. Stays from ' + label( st.arrive ) + ' are at least ' + minFor( st.arrive ) + ' nights.' : 'Choose the day you arrive.' ) + '</p>';
			html += '<button type="button" class="drift-cal__next" data-cal-move="1" aria-label="Later months"' + ( monthAdd( st.month, n - 1 ) >= lastMonth ? ' disabled' : '' ) + '>' + '›' + '</button></div><div class="drift-cal__months">';
			for ( var k = 0; k < n; k++ ) {
				var m = monthAdd( st.month, k );
				var start = m + '-01';
				var lead = ( new Date( parse( start ) ).getUTCDay() + 6 ) % 7;
				var dim = new Date( Date.UTC( +m.slice( 0, 4 ), +m.slice( 5 ), 0 ) ).getUTCDate();
				html += '<div class="drift-month"><p class="drift-month__name">' + esc( fmt( start, { month: 'long', year: 'numeric' } ) ) + '</p><div class="drift-month__grid" role="grid">';
				[ 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su' ].forEach( function ( w ) { html += '<span class="drift-month__wd" aria-hidden="true">' + w + '</span>'; } );
				for ( var i = 0; i < lead; i++ ) { html += '<span></span>'; }
				for ( var day = 1; day <= dim; day++ ) {
					var s = m + '-' + ( day < 10 ? '0' : '' ) + day;
					var cls = [ 'drift-day', 'is-' + season( s ) ];
					var off = false, why = '';
					var night = st.taken[ s ];
					if ( s < first || s > last ) { off = true; cls.push( 'is-past' ); why = 'Not available to book'; }
					if ( choosingLeave ) {
						if ( s <= st.arrive ) { if ( s !== st.arrive ) { off = night || s < first; } }
						else if ( s > limit ) { off = true; cls.push( night ? 'is-taken' : 'is-out' ); why = night ? 'Booked' : 'Past the longest stay or a booked night'; }
						else if ( nights( st.arrive, s ) < minFor( st.arrive ) ) { cls.push( 'is-short' ); why = 'Shorter than the minimum stay'; }
						else if ( night ) { cls.push( 'is-checkout' ); why = 'Leave this day (it is booked from that night)'; }
					} else if ( night ) {
						off = true; cls.push( 'is-taken' ); why = 'Booked';
					}
					if ( st.arrive && s === st.arrive ) { cls.push( 'is-start' ); }
					if ( rangeEnd && s === rangeEnd ) { cls.push( 'is-end' ); }
					if ( st.arrive && rangeEnd && s > st.arrive && s < rangeEnd ) { cls.push( 'is-in' ); }
					var rate = st.cal.rates[ season( s ) ];
					var name = fmt( s, { weekday: 'long', day: 'numeric', month: 'long' } );
					html += '<button type="button" class="' + cls.join( ' ' ) + '" data-date="' + s + '"' + ( off ? ' disabled' : '' ) + ' aria-label="' + esc( name + ( why ? '. ' + why : '' ) + ( off ? '' : '. ' + money( rate ) + ' a night' ) ) + '"' + ( st.arrive === s || st.leave === s ? ' aria-pressed="true"' : '' ) + '><span>' + day + '</span>' + ( off || cls.indexOf( 'is-checkout' ) > -1 ? '' : '<small>' + Math.round( rate ) + '</small>' ) + '</button>';
				}
				html += '</div></div>';
			}
			html += '</div>';
			if ( st.arrive || st.leave ) { html += '<button type="button" class="drift-cal__clear" data-cal-clear>Clear dates</button>'; }
			calEl.innerHTML = html;
		};

		var loadCal = function ( keep ) {
			if ( ! villa() ) {
				st.cal = null; st.taken = {};
				calEl.innerHTML = '<p class="drift-cal__hint">Choose a villa to see free dates.</p>';
				quote();
				return Promise.resolve();
			}
			calEl.classList.add( 'is-loading' );
			return window.cw.get( 'calendar', { villa: villa() } ).then( function ( c ) {
				calEl.classList.remove( 'is-loading' );
				if ( ! c || ! c.taken ) { calEl.innerHTML = '<p class="drift-cal__hint">The calendar could not load. Please try again, or write to us with your dates.</p>'; return; }
				st.cal = c;
				st.taken = {};
				c.taken.forEach( function ( t ) { st.taken[ t ] = true; } );
				var stepper = root.querySelector( 'input[name=adults]' );
				if ( stepper ) { root.querySelectorAll( '.drift-count input' ).forEach( function ( i ) { i.max = c.sleeps; } ); }
				if ( ! keep ) {
					if ( st.arrive && ( st.arrive < c.first || st.taken[ st.arrive ] ) ) { st.arrive = ''; st.leave = ''; }
					if ( st.arrive && st.leave && freeRun( st.arrive, st.leave ) ) { st.leave = ''; }
				}
				st.end = st.arrive && ! st.leave ? 'leave' : 'arrive';
				if ( st.arrive ) { st.month = st.arrive.slice( 0, 7 ); }
				showEnds();
				draw();
				quote();
			} ).catch( function () { calEl.classList.remove( 'is-loading' ); calEl.innerHTML = '<p class="drift-cal__hint">The calendar could not load. Please try again.</p>'; } );
		};

		/* The price. */
		var quote = function () {
			var g = guests();
			st.quote = null;
			if ( ! villa() || ! st.arrive || ! st.leave ) {
				quoteEl.hidden = ! villa();
				quoteEl.innerHTML = villa() && st.cal ? '<p class="drift-quote__hint">From <strong>' + money( st.cal.rates.low ) + '</strong> a night. Pick your dates to see the full price.</p>' : '';
				return;
			}
			var id = ++reqId;
			quoteEl.hidden = false;
			quoteEl.classList.add( 'is-loading' );
			window.cw.get( 'quote', { villa: villa(), arrive: st.arrive, leave: st.leave, adults: g.adults, children: g.children } ).then( function ( q ) {
				if ( id !== reqId ) { return; }
				quoteEl.classList.remove( 'is-loading' );
				if ( ! q || ! q.ok ) {
					quoteEl.innerHTML = '<p class="drift-quote__warn">' + esc( q && q.message ? q.message : 'We could not price those dates.' ) + '</p>';
					return;
				}
				st.quote = q;
				var rows = q.lines.map( function ( l ) { return '<li><span>' + l.nights + ( l.nights === 1 ? ' night' : ' nights' ) + ' × ' + money( l.rate ) + ' <em>' + esc( l.label ) + '</em></span><span>' + money( l.amount ) + '</span></li>'; } ).join( '' );
				quoteEl.innerHTML = '<p class="drift-quote__head"><strong>' + esc( q.name ) + '</strong><span>' + esc( q.when ) + ' · ' + q.nights + ' nights</span></p><ul class="drift-quote__lines">' + rows +
					'<li><span>Cleaning</span><span>' + money( q.cleaning ) + '</span></li><li><span>Service charge (10%)</span><span>' + money( q.service ) + '</span></li></ul>' +
					'<p class="drift-quote__total"><span>Total</span><strong>' + money( q.total ) + '</strong></p><p class="drift-quote__dep">' + money( q.deposit ) + ' deposit to hold the dates once we confirm. Breakfast included.</p>';
			} ).catch( function () { quoteEl.classList.remove( 'is-loading' ); } );
		};

		/* Picking days. */
		var pick = function ( s ) {
			setError( '' );
			if ( st.end === 'leave' && st.arrive && s > st.arrive ) {
				var min = minFor( st.arrive );
				if ( nights( st.arrive, s ) < min ) { setError( 'Stays arriving ' + label( st.arrive ) + ' are at least ' + min + ' nights.' ); return; }
				var clash = freeRun( st.arrive, s );
				if ( clash ) { setError( 'The night of ' + label( clash ) + ' is already booked.' ); return; }
				st.leave = s; st.end = 'arrive';
			} else {
				if ( st.taken[ s ] ) { return; }
				st.arrive = s; st.leave = ''; st.end = 'leave';
			}
			st.hover = '';
			showEnds();
			draw();
			quote();
			if ( st.leave ) { var b = root.querySelector( '[data-drift-end=leave]' ); if ( b ) { b.focus( { preventScroll: true } ); } }
			else { var next = calEl.querySelector( '[data-date="' + add( s, minFor( s ) ) + '"]:not([disabled])' ); if ( next ) { next.focus( { preventScroll: true } ); } }
		};
		calEl.addEventListener( 'click', function ( e ) {
			var b = e.target.closest( '[data-date]' );
			if ( b && ! b.disabled ) { pick( b.getAttribute( 'data-date' ) ); return; }
			var mv = e.target.closest( '[data-cal-move]' );
			if ( mv && ! mv.disabled ) {
				var k = +mv.getAttribute( 'data-cal-move' );
				var y = +st.month.slice( 0, 4 ), mo = +st.month.slice( 5 ) - 1 + k * perPage();
				y += Math.floor( mo / 12 ); mo = ( ( mo % 12 ) + 12 ) % 12;
				st.month = y + '-' + ( mo < 9 ? '0' : '' ) + ( mo + 1 );
				draw();
				var again = calEl.querySelector( '[data-cal-move="' + k + '"]' ); if ( again && ! again.disabled ) { again.focus(); }
				return;
			}
			if ( e.target.closest( '[data-cal-clear]' ) ) { st.arrive = ''; st.leave = ''; st.end = 'arrive'; setError( '' ); showEnds(); draw(); quote(); }
		} );
		calEl.addEventListener( 'mouseover', function ( e ) {
			if ( st.end !== 'leave' || ! st.arrive || st.leave ) { return; }
			var b = e.target.closest( '[data-date]' );
			var h = b && ! b.disabled ? b.getAttribute( 'data-date' ) : '';
			if ( h === st.hover ) { return; }
			st.hover = h;
			calEl.querySelectorAll( '.drift-day' ).forEach( function ( x ) {
				var s = x.getAttribute( 'data-date' );
				x.classList.toggle( 'is-in', !! h && s > st.arrive && s < h );
				x.classList.toggle( 'is-end', !! h && s === h && h > st.arrive );
			} );
		} );
		calEl.addEventListener( 'keydown', function ( e ) {
			var b = e.target.closest( '[data-date]' );
			var steps = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 };
			if ( ! b || ! steps[ e.key ] ) { return; }
			e.preventDefault();
			var to = add( b.getAttribute( 'data-date' ), steps[ e.key ] );
			var t = calEl.querySelector( '[data-date="' + to + '"]' );
			if ( ! t && st.cal && to >= st.cal.first && to <= st.cal.last ) { st.month = to.slice( 0, 7 ); draw(); t = calEl.querySelector( '[data-date="' + to + '"]' ); }
			if ( t ) { t.focus(); }
		} );
		ends.forEach( function ( b ) {
			b.addEventListener( 'click', function () {
				var which = b.getAttribute( 'data-drift-end' );
				if ( which === 'leave' && ! st.arrive ) { which = 'arrive'; }
				st.end = which;
				if ( which === 'leave' && st.leave ) { st.leave = ''; quote(); }
				if ( st[ which ] ) { st.month = st[ which ].slice( 0, 7 ); }
				showEnds(); draw();
				var first = calEl.querySelector( '.drift-day:not([disabled])' ); if ( first ) { first.focus( { preventScroll: true } ); }
			} );
		} );

		/* Guests. */
		root.querySelectorAll( '.drift-count' ).forEach( function ( c ) {
			var input = c.querySelector( 'input' );
			var sync = function () {
				var v = +input.value || 0;
				c.querySelector( '[data-step="-1"]' ).disabled = v <= +input.min;
				c.querySelector( '[data-step="1"]' ).disabled = v >= +input.max;
				var g = guests();
				if ( st.cal && g.adults + g.children > st.cal.sleeps ) {
					c.closest( '.drift-guests' ).setAttribute( 'data-over', 'This villa sleeps up to ' + st.cal.sleeps + ' guests.' );
				} else { c.closest( '.drift-guests' ).removeAttribute( 'data-over' ); }
			};
			c.addEventListener( 'click', function ( e ) {
				var s = e.target.closest( '[data-step]' );
				if ( ! s ) { return; }
				input.value = Math.max( +input.min, Math.min( +input.max, ( +input.value || 0 ) + +s.getAttribute( 'data-step' ) ) );
				root.querySelectorAll( '.drift-count' ).forEach( function ( o ) { o.dispatchEvent( new Event( 'sync' ) ); } );
				quote();
			} );
			c.addEventListener( 'sync', sync );
			input.addEventListener( 'change', function () { input.value = Math.max( +input.min, Math.min( +input.max, +input.value || 0 ) ); sync(); quote(); } );
			sync();
		} );

		if ( villaEl && villaEl.tagName === 'SELECT' ) {
			villaEl.addEventListener( 'change', function () {
				villaEl.closest( '.cw-f' ).classList.remove( 'has-error' );
				st.month = null;
				loadCal( false ).then( function () { root.querySelectorAll( '.drift-count' ).forEach( function ( o ) { o.dispatchEvent( new Event( 'sync' ) ); } ); } );
			} );
		}

		/* Sending. */
		form.addEventListener( 'cw:before', function ( e ) {
			if ( ! villa() ) { e.preventDefault(); var f = villaEl.closest( '.cw-f' ); f.classList.add( 'has-error' ); f.querySelector( '.cw-f__error' ).textContent = 'Please choose a villa.'; villaEl.focus(); return; }
			if ( ! st.arrive || ! st.leave ) {
				e.preventDefault();
				setError( st.arrive ? 'Please choose the day you leave.' : 'Please choose your dates on the calendar.' );
				datesField.scrollIntoView( { behavior: 'smooth', block: 'center' } );
				return;
			}
			st.sending = true;
		} );
		/* If the server says the dates are no longer free, refresh the calendar so the clash shows. */
		var leaveField = root.querySelector( '[data-field=leave]' );
		var onServerError = function () {
			if ( leaveField.classList.contains( 'has-error' ) ) {
				var lm = leaveField.querySelector( '.cw-f__error' ).textContent;
				leaveField.classList.remove( 'has-error' );
				leaveField.querySelector( '.cw-f__error' ).textContent = '';
				setError( lm );
			}
			if ( ! st.sending || ! datesField.classList.contains( 'has-error' ) ) { return; }
			st.sending = false;
			var msg = datesError.textContent;
			var at = /already booked/.test( msg );
			loadCal( ! at ).then( function () {
				if ( at ) { setError( msg ); }
				datesField.scrollIntoView( { behavior: 'smooth', block: 'center' } );
			} );
		};
		new MutationObserver( onServerError ).observe( datesField, { attributes: true, attributeFilter: [ 'class' ] } );
		new MutationObserver( onServerError ).observe( leaveField, { attributes: true, attributeFilter: [ 'class' ] } );
		form.addEventListener( 'submit', function () { setTimeout( function () { if ( ! form.classList.contains( 'is-sending' ) ) { st.sending = false; } }, 0 ); } );
		d.addEventListener( 'cw:sent', function ( e ) {
			if ( e.detail.form !== 'stay' || ! root.contains( d.activeElement ) && ! root.querySelector( '.cw-form__done' ) ) { return; }
			var done = root.querySelector( '.cw-form__done' );
			if ( ! done || ! st.quote ) { return; }
			var q = st.quote;
			var box = d.createElement( 'dl' );
			box.className = 'drift-done';
			box.innerHTML = '<div><dt>Villa</dt><dd>' + esc( q.name ) + '</dd></div><div><dt>Dates</dt><dd>' + esc( q.when ) + '</dd></div><div><dt>Guests</dt><dd>' + q.adults + ' adults' + ( q.children ? ', ' + q.children + ' children' : '' ) + '</dd></div><div><dt>Quote</dt><dd>' + money( q.total ) + '</dd></div>';
			done.appendChild( box );
			root.classList.add( 'is-sent' );
		} );

		var resizeT;
		window.addEventListener( 'resize', function () { clearTimeout( resizeT ); resizeT = setTimeout( draw, 150 ); } );
		showEnds();
		loadCal( false );
	} );

	/* ---------- Search: keep the leaving day after the arrival ---------- */
	d.querySelectorAll( '[data-drift-search]' ).forEach( function ( f ) {
		var a = f.querySelector( '[name=arrive]' ), l = f.querySelector( '[name=leave]' );
		a.addEventListener( 'change', function () {
			if ( ! a.value ) { return; }
			l.min = add( a.value, 1 );
			if ( ! l.value || l.value <= a.value ) { l.value = add( a.value, 3 ); }
		} );
	} );

	/* ---------- Villa photos open in the lightbox from the keyboard too ---------- */
	d.addEventListener( 'click', function ( e ) {
		var b = e.target.closest( '.drift-mosaic__item' );
		if ( b && e.target === b ) { var img = b.querySelector( 'img' ); if ( img ) { img.click(); } }
	} );
} )();
