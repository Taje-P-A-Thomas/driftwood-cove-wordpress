<?php
/**
 * Title: Hero with availability search
 * Slug: driftwood/hero
 * Categories: drift-sections
 */
?>
<!-- wp:group {"align":"full","className":"drift-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull drift-hero">
<?php
echo cw_image_block(
	'hero',
	'Driftwood Cove at sunset, with villas above a calm bay',
	array(
		'class' => 'drift-hero__img',
		'size'  => 'full',
		'align' => '',
	)
);
?>

<!-- wp:group {"align":"wide","className":"drift-hero__copy","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide drift-hero__copy"><!-- wp:paragraph {"className":"eyebrow eyebrow--light"} -->
<p class="eyebrow eyebrow--light">Portland, Jamaica</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"drift-hero__title"} -->
<h1 class="wp-block-heading drift-hero__title">Five villas on a <em>quiet</em> cove</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"drift-hero__lede"} -->
<p class="drift-hero__lede">Breakfast cooked in your villa, a reef at the bottom of the steps, and the rivers and waterfalls of Portland on the doorstep.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"drift-hero__search","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide drift-hero__search"><!-- wp:drift/search {"align":"wide"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
