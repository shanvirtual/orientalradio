<?php
/**
 * Title: Homepage Action Links Row
 * Slug: orientalradio-block/homepage-action-links-row
 * Categories: orientalradio-homepage
 * Description: Final homepage action row with contact, recipe, and search links.
 * Keywords: homepage, actions, contact, search
 * Viewport Width: 1200
 *
 * @package OrientalRadioBlock
 */
?>
<!-- wp:group {"className":"or-home-links-row","lock":{"move":true,"remove":true},"layout":{"type":"constrained"}} -->
<div class="wp-block-group or-home-links-row">
	<!-- wp:columns {"verticalAlignment":"stretch","className":"or-home-links-row__columns","lock":{"move":true,"remove":true}} -->
	<div class="wp-block-columns are-vertically-aligned-stretch or-home-links-row__columns">
		<!-- wp:column {"verticalAlignment":"stretch","lock":{"move":true,"remove":true}} -->
		<div class="wp-block-column is-vertically-aligned-stretch">
			<!-- wp:paragraph {"align":"center","className":"or-home-links-card","lock":{"move":true,"remove":true}} -->
			<p class="has-text-align-center or-home-links-card"><a class="or-home-links-card__link" href="/xlfm-sg/"><i class="fas fa-phone fa-2x or-home-links-card__icon" aria-hidden="true"></i><span class="or-home-links-card__label">联系我们</span></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"stretch","lock":{"move":true,"remove":true}} -->
		<div class="wp-block-column is-vertically-aligned-stretch">
			<!-- wp:paragraph {"align":"center","className":"or-home-links-card","lock":{"move":true,"remove":true}} -->
			<p class="has-text-align-center or-home-links-card"><a class="or-home-links-card__link" href="https://youtube.com/playlist?list=PLE1VygjqwQCxHzzBe4tRk6NaagFBaN8R0" target="_blank" rel="noreferrer noopener"><i class="fas fa-utensils fa-2x or-home-links-card__icon" aria-hidden="true"></i><span class="or-home-links-card__label">素食食谱</span></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"stretch","lock":{"move":true,"remove":true}} -->
		<div class="wp-block-column is-vertically-aligned-stretch">
			<!-- wp:paragraph {"align":"center","className":"or-home-links-card","lock":{"move":true,"remove":true}} -->
			<p class="has-text-align-center or-home-links-card"><a class="or-home-links-card__link" href="/search/"><i class="fas fa-search fa-2x or-home-links-card__icon" aria-hidden="true"></i><span class="or-home-links-card__label">搜索</span></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
