<?php
/**
 * Title: Journal page
 * Slug: driftwood/page-journal
 * Categories: drift-pages
 */
?>
<!-- wp:group {"align":"full","className":"page-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull page-hero"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Journal</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"page-hero__title"} -->
<h1 class="wp-block-heading page-hero__title">Notes from the cove</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lede"} -->
<p class="page-hero__lede">Guides to Portland, what to pack and the stories behind the villas.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section section--flush","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--flush"><!-- wp:query {"queryId":4,"query":{"perPage":9,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide","className":"drift-journal"} -->
<div class="wp-block-query alignwide drift-journal"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->
<!-- wp:post-terms {"term":"category","className":"eyebrow"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"drift-journal__title"} /-->
<!-- wp:post-excerpt {"excerptLength":20} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
