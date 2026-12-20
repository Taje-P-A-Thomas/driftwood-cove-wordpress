<?php
/**
 * The villas: rooms with seasonal rates, a live availability calendar that knows the nights already
 * held or confirmed, price quotes with a breakdown by season, stay enquiries with clash checks,
 * a photo gallery with a lightbox, guest reviews, a dashboard arrivals list and hotel details for search engines.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'cw_icon_paths', function ( $p ) {
	$p['view']    = 'M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12zM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z';
	$p['shower']  = 'M4 20V8a4 4 0 0 1 8 0M10 8h6M13 11v1M16 11v1M19 11v1M13 15v1M16 15v1M19 15v1';
	$p['palm']    = 'M12 22c0-6 1-10 2-12M14 10c-2-3-6-4-9-2 3 0 6 1 9 2zM14 10c1-3 5-5 8-4-3 1-6 2-8 4zM14 10c-3-1-6 1-7 4 2-2 5-3 7-4zM14 10c3 0 5 3 5 6-1-3-3-5-5-6z';
	$p['moon']    = 'M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z';
	$p['chef']    = 'M6 13a4 4 0 0 1 1-7.9 5 5 0 0 1 10 0A4 4 0 0 1 18 13v7H6zM6 17h12';
	$p['kayak']   = 'M3 15c6 2 12 2 18-6M5 9l14 8M7 7l2 1M17 15l2 1';
	$p['guests']  = 'M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM2 21v-1a6 6 0 0 1 12 0v1M17 11a3 3 0 1 0 0-6M22 21v-1a5 5 0 0 0-4-4.9';
	return $p;
} );

/* ---------- Villas ---------- */

add_action( 'init', function () {
	register_post_type( 'drift_villa', array(
		'labels'        => array( 'name' => 'Villas', 'singular_name' => 'Villa', 'add_new_item' => 'Add a villa', 'edit_item' => 'Edit villa', 'all_items' => 'All villas', 'menu_name' => 'Villas', 'view_item' => 'View villa' ),
		'public'        => true,
		'show_in_rest'  => true,
		'has_archive'   => false,
		'rewrite'       => array( 'slug' => 'villa', 'with_front' => false ),
		'menu_icon'     => 'dashicons-palmtree',
		'menu_position' => 5,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
	) );
} );

function drift_views() {
	return array( 'sea' => 'Sea view', 'cliff' => 'Clifftop, open sea', 'garden' => 'Garden', 'river' => 'River and forest', 'lagoon' => 'Lagoon' );
}

cw_field_box( 'drift_villa', 'Villa details', array(
	'tagline'    => array( 'label' => 'One line about it', 'type' => 'text', 'placeholder' => 'A plunge pool above the reef' ),
	'sleeps'     => array( 'label' => 'Sleeps (guests, children count)', 'type' => 'number', 'step' => 1 ),
	'bedrooms'   => array( 'label' => 'Bedrooms', 'type' => 'number', 'step' => 1 ),
	'baths'      => array( 'label' => 'Bathrooms', 'type' => 'number', 'step' => 1 ),
	'size'       => array( 'label' => 'Size (square feet)', 'type' => 'number', 'step' => 10 ),
	'view'       => array( 'label' => 'View', 'type' => 'select', 'options' => drift_views() ),
	'rate_low'   => array( 'label' => 'Nightly rate, green season (US$)', 'type' => 'number', 'step' => 5, 'help' => 'April 16 to December 14.' ),
	'rate_high'  => array( 'label' => 'Nightly rate, high season (US$)', 'type' => 'number', 'step' => 5, 'help' => 'December 15 to April 15. Festive nights (December 20 to January 2) add 25%.' ),
	'min_nights' => array( 'label' => 'Shortest stay in green season (nights)', 'type' => 'number', 'step' => 1, 'help' => 'High season needs at least 3 nights and festive arrivals at least 5.' ),
	'cleaning'   => array( 'label' => 'Cleaning fee per stay (US$)', 'type' => 'number', 'step' => 5 ),
	'features'   => array( 'label' => 'What\'s included, one per line', 'type' => 'lines' ),
	'gallery'    => array( 'label' => 'Photos', 'type' => 'gallery' ),
	'featured'   => array( 'label' => 'Show on the home page', 'type' => 'toggle' ),
) );

function drift_villas( $args = array() ) {
	return get_posts( array_merge( array( 'post_type' => 'drift_villa', 'numberposts' => 50, 'orderby' => 'menu_order title', 'order' => 'ASC' ), $args ) );
}
function drift_valid_villa( $id ) {
	$p = get_post( absint( $id ) );
	return $p && 'drift_villa' === $p->post_type && 'publish' === $p->post_status ? $p : null;
}
function drift_n( $id, $key, $default = 0 ) {
	return (int) cw_meta( $id, $key, $default );
}
function drift_usd( $n ) {
	return 'US$' . number_format( (float) $n, 0 );
}

/* ---------- Seasons and prices ---------- */

const DRIFT_FESTIVE_UPLIFT = 0.25;
const DRIFT_SERVICE        = 0.10;
const DRIFT_DEPOSIT        = 0.30;
const DRIFT_MAX_NIGHTS     = 28;
const DRIFT_AHEAD_DAYS     = 540;

