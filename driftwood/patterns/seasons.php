<?php
/**
 * Title: Seasons and rates
 * Slug: driftwood/seasons
 * Categories: drift-sections
 */
?>
<!-- wp:group {"align":"full","className":"section section--deep","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--deep"><!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<?php
echo cw_image_block(
	'pool',
	'The infinity pool at the Cliff House',
	array(
		'class' => 'rounded reveal',
		'size'  => 'large',
		'align' => '',
	)
);
?>
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:paragraph {"className":"eyebrow eyebrow--light"} -->
<p class="eyebrow eyebrow--light">Seasons</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Every season has its charm</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>High season, mid-December to mid-April, brings dry days and calm seas. The green season is quieter and lusher, with the rivers and falls at their fullest and rates up to a third lower.</p>
<!-- /wp:paragraph -->

<!-- wp:drift/rates /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-light"} -->
<div class="wp-block-button is-style-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/enquire/' ) ); ?>">Check your dates</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
