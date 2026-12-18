<?php
/**
 * Title: Categories
 * Slug: steeped/categories
 * Categories: steeped
 * Description: Round category thumbnails, drawn from the shop product categories.
 */
?>
<!-- wp:group {"tagName":"section","align":"wide","className":"st-section st-explore","layout":{"type":"default"}} -->
<section class="wp-block-group alignwide st-section st-explore">
	<!-- wp:group {"className":"st-section__head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group st-section__head">
		<!-- wp:heading {"className":"st-section-title"} -->
		<h2 class="wp-block-heading st-section-title">Explore the shop</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"st-more"} -->
		<p class="st-more"><a href="/shop/">View all</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:shortcode -->
	[steeped_categories]
	<!-- /wp:shortcode -->
</section>
<!-- /wp:group -->