/** Season of one night, by its date. Festive sits inside high season. */
function drift_season( $date ) {
	$md = substr( $date, 5 );
	if ( $md >= '12-20' || $md <= '01-02' ) {
		return 'festive';
	}
	if ( $md >= '12-15' || $md <= '04-15' ) {
		return 'high';
	}
	return 'low';
}
function drift_season_names() {
	return array( 'low' => 'Green season', 'high' => 'High season', 'festive' => 'Festive' );
}
function drift_rate( $villa, $season ) {
	$low  = drift_n( $villa, 'rate_low' );
	$high = max( $low, drift_n( $villa, 'rate_high', $low ) );
	if ( 'festive' === $season ) {
		return (int) ( round( $high * ( 1 + DRIFT_FESTIVE_UPLIFT ) / 5 ) * 5 );
	}
	return 'high' === $season ? $high : $low;
}
function drift_min_nights( $villa, $arrive ) {
	$base = max( 1, drift_n( $villa, 'min_nights', 2 ) );
	$s    = drift_season( $arrive );
	if ( 'festive' === $s ) {
		return max( $base, 5 );
	}
	return 'high' === $s ? max( $base, 3 ) : $base;
}
function drift_add_days( $date, $n ) {
	return gmdate( 'Y-m-d', strtotime( $date . ' 12:00:00 ' . ( $n < 0 ? '' : '+' ) . $n . ' day' ) );
}
function drift_nights_between( $arrive, $leave ) {
	return (int) round( ( strtotime( $leave . ' 12:00:00' ) - strtotime( $arrive . ' 12:00:00' ) ) / DAY_IN_SECONDS );
}
function drift_date_label( $date, $year = false ) {
	return wp_date( $year ? 'D j M Y' : 'D j M', strtotime( $date . ' 12:00:00' ), new DateTimeZone( 'UTC' ) );
}

/** Nights already taken: stays the team has held or confirmed. */
function drift_taken( $villa, $skip = 0 ) {
	static $cache = array();
	$key = $villa . '-' . $skip;
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$ids = get_posts( array(
		'post_type'   => 'drift_enq',
		'numberposts' => -1,
		'fields'      => 'ids',
		'post_status' => 'publish',
		'exclude'     => $skip ? array( $skip ) : array(),
		'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array( 'key' => '_cw_room', 'value' => (string) $villa ),
			array( 'key' => '_cw_status', 'value' => array( 'held', 'confirmed' ), 'compare' => 'IN' ),
			array( 'key' => '_cw_leave', 'value' => cw_today(), 'compare' => '>' ),
		),
	) );
	$nights = array();
	foreach ( $ids as $id ) {
		$a = cw_entry( $id, 'arrive' );
		$l = cw_entry( $id, 'leave' );
		for ( $d = $a; $d < $l; $d = drift_add_days( $d, 1 ) ) {
			$nights[ $d ] = true;
		}
	}
	return $cache[ $key ] = $nights;
}

/**
 * A full price for a stay, or a WP_Error whose data names the field to fix.
 * Returns nights, a line for each season, the fees, the total and the deposit.
 */
