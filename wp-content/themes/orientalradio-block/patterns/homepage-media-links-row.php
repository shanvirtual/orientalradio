<?php
/**
 * Title: Homepage Media Links Row
 * Slug: orientalradio-block/homepage-media-links-row
 * Categories: orientalradio-homepage
 * Description: Third homepage quick-link row with media and download destinations.
 * Keywords: homepage, media, downloads, links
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
			<p class="has-text-align-center or-home-links-card"><a class="or-home-links-card__link" href="/totem/"><i class="fab fa-youtube fa-2x or-home-links-card__icon" aria-hidden="true"></i><span class="or-home-links-card__label">精彩图腾</span></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"stretch","lock":{"move":true,"remove":true}} -->
		<div class="wp-block-column is-vertically-aligned-stretch">
			<!-- wp:paragraph {"align":"center","className":"or-home-links-card","lock":{"move":true,"remove":true}} -->
			<p class="has-text-align-center or-home-links-card"><a class="or-home-links-card__link" href="https://xlch.org/category/audio/dt/?t=1533995844759" target="_blank" rel="noreferrer noopener"><i class="fas fa-headphones fa-2x or-home-links-card__icon" aria-hidden="true"></i><span class="or-home-links-card__label">节目录音</span></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"stretch","lock":{"move":true,"remove":true}} -->
		<div class="wp-block-column is-vertically-aligned-stretch">
			<!-- wp:paragraph {"align":"center","className":"or-home-links-card","lock":{"move":true,"remove":true}} -->
			<p class="has-text-align-center or-home-links-card"><a class="or-home-links-card__link" href="/ebooks/"><i class="fas fa-file-download fa-2x or-home-links-card__icon" aria-hidden="true"></i><span class="or-home-links-card__label">书籍下载</span></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
