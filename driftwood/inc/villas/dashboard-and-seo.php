<?php
/**
 * The arrivals list on the dashboard and hotel details for search engines.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Arrivals on the dashboard ---------- */

add_action(
	'wp_dashboard_setup',
	function () {
		wp_add_dashboard_widget(
			'drift_arrivals',
			'Arrivals in the next two weeks',
			function () {
				$ids = get_posts(
					array(
						'post_type'   => 'drift_enq',
						'numberposts' => 30,
						'fields'      => 'ids',
						'meta_key'    => '_cw_arrive',
						'orderby'     => 'meta_value',
						'order'       => 'ASC',
						'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
						array(
						'key'     => '_cw_arrive',
						'value'   => array( cw_today(), drift_add_days( cw_today(), 14 ) ),
						'compare' => 'BETWEEN',
							),
							array(
							'key'     => '_cw_status',
							'value'   => array( 'held', 'confirmed' ),
							'compare' => 'IN',
							),
						),
					)
				);
				if ( ! $ids ) {
					echo '<p>No arrivals in the next two weeks.</p>';
					return;
				}
				echo '<table class="widefat striped"><tbody>';
				foreach ( $ids as $e ) {
					echo '<tr><td><strong>' . esc_html( drift_date_label( cw_entry( $e, 'arrive' ) ) ) . '</strong><br><small>' . (int) cw_entry( $e, 'nights' ) . ' nights</small></td><td><a href="' . esc_url( get_edit_post_link( $e ) ) . '">' . esc_html( cw_entry( $e, 'name' ) ) . '</a><br><small>' . esc_html( cw_entry( $e, 'villa' ) ) . '</small></td><td>' . ( 'held' === cw_entry( $e, 'status' ) ? 'Held' : 'Confirmed' ) . ( cw_entry( $e, 'transfer' ) ? '<br><small>Transfer</small>' : '' ) . '</td></tr>';
				}
				echo '</tbody></table>';
			}
		);
	}
);

/* ---------- Search engines ---------- */

add_filter(
	'cw_og_image',
	function () {
		return cw_img( 'hero', 'large' );
	}
);

add_filter(
	'cw_schema',
	function ( $graph ) {
		$biz                   = cw_schema_business( 'Hotel' );
		$biz['priceRange']     = 'US$220 to US$1,600 a night';
		$biz['checkinTime']    = '15:00';
		$biz['checkoutTime']   = '11:00';
		$biz['petsAllowed']    = false;
		$biz['amenityFeature'] = array_map(
			function ( $a ) {
				return array(
					'@type' => 'LocationFeatureSpecification',
					'name'  => $a,
					'value' => true,
				);
			},
			array( 'Free breakfast', 'Free WiFi', 'Private beach', 'Outdoor pool', 'Airport transfer', 'Kayaks' )
		);
		$graph[]               = $biz;
		if ( is_singular( 'drift_villa' ) ) {
			$id      = get_queried_object_id();
			$graph[] = array(
				'@type'            => 'HotelRoom',
				'name'             => get_the_title( $id ),
				'description'      => get_the_excerpt( $id ),
				'url'              => get_permalink( $id ),
				'image'            => get_the_post_thumbnail_url( $id, 'large' ),
				'containedInPlace' => array( '@id' => home_url( '/#business' ) ),
				'occupancy'        => array(
					'@type'    => 'QuantitativeValue',
					'maxValue' => drift_n( $id, 'sleeps', 2 ),
				),
				'numberOfRooms'    => drift_n( $id, 'bedrooms', 1 ),
				'floorSize'        => array(
					'@type'    => 'QuantitativeValue',
					'value'    => drift_n( $id, 'size' ),
					'unitCode' => 'FTK',
				),
				'amenityFeature'   => array_map(
					function ( $f ) {
						return array(
							'@type' => 'LocationFeatureSpecification',
							'name'  => $f,
							'value' => true,
						);
					},
					array_slice( cw_lines( cw_meta( $id, 'features' ) ), 0, 8 )
				),
				'offers'           => array(
					'@type'              => 'Offer',
					'priceCurrency'      => 'USD',
					'price'              => (string) drift_rate( $id, 'low' ),
					'priceSpecification' => array(
						'@type'         => 'UnitPriceSpecification',
						'price'         => (string) drift_rate( $id, 'low' ),
						'priceCurrency' => 'USD',
						'unitCode'      => 'DAY',
					),
				),
			);
		}
		return $graph;
	}
);

add_action(
	'init',
	function () {
		register_block_style(
			'core/button',
			array(
				'name'  => 'light',
				'label' => 'Light',
			)
		);
		register_block_style(
			'core/button',
			array(
				'name'  => 'line',
				'label' => 'Underlined link',
			)
		);
		register_block_style(
			'core/button',
			array(
				'name'  => 'outline-light',
				'label' => 'Outline on dark',
			)
		);
		register_block_pattern_category( 'drift-sections', array( 'label' => 'Driftwood sections' ) );
		register_block_pattern_category( 'drift-pages', array( 'label' => 'Driftwood pages' ) );
	}
);
