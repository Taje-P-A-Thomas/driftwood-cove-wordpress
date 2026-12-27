<?php
/**
 * Title: Welcome
 * Slug: driftwood/intro
 * Categories: drift-sections
 */
?>
<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"drift-intro"} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide drift-intro"><!-- wp:column {"verticalAlignment":"center","width":"42%","className":"drift-intro__copy"} -->
<div class="wp-block-column is-vertically-aligned-center drift-intro__copy" style="flex-basis:42%"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Welcome</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">A small place, run like a home</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Driftwood Cove has five villas and never more than twenty guests. Marcia cooks your breakfast in your own kitchen, Desmond knows every river and waterfall in the parish, and the only sound at night is the sea.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"ticks"} -->
<ul class="ticks"><!-- wp:list-item -->
<li>Breakfast cooked in every villa</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Kayaks, snorkels and paddleboards included</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Airport transfers from Kingston or Montego Bay</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/villas/' ) ); ?>">See the villas</a></div>
<!-- /wp:button --><!-- wp:button {"className":"is-style-line"} -->
<div class="wp-block-button is-style-line"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/rates/' ) ); ?>">Our rates</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<?php
echo cw_image_block(
	'beach',
	'The beach below the villas, with a wooden boat on the sand',
	array(
		'class' => 'drift-arch reveal',
		'size'  => 'large',
		'align' => '',
	)
);
?>
</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
