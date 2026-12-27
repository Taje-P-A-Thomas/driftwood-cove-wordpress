<?php
/**
 * Public data for the calendar and search, and stay enquiries with clash checks.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Public data for the calendar and search ---------- */

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'drift/v1',
			'/calendar',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => function ( WP_REST_Request $r ) {
					$v = drift_valid_villa( $r->get_param( 'villa' ) );
					if ( ! $v ) {
						return new WP_Error( 'drift_villa', 'Choose a villa first.', array( 'status' => 400 ) );
					}
					return array(
						'villa'     => $v->ID,
						'name'      => $v->post_title,
						'today'     => cw_today(),
						'first'     => drift_add_days( cw_today(), 1 ),
						'last'      => drift_add_days( cw_today(), DRIFT_AHEAD_DAYS ),
						'taken'     => array_keys( drift_taken( $v->ID ) ),
						'rates'     => array(
							'low'     => drift_rate( $v->ID, 'low' ),
							'high'    => drift_rate( $v->ID, 'high' ),
							'festive' => drift_rate( $v->ID, 'festive' ),
						),
						'min'       => array(
							'low'     => drift_min_nights( $v->ID, '2026-06-01' ),
							'high'    => drift_min_nights( $v->ID, '2026-02-01' ),
							'festive' => drift_min_nights( $v->ID, '2026-12-25' ),
						),
						'maxNights' => DRIFT_MAX_NIGHTS,
						'sleeps'    => drift_n( $v->ID, 'sleeps', 2 ),
					);
				},
			)
		);
		register_rest_route(
			'drift/v1',
			'/quote',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => function ( WP_REST_Request $r ) {
					$q = drift_quote( $r->get_param( 'villa' ), (string) $r->get_param( 'arrive' ), (string) $r->get_param( 'leave' ), $r->get_param( 'adults' ) ?? 2, $r->get_param( 'children' ) ?? 0 );
					if ( is_wp_error( $q ) ) {
						$f = $q->get_error_data()['fields'];
						return array(
							'ok'      => false,
							'message' => $q->get_error_message(),
							'field'   => key( $f ),
						);
					}
					return array( 'ok' => true ) + $q;
				},
			)
		);
		register_rest_route(
			'drift/v1',
			'/search',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => function ( WP_REST_Request $r ) {
					return drift_search( (string) $r->get_param( 'arrive' ), (string) $r->get_param( 'leave' ), (int) ( $r->get_param( 'adults' ) ?? 2 ), (int) ( $r->get_param( 'children' ) ?? 0 ) );
				},
			)
		);
	}
);

/** Every villa for some dates: free with a price, or why not. */
function drift_search( $arrive, $leave, $adults, $children ) {
	$out = array();
	foreach ( drift_villas() as $v ) {
		$q     = drift_quote( $v->ID, $arrive, $leave, $adults, $children );
		$out[] = is_wp_error( $q )
		? array(
			'villa'   => $v->ID,
			'ok'      => false,
			'code'    => $q->get_error_code(),
			'message' => $q->get_error_message(),
		)
		: array(
			'villa'   => $v->ID,
			'ok'      => true,
			'total'   => $q['total'],
			'nights'  => $q['nights'],
			'message' => drift_usd( $q['total'] ) . ' for ' . $q['nights'] . ' nights',
		);
	}
	return $out;
}

/* ---------- Enquiries ---------- */

cw_register_form(
	'stay',
	array(
		'post_type' => 'drift_enq',
		'label'     => 'Stay enquiries',
		'singular'  => 'Stay enquiry',
		'icon'      => 'dashicons-calendar-alt',
		'statuses'  => array(
			'new'       => 'New enquiry',
			'held'      => 'Dates held',
			'confirmed' => 'Confirmed (deposit paid)',
			'declined'  => 'Declined',
			'cancelled' => 'Cancelled',
		),
		'columns'   => array( 'villa', 'arrive', 'leave', 'nights', 'total' ),
		'fields'    => array(
			'room'     => array(
				'label'    => 'Villa ID',
				'type'     => 'number',
				'required' => true,
				'error'    => 'Please choose a villa.',
			),
			'villa'    => array(
				'label' => 'Villa',
				'type'  => 'computed',
			),
			'arrive'   => array(
				'label'    => 'Arrive',
				'type'     => 'date',
				'required' => true,
				'error'    => 'Please choose the day you arrive.',
			),
			'leave'    => array(
				'label'    => 'Leave',
				'type'     => 'date',
				'required' => true,
				'error'    => 'Please choose the day you leave.',
			),
			'adults'   => array(
				'label'    => 'Adults',
				'type'     => 'number',
				'required' => true,
				'error'    => 'How many adults?',
			),
			'children' => array(
				'label' => 'Children',
				'type'  => 'number',
			),
			'nights'   => array(
				'label' => 'Nights',
				'type'  => 'computed',
			),
			'total'    => array(
				'label' => 'Quoted total (US$)',
				'type'  => 'computed',
			),
			'name'     => array(
				'label'    => 'Name',
				'required' => true,
				'error'    => 'Please tell us your name.',
			),
			'email'    => array(
				'label'    => 'Email',
				'type'     => 'email',
				'required' => true,
				'error'    => 'We need an email to reply to.',
			),
			'phone'    => array( 'label' => 'Phone or WhatsApp' ),
			'country'  => array( 'label' => 'Travelling from' ),
			'occasion' => array(
				'label'   => 'Occasion',
				'type'    => 'select',
				'options' => array(
					''            => '',
					'honeymoon'   => 'Honeymoon',
					'anniversary' => 'Anniversary',
					'birthday'    => 'Birthday',
					'family'      => 'Family holiday',
					'friends'     => 'Friends\' trip',
					'work'        => 'Working away',
				),
			),
			'arrival'  => array(
				'label'   => 'Arriving by',
				'type'    => 'select',
				'options' => array(
					''         => '',
					'kingston' => 'Flight to Kingston',
					'mobay'    => 'Flight to Montego Bay',
					'car'      => 'Driving',
					'unsure'   => 'Not sure yet',
				),
			),
			'transfer' => array(
				'label' => 'Airport transfer wanted',
				'type'  => 'checkbox',
			),
			'message'  => array(
				'label' => 'Message',
				'type'  => 'textarea',
			),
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
			$lines         = array_map(
				function ( $l ) {
					return $l['nights'] . ' × ' . $l['label'] . ' at ' . drift_usd( $l['rate'] ) . ' = ' . drift_usd( $l['amount'] );
				},
				$q['lines']
			);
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
	)
);
