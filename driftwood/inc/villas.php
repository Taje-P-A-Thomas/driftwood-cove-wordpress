<?php
/**
 * The villas: rooms with seasonal rates, a live availability calendar that knows the nights already
 * held or confirmed, price quotes with a breakdown by season, stay enquiries with clash checks,
 * a photo gallery with a lightbox, guest reviews, a dashboard arrivals list and hotel details for search engines.
 *
 * The code lives in inc/villas/, one file per part, loaded below in this order.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'cw_icon_paths',
	function ( $p ) {
		$p['view']   = 'M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12zM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z';
		$p['shower'] = 'M4 20V8a4 4 0 0 1 8 0M10 8h6M13 11v1M16 11v1M19 11v1M13 15v1M16 15v1M19 15v1';
		$p['palm']   = 'M12 22c0-6 1-10 2-12M14 10c-2-3-6-4-9-2 3 0 6 1 9 2zM14 10c1-3 5-5 8-4-3 1-6 2-8 4zM14 10c-3-1-6 1-7 4 2-2 5-3 7-4zM14 10c3 0 5 3 5 6-1-3-3-5-5-6z';
		$p['moon']   = 'M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z';
		$p['chef']   = 'M6 13a4 4 0 0 1 1-7.9 5 5 0 0 1 10 0A4 4 0 0 1 18 13v7H6zM6 17h12';
		$p['kayak']  = 'M3 15c6 2 12 2 18-6M5 9l14 8M7 7l2 1M17 15l2 1';
		$p['guests'] = 'M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM2 21v-1a6 6 0 0 1 12 0v1M17 11a3 3 0 1 0 0-6M22 21v-1a5 5 0 0 0-4-4.9';
		return $p;
	}
);

require CW_DIR . '/inc/villas/villas-and-seasons.php';
require CW_DIR . '/inc/villas/enquiries.php';
require CW_DIR . '/inc/villas/booking-form.php';
require CW_DIR . '/inc/villas/blocks.php';
require CW_DIR . '/inc/villas/dashboard-and-seo.php';
