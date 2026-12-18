<?php
/**
 * Title: Hero
 * Slug: steeped/hero
 * Categories: steeped
 * Description: Olive field with the headline beside the morning still life.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"st-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull st-hero">
	<!-- wp:group {"className":"st-hero__field","layout":{"type":"default"}} -->
	<div class="wp-block-group st-hero__field">
		<!-- wp:heading {"level":1,"className":"st-hero__title"} -->
		<h1 class="wp-block-heading st-hero__title">Matcha, made slowly</h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"st-hero__lead"} -->
		<p class="st-hero__lead">Matcha and Japanese green tea, with how to brew each one.</p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"st-btn-cream"} -->
			<div class="wp-block-button st-btn-cream"><a class="wp-block-button__link wp-element-button" href="/shop/">Shop the teas</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
		<!-- wp:shortcode -->
		[steeped_leaf class="st-hero__leaf"]
		<!-- /wp:shortcode -->
	</div>
	<!-- /wp:group -->
	<!-- wp:html -->
	<figure class="st-hero__photo">
		<picture>
			<source type="image/webp" srcset="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero.webp' ) ); ?>">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero.jpg' ) ); ?>" alt="An open olive tin of Steeped ceremonial matcha beside a bowl of freshly whisked matcha and a bamboo whisk, on a stone plinth" width="1440" height="1800" fetchpriority="high">
		</picture>
	</figure>
	<!-- /wp:html -->
</section>
<!-- /wp:group -->
