<?php
/**
 * Title: Home page
 * Slug: driftwood/page-home
 * Categories: drift-pages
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

<!-- wp:group {"align":"full","className":"section section--sand","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--sand"><!-- wp:group {"align":"wide","className":"section-head section-head--row","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide section-head section-head--row"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">The villas</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Choose your corner of the cove</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:drift/villas {"show":"featured","align":"wide"} /-->

<!-- wp:paragraph {"className":"link-arrow section-more"} -->
<p class="link-arrow section-more"><a href="<?php echo esc_url( home_url( '/villas/' ) ); ?>">See all five villas</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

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

<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:group {"className":"section-head section-head--center","layout":{"type":"constrained"}} -->
<div class="wp-block-group section-head section-head--center"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Guests</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Words from the guest book</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:drift/reviews {"align":"wide"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section section--sand","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--sand"><!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Getting here</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Two airports, one winding coast road</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Most guests fly into Kingston, about two hours away over the Blue Mountains, or Montego Bay, about four hours along the north coast. We'll meet you at arrivals and drive you straight to the cove.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"ticks"} -->
<ul class="ticks"><!-- wp:list-item -->
<li>Kingston: about 2 hours, US$140 each way</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Montego Bay: about 4 hours, US$220 each way</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Ken Jones aerodrome: 15 minutes, for small planes</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
<?php
echo cw_image_block(
	'breakfast',
	'Breakfast of ackee, fruit and coffee on a veranda',
	array(
		'class' => 'drift-arch drift-arch--sm reveal',
		'size'  => 'large',
		'align' => '',
	)
);
?>
</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:group {"align":"wide","className":"section-head section-head--row","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide section-head section-head--row"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Journal</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Notes from the cove</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":3,"query":{"perPage":3,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide","className":"drift-journal"} -->
<div class="wp-block-query alignwide drift-journal"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->
<!-- wp:post-terms {"term":"category","className":"eyebrow"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"drift-journal__title"} /-->
<!-- wp:post-excerpt {"excerptLength":20} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
