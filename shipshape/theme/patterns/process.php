<?php
/**
 * Title: How a project runs
 * Slug: shipshape/process
 * Categories: shipshape
 * Description: Four stages beside a sticky dotted diagram that follows the reader's place.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"how-we-work","className":"ss-section ss-process","layout":{"type":"default"}} -->
<section id="how-we-work" class="wp-block-group alignfull ss-section ss-process">
	<!-- wp:group {"className":"ss-process__inner","layout":{"type":"default"}} -->
	<div class="wp-block-group ss-process__inner">
		<!-- wp:group {"className":"ss-process__steps","layout":{"type":"default"}} -->
		<div class="wp-block-group ss-process__steps">
			<!-- wp:heading {"className":"ss-section__title"} -->
			<h2 class="wp-block-heading ss-section__title">How a project runs</h2>
			<!-- /wp:heading -->

			<!-- wp:group {"className":"ss-step","layout":{"type":"default"}} -->
			<div class="wp-block-group ss-step">
				<!-- wp:paragraph {"className":"ss-step__when"} -->
				<p class="ss-step__when">Week 0</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Call and scope</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>A free 30-minute call about what you need and how the work gets done today. Then a written scope, a fixed quote, and a clickable demo of the direction before you pay anything.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"ss-step","layout":{"type":"default"}} -->
			<div class="wp-block-group ss-step">
				<!-- wp:paragraph {"className":"ss-step__when"} -->
				<p class="ss-step__when">Every week</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Build on staging</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Each Friday the staging link updates and we walk you through what changed. You click through it, tell us what's wrong, and that's next week's list.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"ss-step","layout":{"type":"default"}} -->
			<div class="wp-block-group ss-step">
				<!-- wp:paragraph {"className":"ss-step__when"} -->
				<p class="ss-step__when">Launch week</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Ship it</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>We move it to your domain and your accounts, load in real data, and stay on hand while the first users arrive.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"ss-step","layout":{"type":"default"}} -->
			<div class="wp-block-group ss-step">
				<!-- wp:paragraph {"className":"ss-step__when"} -->
				<p class="ss-step__when">After launch</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Keep it shipshape</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>A handover call, docs your next developer can follow, and 30 days of fixes included. After that, a monthly plan if you want one.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:html -->
		<div class="ss-diagram" aria-hidden="true">
			<p class="ss-figure__cap"><span>Fig. 5: Where your project is</span><span data-diagram-label>Week 0</span></p>
			<svg viewBox="-40 0 400 440" class="ss-diagram__svg">
				<path class="ss-diagram__track" d="M60 50 H260 V160 H60 V270 H260 V380" />
				<path class="ss-diagram__run" d="M60 50 H260 V160 H60 V270 H260 V380" />
				<g class="ss-diagram__node" data-step="0"><circle cx="60" cy="50" r="12"/><text x="60" y="92" text-anchor="middle">Scope</text></g>
				<g class="ss-diagram__node" data-step="1"><circle cx="60" cy="160" r="12"/><text x="36" y="164" text-anchor="end">Build</text></g>
				<g class="ss-diagram__node" data-step="2"><circle cx="260" cy="270" r="12"/><text x="284" y="274">Ship</text></g>
				<g class="ss-diagram__node" data-step="3"><circle cx="260" cy="380" r="12"/><text x="260" y="422" text-anchor="middle">Maintain</text></g>
			</svg>
		</div>
		<!-- /wp:html -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
