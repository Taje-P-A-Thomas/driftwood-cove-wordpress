<?php
/**
 * Driftwood Cove: concept boutique villa resort theme by Tajé Thomas.
 * Shared engine in inc/core (forms, settings, blocks, setup); villas, seasonal rates, the live calendar and stay enquiries in inc/villas.php.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
define( 'CW_VER', '1.1.0' );
define( 'CW_PFX', 'drift' );
define( 'CW_NAME', 'Driftwood Cove' );
define( 'CW_DIR', get_template_directory() );
define( 'CW_URI', get_template_directory_uri() );
define( 'CW_CHECK_PAGE', 'contact' );
define( 'CW_THEME_COLOR', '#1f6f78' );

require CW_DIR . '/inc/core.php';
require CW_DIR . '/inc/villas.php';
require CW_DIR . '/inc/content.php';