function drift_quote( $villa, $arrive, $leave, $adults = 2, $children = 0 ) {
	$v = drift_valid_villa( $villa );
	$e = function ( $code, $msg, $field ) {
		return new WP_Error( $code, $msg, array( 'fields' => array( $field => $msg ) ) );
	};
	if ( ! $v ) {
		return $e( 'drift_villa', 'Please choose a villa.', 'room' );
	}
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $arrive ) || ! strtotime( $arrive ) ) {
		return $e( 'drift_arrive', 'Please choose the day you arrive.', 'arrive' );
	}
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $leave ) || ! strtotime( $leave ) ) {
		return $e( 'drift_leave', 'Please choose the day you leave.', 'leave' );
	}
	$tomorrow = drift_add_days( cw_today(), 1 );
	if ( $arrive < $tomorrow ) {
		return $e( 'drift_arrive', 'Arrivals can be from tomorrow onwards. For tonight, please call us.', 'arrive' );
	}
	if ( $arrive > drift_add_days( cw_today(), DRIFT_AHEAD_DAYS ) ) {
		return $e( 'drift_arrive', 'We take enquiries up to 18 months ahead.', 'arrive' );
	}
	$nights = drift_nights_between( $arrive, $leave );
	if ( $nights < 1 ) {
		return $e( 'drift_leave', 'Your leaving day needs to be after your arrival.', 'leave' );
	}
	if ( $nights > DRIFT_MAX_NIGHTS ) {
		return $e( 'drift_leave', 'For stays over four weeks, please write to us for a long-stay rate.', 'leave' );
	}
	$min = drift_min_nights( $v->ID, $arrive );
	if ( $nights < $min ) {
		return $e( 'drift_short', sprintf( 'Stays arriving then are at least %d nights.', $min ), 'leave' );
	}
	$adults   = max( 0, (int) $adults );
	$children = max( 0, (int) $children );
	if ( $adults < 1 ) {
		return $e( 'drift_guests', 'At least one adult needs to stay.', 'adults' );
	}
	$sleeps = drift_n( $v->ID, 'sleeps', 2 );
	if ( $adults + $children > $sleeps ) {
		return $e( 'drift_guests', sprintf( '%s sleeps up to %d guests.', $v->post_title, $sleeps ), 'adults' );
	}
	$taken = drift_taken( $v->ID );
	$lines = array();
	$sub   = 0;
	for ( $d = $arrive; $d < $leave; $d = drift_add_days( $d, 1 ) ) {
		if ( isset( $taken[ $d ] ) ) {
			return $e( 'drift_taken', sprintf( '%s is already booked on the night of %s. Please choose other dates.', $v->post_title, drift_date_label( $d ) ), 'arrive' );
		}
		$s    = drift_season( $d );
		$rate = drift_rate( $v->ID, $s );
		$k    = $s . '-' . $rate;
		if ( ! isset( $lines[ $k ] ) ) {
			$lines[ $k ] = array( 'season' => $s, 'label' => drift_season_names()[ $s ], 'rate' => $rate, 'nights' => 0, 'amount' => 0 );
		}
		++$lines[ $k ]['nights'];
		$lines[ $k ]['amount'] += $rate;
		$sub                   += $rate;
	}
	$clean   = drift_n( $v->ID, 'cleaning', 0 );
	$service = (int) round( ( $sub + $clean ) * DRIFT_SERVICE );
	$total   = $sub + $clean + $service;
	return array(
		'villa'    => $v->ID,
		'name'     => $v->post_title,
		'arrive'   => $arrive,
		'leave'    => $leave,
		'nights'   => $nights,
		'adults'   => $adults,
		'children' => $children,
		'lines'    => array_values( $lines ),
		'stay'     => $sub,
		'cleaning' => $clean,
		'service'  => $service,
		'total'    => $total,
		'deposit'  => (int) round( $total * DRIFT_DEPOSIT ),
		'when'     => drift_date_label( $arrive ) . ' to ' . drift_date_label( $leave, true ),
	);
}

/* ---------- Public data for the calendar and search ---------- */

add_action( 'rest_api_init', function () {
	register_rest_route( 'drift/v1', '/calendar', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $r ) {
			$v = drift_valid_villa( $r->get_param( 'villa' ) );
			if ( ! $v ) {
				return new WP_Error( 'drift_villa', 'Choose a villa first.', array( 'status' => 400 ) );
			}
			return array(
				'villa'    => $v->ID,
				'name'     => $v->post_title,
				'today'    => cw_today(),
				'first'    => drift_add_days( cw_today(), 1 ),
				'last'     => drift_add_days( cw_today(), DRIFT_AHEAD_DAYS ),
				'taken'    => array_keys( drift_taken( $v->ID ) ),
				'rates'    => array( 'low' => drift_rate( $v->ID, 'low' ), 'high' => drift_rate( $v->ID, 'high' ), 'festive' => drift_rate( $v->ID, 'festive' ) ),
				'min'      => array( 'low' => drift_min_nights( $v->ID, '2026-06-01' ), 'high' => drift_min_nights( $v->ID, '2026-02-01' ), 'festive' => drift_min_nights( $v->ID, '2026-12-25' ) ),
				'maxNights' => DRIFT_MAX_NIGHTS,
				'sleeps'   => drift_n( $v->ID, 'sleeps', 2 ),
			);
		},
	) );
	register_rest_route( 'drift/v1', '/quote', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $r ) {
			$q = drift_quote( $r->get_param( 'villa' ), (string) $r->get_param( 'arrive' ), (string) $r->get_param( 'leave' ), $r->get_param( 'adults' ) ?? 2, $r->get_param( 'children' ) ?? 0 );
			if ( is_wp_error( $q ) ) {
				$f = $q->get_error_data()['fields'];
				return array( 'ok' => false, 'message' => $q->get_error_message(), 'field' => key( $f ) );
			}
			return array( 'ok' => true ) + $q;
		},
	) );
	register_rest_route( 'drift/v1', '/search', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $r ) {
			return drift_search( (string) $r->get_param( 'arrive' ), (string) $r->get_param( 'leave' ), (int) ( $r->get_param( 'adults' ) ?? 2 ), (int) ( $r->get_param( 'children' ) ?? 0 ) );
		},
	) );
} );

/** Every villa for some dates: free with a price, or why not. */
function drift_search( $arrive, $leave, $adults, $children ) {
	$out = array();
	foreach ( drift_villas() as $v ) {
		$q     = drift_quote( $v->ID, $arrive, $leave, $adults, $children );
		$out[] = is_wp_error( $q )
			? array( 'villa' => $v->ID, 'ok' => false, 'code' => $q->get_error_code(), 'message' => $q->get_error_message() )
			: array( 'villa' => $v->ID, 'ok' => true, 'total' => $q['total'], 'nights' => $q['nights'], 'message' => drift_usd( $q['total'] ) . ' for ' . $q['nights'] . ' nights' );
	}
	return $out;
}

/* ---------- Enquiries ---------- */

