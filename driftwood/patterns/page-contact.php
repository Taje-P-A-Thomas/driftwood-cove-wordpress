<?php
/**
 * Title: Contact page
 * Slug: driftwood/page-contact
 * Categories: drift-pages
 */
?>
<!-- wp:group {"align":"full","className":"page-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull page-hero"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Contact</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"page-hero__title"} -->
<h1 class="wp-block-heading page-hero__title">Find the cove</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lede"} -->
<p class="page-hero__lede">Eight miles east of Port Antonio on the coast road, past Frenchman's Cove. Look for the driftwood sign.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section section--flush","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--flush"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:heading {"level":3,"className":"footer-h"} -->
<h3 class="wp-block-heading footer-h">Reception</h3>
<!-- /wp:heading -->

<!-- wp:drift/business-info {"show":"contact"} /-->

<!-- wp:drift/business-info {"show":"whatsapp"} /-->

<!-- wp:heading {"level":3,"className":"footer-h"} -->
<h3 class="wp-block-heading footer-h">Hours</h3>
<!-- /wp:heading -->

<!-- wp:drift/business-info {"show":"hours"} /-->

<?php
echo cw_image_block(
	'beach',
	'The beach below the villas, with a wooden boat on the sand',
	array(
		'class' => 'rounded',
		'size'  => 'large',
		'align' => '',
	)
);
?>
</div>
<!-- /wp:column -->

<!-- wp:column {"className":"panel"} -->
<div class="wp-block-column panel"><!-- wp:heading {"className":"panel__title"} -->
<h2 class="wp-block-heading panel__title">Send us a message</h2>
<!-- /wp:heading -->

<!-- wp:drift/contact-form {"topics":"A question about a villa, Weddings and celebrations, Airport transfers, Something else","button":"Send message"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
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
