<?php
/**
 * The calendar, quote and enquiry form on each villa page, and the villa cards.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- The calendar, quote and enquiry form ---------- */

function drift_input_num( $name, $label, $value, $min, $max ) {
	return '<div class="cw-f drift-count" data-field="' . esc_attr( $name ) . '"><span class="cw-f__label" id="lbl-' . esc_attr( $name ) . '">' . esc_html( $label ) . '</span><div class="drift-count__ctl"><button type="button" data-step="-1" aria-label="Fewer ' . esc_attr( strtolower( $label ) ) . '">' . cw_icon( 'minus', 16 ) . '</button><input type="number" name="' . esc_attr( $name ) . '" value="' . (int) $value . '" min="' . (int) $min . '" max="' . (int) $max . '" inputmode="numeric" aria-labelledby="lbl-' . esc_attr( $name ) . '"><button type="button" data-step="1" aria-label="More ' . esc_attr( strtolower( $label ) ) . '">' . cw_icon( 'plus', 16 ) . '</button></div><span class="cw-f__error" role="alert"></span></div>';
}

/** The booking widget: one villa ($villa) or a choice of villas. */
function drift_enquiry_html( $villa = 0 ) {
	$villas = drift_villas();
	if ( ! $villas ) {
		return '';
	}
	$get     = function ( $k ) {
		return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	};
	$want    = $get( 'villa' );
	$arrive  = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $get( 'arrive' ) ) ? $get( 'arrive' ) : '';
	$leave   = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $get( 'leave' ) ) ? $get( 'leave' ) : '';
	$adults  = $get( 'adults' ) ? max( 1, (int) $get( 'adults' ) ) : 2;
	$kids    = max( 0, (int) $get( 'children' ) );
	$current = $villa ? get_post( $villa ) : null;
	if ( ! $current && $want ) {
		$current = get_page_by_path( sanitize_title( $want ), OBJECT, 'drift_villa' );
	}
	$html  = '<div class="drift-book" data-drift-book data-arrive="' . esc_attr( $arrive ) . '" data-leave="' . esc_attr( $leave ) . '">';
	$html .= '<form class="cw-form drift-book__form" data-cw-form="stay" novalidate>';
	if ( $villa ) {
		$html .= '<input type="hidden" name="room" value="' . (int) $villa . '" data-drift-villa>';
	} else {
		$html .= '<div class="cw-f cw-f--full" data-field="room"><label class="cw-f__label" for="drift-villa">Villa</label><select id="drift-villa" name="room" data-drift-villa>';
		$html .= '<option value="">Choose a villa</option>';
		foreach ( $villas as $v ) {
			$html .= '<option value="' . (int) $v->ID . '"' . selected( $current && $current->ID === $v->ID, true, false ) . ' data-sleeps="' . drift_n( $v->ID, 'sleeps', 2 ) . '">' . esc_html( $v->post_title . ' · sleeps ' . drift_n( $v->ID, 'sleeps', 2 ) . ' · from ' . drift_usd( drift_rate( $v->ID, 'low' ) ) ) . '</option>';
		}
		$html .= '</select><span class="cw-f__error" role="alert"></span></div>';
	}
	$html .= '<div class="cw-f cw-f--full drift-dates" data-field="arrive"><span class="cw-f__label">Your dates</span>';
	$html .= '<div class="drift-range" aria-live="polite"><button type="button" class="drift-range__end is-active" data-drift-end="arrive"><small>Arrive</small><strong data-drift-show="arrive">Add date</strong></button><span class="drift-range__arrow" aria-hidden="true">' . cw_icon( 'arrow', 16 ) . '</span><button type="button" class="drift-range__end" data-drift-end="leave"><small>Leave</small><strong data-drift-show="leave">Add date</strong></button></div>';
	$html .= '<input type="hidden" name="arrive" value="' . esc_attr( $arrive ) . '" data-drift-arrive><input type="hidden" name="leave" value="' . esc_attr( $leave ) . '" data-drift-leave>';
	$html .= '<div class="drift-cal" data-drift-cal><p class="drift-cal__hint">' . ( $villa ? 'Loading the calendar…' : 'Choose a villa to see free dates.' ) . '</p></div>';
	$html .= '<div class="drift-cal__legend" aria-hidden="true"><span><i class="is-high"></i>High season</span><span><i class="is-festive"></i>Festive</span><span><i class="is-taken"></i>Booked</span></div>';
	$html .= '<span class="cw-f__error" role="alert"></span></div>';
	$html .= '<div class="cw-f cw-f--full" data-field="leave" hidden><span class="cw-f__error" role="alert"></span></div>';
	$html .= '<div class="drift-guests">' . drift_input_num( 'adults', 'Adults', $adults, 1, 12 ) . drift_input_num( 'children', 'Children', $kids, 0, 8 ) . '</div>';
	$html .= '<div class="drift-quote" data-drift-quote hidden></div>';
	$html .= '<div class="drift-more" data-drift-more><div class="cw-form__grid">';
	$html .= cw_input(
		'name',
		'Full name',
		array(
			'required'     => true,
			'autocomplete' => 'name',
			'width'        => 'full',
		)
	);
	$html .= cw_input(
		'email',
		'Email',
		array(
			'type'         => 'email',
			'required'     => true,
			'autocomplete' => 'email',
		)
	);
	$html .= cw_input(
		'phone',
		'Phone or WhatsApp',
		array(
			'type'         => 'tel',
			'autocomplete' => 'tel',
		)
	);
	$html .= cw_input(
		'country',
		'Travelling from',
		array(
			'autocomplete' => 'country-name',
			'placeholder'  => 'Toronto, Canada',
		)
	);
	$html .= cw_input(
		'occasion',
		'Celebrating something?',
		array(
			'type'    => 'select',
			'options' => array(
				''            => 'Nothing in particular',
				'honeymoon'   => 'Honeymoon',
				'anniversary' => 'Anniversary',
				'birthday'    => 'Birthday',
				'family'      => 'Family holiday',
				'friends'     => 'Friends\' trip',
				'work'        => 'Working away',
			),
		)
	);
	$html .= cw_input(
		'arrival',
		'Arriving by',
		array(
			'type'    => 'select',
			'width'   => 'full',
			'options' => array(
				''         => 'Choose one (optional)',
				'kingston' => 'Flight to Kingston (about 2 hours away)',
				'mobay'    => 'Flight to Montego Bay (about 4 hours away)',
				'car'      => 'Driving',
				'unsure'   => 'Not sure yet',
			),
		)
	);
	$html .= '<div class="cw-f cw-f--full"><label class="drift-check"><input type="checkbox" name="transfer" value="1"><span>Arrange an airport transfer for us</span></label></div>';
	$html .= cw_input(
		'message',
		'Anything we should know?',
		array(
			'type'        => 'textarea',
			'width'       => 'full',
			'placeholder' => 'Arrival time, dietary needs, a surprise we can help with…',
		)
	);
	$html .= '</div></div>' . cw_form_traps();
	$html .= '<p class="cw-form__status" role="status"></p><button type="submit" class="cw-btn drift-book__send">Send enquiry</button><p class="drift-book__small">Nothing is charged when you send it. Right after, you can pay the 30% deposit with PayPal’s test sandbox (no real money) to hold the dates, and we reply within a day.</p>';
	$html .= '<noscript><p>The calendar needs JavaScript. Email us your dates and we\'ll reply with a quote.</p></noscript></form></div>';
	return $html;
}