cw_register_form( 'stay', array(
	'post_type' => 'drift_enq',
	'label'     => 'Stay enquiries',
	'singular'  => 'Stay enquiry',
	'icon'      => 'dashicons-calendar-alt',
	'statuses'  => array( 'new' => 'New enquiry', 'held' => 'Dates held', 'confirmed' => 'Confirmed (deposit paid)', 'declined' => 'Declined', 'cancelled' => 'Cancelled' ),
	'columns'   => array( 'villa', 'arrive', 'leave', 'nights', 'total' ),
	'fields'    => array(
		'room'     => array( 'label' => 'Villa ID', 'type' => 'number', 'required' => true, 'error' => 'Please choose a villa.' ),
		'villa'    => array( 'label' => 'Villa', 'type' => 'computed' ),
		'arrive'   => array( 'label' => 'Arrive', 'type' => 'date', 'required' => true, 'error' => 'Please choose the day you arrive.' ),
		'leave'    => array( 'label' => 'Leave', 'type' => 'date', 'required' => true, 'error' => 'Please choose the day you leave.' ),
		'adults'   => array( 'label' => 'Adults', 'type' => 'number', 'required' => true, 'error' => 'How many adults?' ),
		'children' => array( 'label' => 'Children', 'type' => 'number' ),
		'nights'   => array( 'label' => 'Nights', 'type' => 'computed' ),
		'total'    => array( 'label' => 'Quoted total (US$)', 'type' => 'computed' ),
		'name'     => array( 'label' => 'Name', 'required' => true, 'error' => 'Please tell us your name.' ),
		'email'    => array( 'label' => 'Email', 'type' => 'email', 'required' => true, 'error' => 'We need an email to reply to.' ),
		'phone'    => array( 'label' => 'Phone or WhatsApp' ),
		'country'  => array( 'label' => 'Travelling from' ),
		'occasion' => array( 'label' => 'Occasion', 'type' => 'select', 'options' => array( '' => '', 'honeymoon' => 'Honeymoon', 'anniversary' => 'Anniversary', 'birthday' => 'Birthday', 'family' => 'Family holiday', 'friends' => 'Friends\' trip', 'work' => 'Working away' ) ),
		'arrival'  => array( 'label' => 'Arriving by', 'type' => 'select', 'options' => array( '' => '', 'kingston' => 'Flight to Kingston', 'mobay' => 'Flight to Montego Bay', 'car' => 'Driving', 'unsure' => 'Not sure yet' ) ),
		'transfer' => array( 'label' => 'Airport transfer wanted', 'type' => 'checkbox' ),
		'message'  => array( 'label' => 'Message', 'type' => 'textarea' ),
	),
	'validate'  => function ( $d ) {
		$q = drift_quote( $d['room'], $d['arrive'], $d['leave'], $d['adults'], $d['children'] );
		if ( is_wp_error( $q ) ) {
			return $q;
		}
		$d['room']     = $q['villa'];
		$d['villa']    = $q['name'];
		$d['adults']   = $q['adults'];
		$d['children'] = $q['children'];
		$d['nights']   = $q['nights'];
		$d['total']    = $q['total'];
		$d['_when']    = $q['when'];
		$lines         = array_map( function ( $l ) {
			return $l['nights'] . ' × ' . $l['label'] . ' at ' . drift_usd( $l['rate'] ) . ' = ' . drift_usd( $l['amount'] );
		}, $q['lines'] );
		$d['_summary'] = 'Villa: ' . $q['name'] . "\nDates: " . $q['when'] . ' (' . $q['nights'] . " nights)\nGuests: " . $q['adults'] . ' adults, ' . $q['children'] . " children\n" . implode( "\n", $lines ) . "\nCleaning: " . drift_usd( $q['cleaning'] ) . "\nService 10%: " . drift_usd( $q['service'] ) . "\nTotal: " . drift_usd( $q['total'] ) . ' (deposit ' . drift_usd( $q['deposit'] ) . ')';
		return $d;
	},
	'title'     => function ( $d ) {
		return $d['arrive'] . ' · ' . $d['villa'] . ' · ' . $d['name'];
	},
	'confirm'   => function ( $d ) {
		return "Hi {$d['name']},\n\nThank you for your enquiry about {$d['villa']}, {$d['_when']} ({$d['nights']} nights). The quote comes to about " . drift_usd( $d['total'] ) . ".\n\nWe'll reply within a day to confirm the dates. To secure them we ask for a 30% deposit; the rest is due 30 days before you arrive.\n\nWarmly,\n" . cw_biz( 'name' ) . "\n" . cw_biz( 'address' ) . ', ' . cw_biz( 'city' );
	},
	'success'   => function ( $d ) {
		return 'Thank you, ' . strtok( $d['name'], ' ' ) . '. Your enquiry for ' . $d['villa'] . ', ' . $d['_when'] . ', has reached us. We\'ll reply to ' . $d['email'] . ' within a day to confirm.';
	},
) );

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
	$html .= cw_input( 'name', 'Full name', array( 'required' => true, 'autocomplete' => 'name', 'width' => 'full' ) );
	$html .= cw_input( 'email', 'Email', array( 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ) );
	$html .= cw_input( 'phone', 'Phone or WhatsApp', array( 'type' => 'tel', 'autocomplete' => 'tel' ) );
	$html .= cw_input( 'country', 'Travelling from', array( 'autocomplete' => 'country-name', 'placeholder' => 'Toronto, Canada' ) );
	$html .= cw_input( 'occasion', 'Celebrating something?', array( 'type' => 'select', 'options' => array( '' => 'Nothing in particular', 'honeymoon' => 'Honeymoon', 'anniversary' => 'Anniversary', 'birthday' => 'Birthday', 'family' => 'Family holiday', 'friends' => 'Friends\' trip', 'work' => 'Working away' ) ) );
	$html .= cw_input( 'arrival', 'Arriving by', array( 'type' => 'select', 'width' => 'full', 'options' => array( '' => 'Choose one (optional)', 'kingston' => 'Flight to Kingston (about 2 hours away)', 'mobay' => 'Flight to Montego Bay (about 4 hours away)', 'car' => 'Driving', 'unsure' => 'Not sure yet' ) ) );
	$html .= '<div class="cw-f cw-f--full"><label class="drift-check"><input type="checkbox" name="transfer" value="1"><span>Arrange an airport transfer for us</span></label></div>';
	$html .= cw_input( 'message', 'Anything we should know?', array( 'type' => 'textarea', 'width' => 'full', 'placeholder' => 'Arrival time, dietary needs, a surprise we can help with…' ) );
	$html .= '</div></div>' . cw_form_traps();
	$html .= '<p class="cw-form__status" role="status"></p><button type="submit" class="cw-btn drift-book__send">Send enquiry</button><p class="drift-book__small">Nothing is charged now. We reply within a day to confirm, then ask for a 30% deposit.</p>';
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
	$link  = get_permalink( $v );
	$q     = array();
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

