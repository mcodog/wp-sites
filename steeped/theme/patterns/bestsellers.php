<?php
/**
 * Title: Bestsellers
 * Slug: steeped/bestsellers
 * Categories: steeped
 * Description: The featured products, four across.
 */
?>
<!-- wp:group {"tagName":"section","align":"wide","className":"st-section st-best","layout":{"type":"default"}} -->
<section class="wp-block-group alignwide st-section st-best">
	<!-- wp:heading {"className":"st-section-title"} -->
	<h2 class="wp-block-heading st-section-title">Where most people start</h2>
	<!-- /wp:heading -->
	<!-- wp:woocommerce/product-collection {"queryId":2,"query":{"perPage":4,"pages":0,"offset":0,"postType":"product","order":"asc","orderBy":"menu_order","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":true,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[]},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"queryContextIncludes":["collection"],"className":"alignwide st-grid st-grid--four"} -->
	<div class="wp-block-woocommerce-product-collection alignwide st-grid st-grid--four">
		<!-- wp:woocommerce/product-template -->
			<!-- wp:woocommerce/product-image {"imageSizing":"thumbnail","isDescendentOfQueryLoop":true,"aspectRatio":"4/5","scale":"cover"} /-->
			<!-- wp:group {"className":"st-card__body","layout":{"type":"default"}} -->
			<div class="wp-block-group st-card__body">
				<!-- wp:post-title {"level":3,"isLink":true,"className":"st-card__title","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->
				<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"className":"st-card__price"} /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:post-excerpt {"excerptLength":16,"className":"st-card__excerpt","__woocommerceNamespace":"woocommerce/product-collection/product-summary"} /-->
			<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"className":"st-card__button"} /-->
		<!-- /wp:woocommerce/product-template -->
	</div>
	<!-- /wp:woocommerce/product-collection -->
</section>
<!-- /wp:group -->
