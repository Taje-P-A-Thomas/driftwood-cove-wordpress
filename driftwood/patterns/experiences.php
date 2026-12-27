<?php
/**
 * Title: Experiences
 * Slug: driftwood/experiences
 * Categories: drift-sections
 */
?>
<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:group {"align":"wide","className":"section-head section-head--row","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide section-head section-head--row"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Experiences</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Days you'll talk about for years</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"section-head__lede"} -->
<p class="section-head__lede">Desmond, our guide, can plan a day out or leave you in peace. Ask at reception or add it to your enquiry.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"drift-exps"} -->
<div class="wp-block-columns alignwide drift-exps"><!-- wp:column {"className":"drift-exp"} -->
<div class="wp-block-column drift-exp">
<?php
echo cw_image_block(
	'raft',
	'A bamboo raft on the Rio Grande',
	array(
		'class' => 'drift-exp__img',
		'size'  => 'large',
		'align' => '',
	)
);
?>

<!-- wp:heading {"level":3,"className":"drift-exp__title"} -->
<h3 class="wp-block-heading drift-exp__title">Raft the Rio Grande</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"drift-exp__text"} -->
<p class="drift-exp__text">Two hours on a bamboo raft, poled through the rapids by a river captain.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"drift-exp"} -->
<div class="wp-block-column drift-exp">
<?php
echo cw_image_block(
	'lagoon',
	'The Blue Lagoon, deep blue water ringed by forest',
	array(
		'class' => 'drift-exp__img',
		'size'  => 'large',
		'align' => '',
	)
);
?>

<!-- wp:heading {"level":3,"className":"drift-exp__title"} -->
<h3 class="wp-block-heading drift-exp__title">Swim the Blue Lagoon</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"drift-exp__text"} -->
<p class="drift-exp__text">Kayak across from our jetty to the lagoon's cool, deep water.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"drift-exp"} -->
<div class="wp-block-column drift-exp">
<?php
echo cw_image_block(
	'dinner',
	'A candlelit table by the water at dusk',
	array(
		'class' => 'drift-exp__img',
		'size'  => 'large',
		'align' => '',
	)
);
?>

<!-- wp:heading {"level":3,"className":"drift-exp__title"} -->
<h3 class="wp-block-heading drift-exp__title">Dinner by the water</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"drift-exp__text"} -->
<p class="drift-exp__text">A private chef, a table on the rocks and the catch of the day.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"link-arrow section-more"} -->
<p class="link-arrow section-more"><a href="<?php echo esc_url( home_url( '/experiences/' ) ); ?>">More experiences</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
