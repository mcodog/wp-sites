<?php
/**
 * Title: Hero with figure and path switch
 * Slug: shipshape/hero
 * Categories: shipshape
 * Description: Headline, the dot figure with its deploy log, and the three visitor paths along the bottom edge.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ss-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ss-hero">
	<!-- wp:group {"className":"ss-hero__copy","layout":{"type":"default"}} -->
	<div class="wp-block-group ss-hero__copy">
		<!-- wp:heading {"level":1,"className":"ss-hero__title"} -->
		<h1 class="wp-block-heading ss-hero__title"><span class="ss-line">We build software</span> <span class="ss-line">that ships.</span> <span class="is-quiet"><span class="ss-line">Then we keep it</span> <span class="ss-line">shipshape.</span></span></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"ss-hero__lead"} -->
		<p class="ss-hero__lead">A small studio that designs, builds and looks after web and mobile apps for growing businesses. You get a working staging link every week, starting with the first one.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"className":"ss-actions"} -->
		<div class="wp-block-buttons ss-actions">
			<!-- wp:button {"className":"is-style-fill ss-btn-arrow"} -->
			<div class="wp-block-button is-style-fill ss-btn-arrow"><a class="wp-block-button__link wp-element-button" href="/services/#form-project">Start a project</a></div>
			<!-- /wp:button -->
			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/work/">See the work</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:html -->
	<figure class="ss-figure ss-hero__figure" data-figure="hero" data-shape="hull">
		<figcaption class="ss-figure__cap">
			<span data-caption>Fig. 1: A ship, 6,400 points</span>
			<span data-readout>Form 1 of 4</span>
		</figcaption>
		<canvas class="ss-figure__canvas" aria-hidden="true"></canvas>
		<p class="ss-figure__cap ss-figure__foot" aria-hidden="true"><span class="ss-forms"><span class="is-on">Ship</span><span>Crate</span><span>Link</span><span>Crew</span></span><span class="ss-figure__hint">Move the cursor to scatter it</span></p>
		<div class="ss-terminal" role="img" aria-label="An example deploy log: tests pass, the build completes and a staging link goes live.">
			<div class="ss-terminal__bar" aria-hidden="true"><span>deploy.log</span><span>example</span></div>
			<ol class="ss-terminal__lines" aria-hidden="true">
				<li><span class="ss-terminal__prompt">$</span> shipshape deploy --env staging</li>
				<li><span class="ss-terminal__ok">ok</span> Install dependencies <span class="ss-terminal__time">8.2s</span></li>
				<li><span class="ss-terminal__ok">ok</span> Run tests, 214 passed <span class="ss-terminal__time">31.4s</span></li>
				<li><span class="ss-terminal__ok">ok</span> Build web and admin <span class="ss-terminal__time">22.9s</span></li>
				<li><span class="ss-terminal__ok">ok</span> Preview live at staging.client-app.dev</li>
				<li><span class="ss-terminal__prompt">$</span> <span class="ss-terminal__caret"></span></li>
			</ol>
		</div>
	</figure>
	<!-- /wp:html -->

	<!-- wp:html -->
	<nav class="ss-switch" aria-label="Choose your path">
		<a class="ss-switch__item" href="/services/" data-shape="crate">
			<span class="ss-switch__key">Hire us</span>
			<span class="ss-switch__text">Get a web or mobile app built</span>
			<span class="ss-switch__go ss-arrow" aria-hidden="true"></span>
		</a>
		<a class="ss-switch__item" href="/referrals/" data-shape="link">
			<span class="ss-switch__key">Refer a client</span>
			<span class="ss-switch__text">Send us someone who needs one</span>
			<span class="ss-switch__go ss-arrow" aria-hidden="true"></span>
		</a>
		<a class="ss-switch__item" href="/careers/" data-shape="crew">
			<span class="ss-switch__key">Join the team</span>
			<span class="ss-switch__text">See open roles and how we hire</span>
			<span class="ss-switch__go ss-arrow" aria-hidden="true"></span>
		</a>
	</nav>
	<!-- /wp:html -->
</section>
<!-- /wp:group -->