/* ---------- Blocks ---------- */

cw_block( 'search', array(
	'title'       => 'Availability search',
	'description' => 'Dates and guests; shows which villas are free and the price.',
	'icon'        => 'calendar',
	'align'       => array( 'wide' ),
	'render'      => function () {
		$g   = function ( $k, $d = '' ) {
			return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : $d; // phpcs:ignore WordPress.Security.NonceVerification
		};
		$min = drift_add_days( cw_today(), 1 );
		$max = drift_add_days( cw_today(), DRIFT_AHEAD_DAYS );
		$html  = '<form class="drift-search" action="' . esc_url( home_url( '/villas/' ) ) . '" method="get" data-drift-search>';
		$html .= '<label class="drift-search__f"><span>Arrive</span><input type="date" name="arrive" required min="' . esc_attr( $min ) . '" max="' . esc_attr( $max ) . '" value="' . esc_attr( $g( 'arrive' ) ) . '"></label>';
		$html .= '<label class="drift-search__f"><span>Leave</span><input type="date" name="leave" required min="' . esc_attr( drift_add_days( $min, 1 ) ) . '" max="' . esc_attr( $max ) . '" value="' . esc_attr( $g( 'leave' ) ) . '"></label>';
		$html .= '<label class="drift-search__f"><span>Adults</span><select name="adults">';
		for ( $i = 1; $i <= 9; $i++ ) {
			$html .= '<option' . selected( (int) $g( 'adults', 2 ), $i, false ) . '>' . $i . '</option>';
		}
		$html .= '</select></label><label class="drift-search__f"><span>Children</span><select name="children">';
		for ( $i = 0; $i <= 6; $i++ ) {
			$html .= '<option' . selected( (int) $g( 'children', 0 ), $i, false ) . '>' . $i . '</option>';
		}
		return $html . '</select></label><button type="submit" class="cw-btn">' . cw_icon( 'search', 18 ) . 'Check availability</button></form>';
	},
) );

