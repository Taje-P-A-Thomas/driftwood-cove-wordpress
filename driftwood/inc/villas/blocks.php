<?php
/**
 * The blocks: availability search, villa lists, one villa, the enquiry form, rates,
 * gallery and reviews.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Blocks ---------- */

cw_block(
	'search',
	array(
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
	)
);

cw_block(
	'villas',
	array(
		'title'       => 'Villas',
		'description' => 'Villa cards. With dates in the address, each card says whether it is free and the price.',
		'icon'        => 'home',
		'align'       => array( 'wide' ),
		'controls'    => array(
			'show' => array(
				'type'    => 'select',
				'label'   => 'Show',
				'default' => 'all',
				'options' => array(
					'all'      => 'All villas',
					'featured' => 'Home page picks',
				),
			),
		),
		'render'      => function ( $a ) {
			$villas = drift_villas();
			if ( 'featured' === $a['show'] ) {
				$villas = array_values(
					array_filter(
						$villas,
						function ( $v ) {
							return cw_meta( $v->ID, 'featured' );
						}
					)
				);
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
				$free = count(
					array_filter(
						$results,
						function ( $r ) {
							return $r['ok'];
						}
					)
				);
				usort(
					$villas,
					function ( $x, $y ) use ( $results ) {
						return (int) ! $results[ $x->ID ]['ok'] - (int) ! $results[ $y->ID ]['ok'];
					}
				);
				$nights = drift_nights_between( $arrive, $leave );
				$head   = '<p class="drift-results" role="status"><strong>' . ( $free ? $free . ' of ' . count( $villas ) . ( 1 === $free ? ' villas is free' : ' villas are free' ) : 'No villa is free' ) . '</strong> for ' . esc_html( $nights > 0 && strtotime( $arrive ) ? drift_date_label( $arrive ) . ' to ' . drift_date_label( $leave ) . ', ' . $adults . ( 1 === $adults ? ' adult' : ' adults' ) . ( $children ? ' and ' . $children . ( 1 === $children ? ' child' : ' children' ) : '' ) : 'those dates' ) . '. <a href="' . esc_url( home_url( '/villas/' ) ) . '">Clear dates</a></p>';
			}
			$html = '<div class="drift-villas">' . $head . '<div class="drift-cards' . ( 'featured' === $a['show'] ? ' drift-cards--home' : '' ) . '">';
			foreach ( $villas as $v ) {
				$html .= drift_villa_card( $v, isset( $results[ $v->ID ] ) ? $results[ $v->ID ] : null );
			}
			return $html . '</div></div>';
		},
	)
);

cw_block(
	'villa',
	array(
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
					$alt   = '' !== trim( (string) $alt ) ? $alt : get_the_title( $id ) . ', photo ' . ( $i + 1 );
					$html .= '<button type="button" class="drift-mosaic__item drift-mosaic__item--' . $i . '" aria-label="' . esc_attr( 'View photo: ' . $alt ) . '">' . wp_get_attachment_image(
						$pid,
						0 === $i ? 'full' : 'large',
						false,
						array(
							'loading'   => 0 === $i ? 'eager' : 'lazy',
							'data-full' => wp_get_attachment_image_url( $pid, 'full' ),
						)
					) . '</button>';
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
			foreach ( array(
				'low'     => array( 'Apr 16 to Dec 14', '2026-06-01' ),
				'high'    => array( 'Dec 15 to Apr 15', '2026-02-01' ),
				'festive' => array( 'Dec 20 to Jan 2', '2026-12-25' ),
			) as $s => $info ) {
				$html .= '<tr><th scope="row">' . esc_html( drift_season_names()[ $s ] ) . '</th><td>' . esc_html( $info[0] ) . '</td><td>' . esc_html( drift_usd( drift_rate( $id, $s ) ) ) . '</td><td>' . (int) drift_min_nights( $id, $info[1] ) . ' nights</td></tr>';
			}
			$html .= '</tbody></table><p class="drift-note">Plus a ' . esc_html( drift_usd( drift_n( $id, 'cleaning' ) ) ) . ' cleaning fee per stay and a 10% service charge. Check-in from 3 PM, check-out by 11 AM.</p>';
			$html .= '</div><aside class="drift-villa__side" id="enquire"><h2 class="drift-side__title">Check dates and enquire</h2>' . drift_enquiry_html( $id ) . '</aside></div></div>';
			return $html;
		},
	)
);

cw_block(
	'enquire',
	array(
		'title'       => 'Stay enquiry',
		'description' => 'Choose a villa, pick dates on a live calendar, see the price and send an enquiry.',
		'icon'        => 'calendar',
		'align'       => array( 'wide' ),
		'render'      => function () {
			return '<div class="drift-enquire">' . drift_enquiry_html( 0 ) . '</div>';
		},
	)
);

cw_block(
	'rates',
	array(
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
	)
);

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
cw_block(
	'gallery',
	array(
		'title'  => 'Photo gallery',
		'icon'   => 'grid',
		'align'  => array( 'wide' ),
		'render' => function () {
			$groups = array(
				'all'    => 'Everything',
				'cove'   => 'The cove',
				'villas' => 'Villas',
				'food'   => 'Food',
				'around' => 'Around Portland',
			);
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
				$html .= '<figure class="drift-gallery__item drift-gallery__item--' . ( $i % 5 ) . '" data-panel="' . esc_attr( $g[2] ) . '">' . wp_get_attachment_image(
					$id,
					'large',
					false,
					array(
						'alt'       => $g[1],
						'loading'   => 'lazy',
						'data-full' => wp_get_attachment_image_url( $id, 'full' ),
					)
				) . '<figcaption>' . esc_html( $g[1] ) . '</figcaption></figure>';
			}
			return $html . '</div></div>';
		},
	)
);

function drift_reviews() {
	return array(
		array( 'We woke to the sea every morning and fell asleep to tree frogs. Marcia\'s breakfast alone is worth the flight.', 'Hannah and Theo', 'Sea Grape Villa · London' ),
		array( 'Three generations, one house, no arguments. The lagoon kayaks kept the kids busy for a week.', 'The Okafor family', 'Lagoon House · Toronto' ),
		array( 'The treehouse is pure magic. Rafting down the Rio Grande with Desmond was the highlight of our honeymoon.', 'Priya and Sam', 'The Breadfruit Treehouse · New York' ),
	);
}
cw_block(
	'reviews',
	array(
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
	)
);