/* ---------- Cards ---------- */

function drift_villa_facts( $id, $short = false ) {
	$facts = array(
		array( 'guests', drift_n( $id, 'sleeps', 2 ) . ' guests' ),
		array( 'bed', drift_n( $id, 'bedrooms', 1 ) . ( 1 === drift_n( $id, 'bedrooms', 1 ) ? ' bedroom' : ' bedrooms' ) ),
		array( 'bath', drift_n( $id, 'baths', 1 ) . ( 1 === drift_n( $id, 'baths', 1 ) ? ' bath' : ' baths' ) ),
	);
	if ( ! $short ) {
		$facts[] = array( 'area', number_format( drift_n( $id, 'size' ) ) . ' sq ft' );
		$views   = drift_views();
		$facts[] = array( 'view', isset( $views[ cw_meta( $id, 'view' ) ] ) ? $views[ cw_meta( $id, 'view' ) ] : '' );
	}
	$html = '<ul class="drift-facts">';
	foreach ( $facts as $f ) {
		$html .= '<li>' . cw_icon( $f[0], 17 ) . '<span>' . esc_html( $f[1] ) . '</span></li>';
	}
	return $html . '</ul>';
}

function drift_villa_card( $v, $result = null ) {
	$link = get_permalink( $v );
	$q    = array();
	foreach ( array( 'arrive', 'leave', 'adults', 'children' ) as $k ) {
		if ( ! empty( $_GET[ $k ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$q[ $k ] = sanitize_text_field( wp_unslash( $_GET[ $k ] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	}
	if ( $q ) {
		$link = add_query_arg( $q, $link ) . '#enquire';
	}
	$state = $result ? ( $result['ok'] ? ' is-free' : ' is-out' ) : '';
	$html  = '<article class="drift-card' . $state . '" data-villa="' . (int) $v->ID . '" data-sleeps="' . drift_n( $v->ID, 'sleeps', 2 ) . '"><a class="drift-card__img" href="' . esc_url( $link ) . '" tabindex="-1" aria-hidden="true">' . cw_post_image( $v->ID, 'large', array( 'alt' => '' ) ) . '</a>';
	$html .= '<div class="drift-card__body"><p class="drift-card__tag">' . esc_html( cw_meta( $v->ID, 'tagline' ) ) . '</p><h3 class="drift-card__title"><a href="' . esc_url( $link ) . '">' . esc_html( $v->post_title ) . '</a></h3>';
	$html .= drift_villa_facts( $v->ID, true );
	if ( $result ) {
		if ( ! $result['ok'] ) {
			$result['message'] = preg_replace( '/^.+ is already booked on the night of (.+?)\. Please choose other dates\.$/', 'Booked on the night of $1', $result['message'] );
			$result['message'] = preg_replace( '/^.+ sleeps up to (\d+) guests\.$/', 'Sleeps up to $1 guests', $result['message'] );
		}
		$html .= '<p class="drift-card__avail' . ( $result['ok'] ? ' is-ok' : '' ) . '">' . cw_icon( $result['ok'] ? 'check' : 'close', 15 ) . esc_html( $result['ok'] ? 'Free · ' . $result['message'] : $result['message'] ) . '</p>';
	}
	$html .= '<p class="drift-card__price"><span>From</span> ' . esc_html( drift_usd( drift_rate( $v->ID, 'low' ) ) ) . ' <span>a night</span></p></div></article>';
	return $html;
}