cw_block( 'villas', array(
	'title'       => 'Villas',
	'description' => 'Villa cards. With dates in the address, each card says whether it is free and the price.',
	'icon'        => 'home',
	'align'       => array( 'wide' ),
	'controls'    => array( 'show' => array( 'type' => 'select', 'label' => 'Show', 'default' => 'all', 'options' => array( 'all' => 'All villas', 'featured' => 'Home page picks' ) ) ),
	'render'      => function ( $a ) {
		$villas = drift_villas();
		if ( 'featured' === $a['show'] ) {
			$villas = array_values( array_filter( $villas, function ( $v ) {
				return cw_meta( $v->ID, 'featured' );
			} ) );
		}
		$arrive  = isset( $_GET['arrive'] ) ? sanitize_text_field( wp_unslash( $_GET['arrive'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$leave   = isset( $_GET['leave'] ) ? sanitize_text_field( wp_unslash( $_GET['leave'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$results = array();
		$head    = '';
		if ( 'all' === $a['show'] && $arrive && $leave ) {
			$adults   = isset( $_GET['adults'] ) ? (int) $_GET['adults'] : 2; // phpcs:ignore WordPress.Security.NonceVerification
			$children = isset( $_GET['children'] ) ? (int) $_GET['children'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
			foreach ( drift_search( $arrive, $leave, $adults, $children ) as $r ) {
				$results[ $r['villa'] ] = $r;
			}
			$free = count( array_filter( $results, function ( $r ) {
				return $r['ok'];
			} ) );
			usort( $villas, function ( $x, $y ) use ( $results ) {
				return (int) ! $results[ $x->ID ]['ok'] - (int) ! $results[ $y->ID ]['ok'];
			} );
			$nights = drift_nights_between( $arrive, $leave );
			$head   = '<p class="drift-results" role="status"><strong>' . ( $free ? $free . ' of ' . count( $villas ) . ( 1 === $free ? ' villas is free' : ' villas are free' ) : 'No villa is free' ) . '</strong> for ' . esc_html( $nights > 0 && strtotime( $arrive ) ? drift_date_label( $arrive ) . ' to ' . drift_date_label( $leave ) . ', ' . $adults . ( 1 === $adults ? ' adult' : ' adults' ) . ( $children ? ' and ' . $children . ( 1 === $children ? ' child' : ' children' ) : '' ) : 'those dates' ) . '. <a href="' . esc_url( home_url( '/villas/' ) ) . '">Clear dates</a></p>';
		}
		$html = '<div class="drift-villas">' . $head . '<div class="drift-cards' . ( 'featured' === $a['show'] ? ' drift-cards--home' : '' ) . '">';
		foreach ( $villas as $v ) {
			$html .= drift_villa_card( $v, isset( $results[ $v->ID ] ) ? $results[ $v->ID ] : null );
		}
		return $html . '</div></div>';
	},
) );

cw_block( 'villa', array(
	'title'   => 'Villa page',
	'icon'    => 'home',
	'context' => true,
	'align'   => array( 'wide', 'full' ),
	'render'  => function ( $a, $c, $block ) {
		$id = cw_block_post_id( $block );
		if ( ! $id || 'drift_villa' !== get_post_type( $id ) ) {
			return '<p>Open a villa to see this block.</p>';
		}
		$photos = cw_gallery_ids( $id );
		$html   = '<div class="drift-villa">';
		$html  .= '<header class="drift-villa__head"><p class="eyebrow"><a href="' . esc_url( home_url( '/villas/' ) ) . '">The villas</a></p><h1 class="drift-villa__title">' . esc_html( get_the_title( $id ) ) . '</h1><p class="drift-villa__tag">' . esc_html( cw_meta( $id, 'tagline' ) ) . '</p>' . drift_villa_facts( $id ) . '</header>';
		if ( $photos ) {
			$html .= '<div class="drift-mosaic" data-cw-lightbox>';
			foreach ( array_slice( $photos, 0, 5 ) as $i => $pid ) {
				$alt   = get_post_meta( $pid, '_wp_attachment_image_alt', true );
				$html .= '<button type="button" class="drift-mosaic__item drift-mosaic__item--' . $i . '" aria-label="' . esc_attr( 'View photo: ' . $alt ) . '">' . wp_get_attachment_image( $pid, 0 === $i ? 'full' : 'large', false, array( 'loading' => 0 === $i ? 'eager' : 'lazy', 'data-full' => wp_get_attachment_image_url( $pid, 'full' ) ) ) . '</button>';
			}
			$html .= '</div>';
		}
		$html .= '<div class="drift-villa__body"><div class="drift-villa__main"><div class="drift-prose">' . apply_filters( 'the_content', get_post_field( 'post_content', $id ) ) . '</div>'; // phpcs:ignore
		$feat  = cw_lines( cw_meta( $id, 'features' ) );
		if ( $feat ) {
			$html .= '<h2 class="drift-h">In the villa</h2><ul class="drift-features">';
			foreach ( $feat as $f ) {
				$html .= '<li>' . cw_icon( 'check', 16 ) . esc_html( $f ) . '</li>';
			}
			$html .= '</ul>';
		}
		$html .= '<h2 class="drift-h">Rates</h2><table class="drift-rates drift-rates--one"><thead><tr><th scope="col">Season</th><th scope="col">Dates</th><th scope="col">A night</th><th scope="col">Shortest stay</th></tr></thead><tbody>';
		foreach ( array( 'low' => array( 'Apr 16 to Dec 14', '2026-06-01' ), 'high' => array( 'Dec 15 to Apr 15', '2026-02-01' ), 'festive' => array( 'Dec 20 to Jan 2', '2026-12-25' ) ) as $s => $info ) {
			$html .= '<tr><th scope="row">' . esc_html( drift_season_names()[ $s ] ) . '</th><td>' . esc_html( $info[0] ) . '</td><td>' . esc_html( drift_usd( drift_rate( $id, $s ) ) ) . '</td><td>' . (int) drift_min_nights( $id, $info[1] ) . ' nights</td></tr>';
		}
		$html .= '</tbody></table><p class="drift-note">Plus a ' . esc_html( drift_usd( drift_n( $id, 'cleaning' ) ) ) . ' cleaning fee per stay and a 10% service charge. Check-in from 3 PM, check-out by 11 AM.</p>';
		$html .= '</div><aside class="drift-villa__side" id="enquire"><h2 class="drift-side__title">Check dates and enquire</h2>' . drift_enquiry_html( $id ) . '</aside></div></div>';
		return $html;
	},
) );

cw_block( 'enquire', array(
	'title'       => 'Stay enquiry',
	'description' => 'Choose a villa, pick dates on a live calendar, see the price and send an enquiry.',
	'icon'        => 'calendar',
	'align'       => array( 'wide' ),
	'render'      => function () {
		return '<div class="drift-enquire">' . drift_enquiry_html( 0 ) . '</div>';
	},
) );

cw_block( 'rates', array(
	'title'  => 'Rates table',
	'icon'   => 'chart',
	'align'  => array( 'wide' ),
	'render' => function () {
		$html = '<div class="drift-table-wrap"><table class="drift-rates"><thead><tr><th scope="col">Villa</th><th scope="col">Sleeps</th><th scope="col">Green season<small>Apr 16 to Dec 14</small></th><th scope="col">High season<small>Dec 15 to Apr 15</small></th><th scope="col">Festive<small>Dec 20 to Jan 2</small></th></tr></thead><tbody>';
		foreach ( drift_villas() as $v ) {
			$html .= '<tr><th scope="row"><a href="' . esc_url( get_permalink( $v ) ) . '">' . esc_html( $v->post_title ) . '</a></th><td>' . drift_n( $v->ID, 'sleeps', 2 ) . '</td>';
			foreach ( array( 'low', 'high', 'festive' ) as $s ) {
				$html .= '<td>' . esc_html( drift_usd( drift_rate( $v->ID, $s ) ) ) . '</td>';
			}
			$html .= '</tr>';
		}
		return $html . '</tbody></table></div><p class="drift-note">Rates are per villa, per night, in US dollars. A cleaning fee and a 10% service charge are added once. Breakfast is included in every villa.</p>';
	},
) );

function drift_gallery_items() {
	return array(
		array( 'hero', 'The cove at sunset', 'cove' ),
		array( 'beach', 'The beach below the villas', 'cove' ),
		array( 'pool', 'The infinity pool at the Cliff House', 'villas' ),
		array( 'sea-grape-1', 'Sea Grape Villa from the garden', 'villas' ),
		array( 'treehouse-1', 'The Breadfruit Treehouse', 'villas' ),
		array( 'breakfast', 'Breakfast on the veranda', 'food' ),
		array( 'dinner', 'Dinner by the water', 'food' ),
		array( 'raft', 'Rafting on the Rio Grande', 'around' ),
		array( 'lagoon', 'The Blue Lagoon', 'around' ),
		array( 'cliff-house-2', 'Inside the Cliff House', 'villas' ),
	);
}
cw_block( 'gallery', array(
	'title'  => 'Photo gallery',
	'icon'   => 'grid',
	'align'  => array( 'wide' ),
	'render' => function () {
		$groups = array( 'all' => 'Everything', 'cove' => 'The cove', 'villas' => 'Villas', 'food' => 'Food', 'around' => 'Around Portland' );
		$html   = '<div class="drift-gallery" data-cw-tabs><div class="drift-tabs" role="tablist" aria-label="Photo groups">';
		$first  = true;
		foreach ( $groups as $k => $l ) {
			$html .= '<button type="button" role="tab" data-tab="' . esc_attr( $k ) . '" aria-selected="' . ( $first ? 'true' : 'false' ) . '" tabindex="' . ( $first ? '0' : '-1' ) . '"' . ( $first ? ' class="is-active"' : '' ) . '>' . esc_html( $l ) . '</button>';
			$first = false;
		}
		$html .= '</div><div class="drift-gallery__grid" data-cw-lightbox>';
		foreach ( drift_gallery_items() as $i => $g ) {
			$id = cw_img_id( $g[0] );
			if ( ! $id ) {
				continue;
			}
			$html .= '<figure class="drift-gallery__item drift-gallery__item--' . ( $i % 5 ) . '" data-panel="' . esc_attr( $g[2] ) . '">' . wp_get_attachment_image( $id, 'large', false, array( 'alt' => $g[1], 'loading' => 'lazy', 'data-full' => wp_get_attachment_image_url( $id, 'full' ) ) ) . '<figcaption>' . esc_html( $g[1] ) . '</figcaption></figure>';
		}
		return $html . '</div></div>';
	},
) );

function drift_reviews() {
	return array(
		array( 'We woke to the sea every morning and fell asleep to tree frogs. Marcia\'s breakfast alone is worth the flight.', 'Hannah and Theo', 'Sea Grape Villa · London' ),
		array( 'Three generations, one house, no arguments. The lagoon kayaks kept the kids busy for a week.', 'The Okafor family', 'Lagoon House · Toronto' ),
		array( 'The treehouse is pure magic. Rafting down the Rio Grande with Desmond was the highlight of our honeymoon.', 'Priya and Sam', 'The Breadfruit Treehouse · New York' ),
	);
}
cw_block( 'reviews', array(
	'title'  => 'Guest reviews',
	'icon'   => 'star',
	'align'  => array( 'wide' ),
	'render' => function () {
		$html = '<div class="drift-reviews">';
		foreach ( drift_reviews() as $r ) {
			$html .= '<figure class="drift-review"><blockquote><p>' . esc_html( $r[0] ) . '</p></blockquote><figcaption><strong>' . esc_html( $r[1] ) . '</strong><span>' . esc_html( $r[2] ) . '</span></figcaption></figure>';
		}
		return $html . '</div><p class="drift-note drift-note--center">Sample reviews written for this concept website.</p>';
	},
) );

/* ---------- Arrivals on the dashboard ---------- */

add_action( 'wp_dashboard_setup', function () {
	wp_add_dashboard_widget( 'drift_arrivals', 'Arrivals in the next two weeks', function () {
		$ids = get_posts( array(
			'post_type'   => 'drift_enq',
			'numberposts' => 30,
			'fields'      => 'ids',
			'meta_key'    => '_cw_arrive',
			'orderby'     => 'meta_value',
			'order'       => 'ASC',
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array( 'key' => '_cw_arrive', 'value' => array( cw_today(), drift_add_days( cw_today(), 14 ) ), 'compare' => 'BETWEEN' ),
				array( 'key' => '_cw_status', 'value' => array( 'held', 'confirmed' ), 'compare' => 'IN' ),
			),
		) );
		if ( ! $ids ) {
			echo '<p>No arrivals in the next two weeks.</p>';
			return;
		}
		echo '<table class="widefat striped"><tbody>';
		foreach ( $ids as $e ) {
			echo '<tr><td><strong>' . esc_html( drift_date_label( cw_entry( $e, 'arrive' ) ) ) . '</strong><br><small>' . (int) cw_entry( $e, 'nights' ) . ' nights</small></td><td><a href="' . esc_url( get_edit_post_link( $e ) ) . '">' . esc_html( cw_entry( $e, 'name' ) ) . '</a><br><small>' . esc_html( cw_entry( $e, 'villa' ) ) . '</small></td><td>' . ( 'held' === cw_entry( $e, 'status' ) ? 'Held' : 'Confirmed' ) . ( cw_entry( $e, 'transfer' ) ? '<br><small>Transfer</small>' : '' ) . '</td></tr>';
		}
		echo '</tbody></table>';
	} );
} );

/* ---------- Search engines ---------- */

add_filter( 'cw_og_image', function () {
	return cw_img( 'hero', 'large' );
} );

add_filter( 'cw_schema', function ( $graph ) {
	$biz                  = cw_schema_business( 'Hotel' );
	$biz['priceRange']    = 'US$220 to US$1,600 a night';
	$biz['checkinTime']   = '15:00';
	$biz['checkoutTime']  = '11:00';
	$biz['petsAllowed']   = false;
	$biz['amenityFeature'] = array_map( function ( $a ) {
		return array( '@type' => 'LocationFeatureSpecification', 'name' => $a, 'value' => true );
	}, array( 'Free breakfast', 'Free WiFi', 'Private beach', 'Outdoor pool', 'Airport transfer', 'Kayaks' ) );
	$graph[] = $biz;
	if ( is_singular( 'drift_villa' ) ) {
		$id      = get_queried_object_id();
		$graph[] = array(
			'@type'            => 'HotelRoom',
			'name'             => get_the_title( $id ),
			'description'      => get_the_excerpt( $id ),
			'url'              => get_permalink( $id ),
			'image'            => get_the_post_thumbnail_url( $id, 'large' ),
			'containedInPlace' => array( '@id' => home_url( '/#business' ) ),
			'occupancy'        => array( '@type' => 'QuantitativeValue', 'maxValue' => drift_n( $id, 'sleeps', 2 ) ),
			'numberOfRooms'    => drift_n( $id, 'bedrooms', 1 ),
			'floorSize'        => array( '@type' => 'QuantitativeValue', 'value' => drift_n( $id, 'size' ), 'unitCode' => 'FTK' ),
			'amenityFeature'   => array_map( function ( $f ) {
				return array( '@type' => 'LocationFeatureSpecification', 'name' => $f, 'value' => true );
			}, array_slice( cw_lines( cw_meta( $id, 'features' ) ), 0, 8 ) ),
			'offers'           => array(
				'@type'              => 'Offer',
				'priceCurrency'      => 'USD',
				'price'              => (string) drift_rate( $id, 'low' ),
				'priceSpecification' => array( '@type' => 'UnitPriceSpecification', 'price' => (string) drift_rate( $id, 'low' ), 'priceCurrency' => 'USD', 'unitCode' => 'DAY' ),
			),
		);
	}
	return $graph;
} );

add_action( 'init', function () {
	register_block_style( 'core/button', array( 'name' => 'light', 'label' => 'Light' ) );
	register_block_style( 'core/button', array( 'name' => 'line', 'label' => 'Underlined link' ) );
	register_block_style( 'core/button', array( 'name' => 'outline-light', 'label' => 'Outline on dark' ) );
	register_block_pattern_category( 'drift-sections', array( 'label' => 'Driftwood sections' ) );
	register_block_pattern_category( 'drift-pages', array( 'label' => 'Driftwood pages' ) );
} );
