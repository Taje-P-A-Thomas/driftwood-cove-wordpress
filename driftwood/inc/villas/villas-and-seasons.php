<?php
/**
 * The villa content type and its fields, and seasons and prices: rates, minimum stays
 * and the price of a stay broken down night by night.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Villas ---------- */

add_action(
	'init',
	function () {
		register_post_type(
			'drift_villa',
			array(
				'labels'        => array(
					'name'          => 'Villas',
					'singular_name' => 'Villa',
					'add_new_item'  => 'Add a villa',
					'edit_item'     => 'Edit villa',
					'all_items'     => 'All villas',
					'menu_name'     => 'Villas',
					'view_item'     => 'View villa',
				),
				'public'        => true,
				'show_in_rest'  => true,
				'has_archive'   => false,
				'rewrite'       => array(
					'slug'       => 'villa',
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-palmtree',
				'menu_position' => 5,
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			)
		);
	}
);

function drift_views() {
	return array(
		'sea'    => 'Sea view',
		'cliff'  => 'Clifftop, open sea',
		'garden' => 'Garden',
		'river'  => 'River and forest',
		'lagoon' => 'Lagoon',
	);
}

cw_field_box(
	'drift_villa',
	'Villa details',
	array(
		'tagline'    => array(
			'label'       => 'One line about it',
			'type'        => 'text',
			'placeholder' => 'A plunge pool above the reef',
		),
		'sleeps'     => array(
			'label' => 'Sleeps (guests, children count)',
			'type'  => 'number',
			'step'  => 1,
		),
		'bedrooms'   => array(
			'label' => 'Bedrooms',
			'type'  => 'number',
			'step'  => 1,
		),
		'baths'      => array(
			'label' => 'Bathrooms',
			'type'  => 'number',
			'step'  => 1,
		),
		'size'       => array(
			'label' => 'Size (square feet)',
			'type'  => 'number',
			'step'  => 10,
		),
		'view'       => array(
			'label'   => 'View',
			'type'    => 'select',
			'options' => drift_views(),
		),
		'rate_low'   => array(
			'label' => 'Nightly rate, green season (US$)',
			'type'  => 'number',
			'step'  => 5,
			'help'  => 'April 16 to December 14.',
		),
		'rate_high'  => array(
			'label' => 'Nightly rate, high season (US$)',
			'type'  => 'number',
			'step'  => 5,
			'help'  => 'December 15 to April 15. Festive nights (December 20 to January 2) add 25%.',
		),
		'min_nights' => array(
			'label' => 'Shortest stay in green season (nights)',
			'type'  => 'number',
			'step'  => 1,
			'help'  => 'High season needs at least 3 nights and festive arrivals at least 5.',
		),
		'cleaning'   => array(
			'label' => 'Cleaning fee per stay (US$)',
			'type'  => 'number',
			'step'  => 5,
		),
		'features'   => array(
			'label' => 'What\'s included, one per line',
			'type'  => 'lines',
		),
		'gallery'    => array(
			'label' => 'Photos',
			'type'  => 'gallery',
		),
		'featured'   => array(
			'label' => 'Show on the home page',
			'type'  => 'toggle',
		),
	)
);

function drift_villas( $args = array() ) {
	return get_posts(
		array_merge(
			array(
				'post_type'   => 'drift_villa',
				'numberposts' => 50,
				'orderby'     => 'menu_order title',
				'order'       => 'ASC',
			),
			$args
		)
	);
}
function drift_valid_villa( $id ) {
	$p = get_post( absint( $id ) );
	return $p && 'drift_villa' === $p->post_type && 'publish' === $p->post_status ? $p : null;
}
function drift_n( $id, $key, $fallback = 0 ) {
	return (int) cw_meta( $id, $key, $fallback );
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
	return array(
		'low'     => 'Green season',
		'high'    => 'High season',
		'festive' => 'Festive',
	);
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
	$key          = $villa . '-' . $skip;
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$ids    = get_posts(
		array(
			'post_type'   => 'drift_enq',
			'numberposts' => -1,
			'fields'      => 'ids',
			'post_status' => 'publish',
			'exclude'     => $skip ? array( $skip ) : array(),
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
		'key'   => '_cw_room',
		'value' => (string) $villa,
			),
			array(
			'key'     => '_cw_status',
			'value'   => array( 'held', 'confirmed' ),
			'compare' => 'IN',
			),
			array(
			'key'     => '_cw_leave',
			'value'   => cw_today(),
			'compare' => '>',
			),
			),
		)
	);
	$nights = array();
	foreach ( $ids as $id ) {
		$a = cw_entry( $id, 'arrive' );
		$l = cw_entry( $id, 'leave' );
		for ( $d = $a; $d < $l; $d = drift_add_days( $d, 1 ) ) {
			$nights[ $d ] = true;
		}
	}
	$cache[ $key ] = $nights;
	return $nights;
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
			$lines[ $k ] = array(
				'season' => $s,
				'label'  => drift_season_names()[ $s ],
				'rate'   => $rate,
				'nights' => 0,
				'amount' => 0,
			);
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
