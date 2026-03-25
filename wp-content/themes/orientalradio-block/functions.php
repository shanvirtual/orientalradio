<?php
/**
 * Theme bootstrap for the Oriental Radio block theme.
 *
 * @package OrientalRadioBlock
 */

declare(strict_types=1);

/**
 * Return the current theme version for cache busting.
 */
function orientalradio_block_theme_version(): string {
	return (string) wp_get_theme()->get( 'Version' );
}

/**
 * Return Sydney's stored theme mods so the block theme can mirror legacy settings.
 *
 * @return array<string, mixed>
 */
function orientalradio_block_legacy_theme_mods(): array {
	static $mods = null;

	if ( null !== $mods ) {
		return $mods;
	}

	$stored_mods = get_option( 'theme_mods_sydney', [] );
	$mods        = is_array( $stored_mods ) ? $stored_mods : [];

	return $mods;
}

/**
 * Return a single Sydney theme mod value with a default.
 *
 * @param mixed $default Fallback value.
 */
function orientalradio_block_legacy_theme_mod( string $key, mixed $default = '' ): mixed {
	$mods = orientalradio_block_legacy_theme_mods();

	return $mods[ $key ] ?? $default;
}

/**
 * Return the legacy Sydney custom CSS.
 */
function orientalradio_block_legacy_custom_css(): string {
	static $css = null;

	if ( null !== $css ) {
		return $css;
	}

	$css = (string) wp_get_custom_css( 'sydney' );

	return $css;
}

/**
 * Build a URI to an asset that still lives in the legacy Sydney theme folder.
 */
function orientalradio_block_sydney_theme_uri( string $path = '' ): string {
	return trailingslashit( get_theme_root_uri() ) . 'sydney/' . ltrim( $path, '/' );
}

/**
 * Resolve the current site logo, preferring Sydney's saved logo.
 */
function orientalradio_block_logo_url(): string {
	$logo_url = orientalradio_block_legacy_theme_mod(
		'site_logo',
		content_url( '/uploads/2018/09/logo_mobile.png' )
	);

	return is_string( $logo_url ) && '' !== $logo_url
		? $logo_url
		: content_url( '/uploads/2018/09/logo_mobile.png' );
}

/**
 * Return a fallback page when local data uses the wrong search-page content.
 */
function orientalradio_block_resolve_page_post( WP_Post $post ): WP_Post {
	if ( 'search-page' !== $post->post_name ) {
		return $post;
	}

	if ( ! str_contains( (string) $post->post_content, '<div id="wpcontent">' ) ) {
		return $post;
	}

	$fallback_post = get_page_by_path( 'search', OBJECT, 'page' );

	if ( ! $fallback_post instanceof WP_Post ) {
		return $post;
	}

	if ( ! str_contains( (string) $fallback_post->post_content, 'gcse-search' ) ) {
		return $post;
	}

	return $fallback_post;
}

/**
 * Return the display title for page-like routes.
 */
function orientalradio_block_page_title( WP_Post $display_post, ?WP_Post $requested_post = null ): string {
	if ( $requested_post instanceof WP_Post && 'search-page' === $requested_post->post_name ) {
		return '搜索 Search';
	}

	return get_the_title( $display_post );
}

/**
 * Return small inline SVG icons so the theme does not depend on Font Awesome.
 */
function orientalradio_block_icon( string $name ): string {
	$icons = [
		'search'     => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M10.5 3a7.5 7.5 0 1 1 0 15a7.5 7.5 0 0 1 0-15Zm0 2a5.5 5.5 0 1 0 0 11a5.5 5.5 0 0 0 0-11Zm7.85 11.44l3.36 3.35l-1.42 1.42l-3.35-3.36z"/></svg>',
		'home'       => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3.17l8 6.4V21h-5v-6H9v6H4V9.57l8-6.4Zm0-2.56L2 8.61V23h9v-6h2v6h9V8.61L12 .61Z"/></svg>',
		'facebook'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89c1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.62.77-1.62 1.56V12h2.76l-.44 2.89h-2.32v6.99A10 10 0 0 0 22 12Z"/></svg>',
		'youtube'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.12C19.57 3.6 12 3.6 12 3.6s-7.57 0-9.4.48A3 3 0 0 0 .5 6.2A31.1 31.1 0 0 0 0 12a31.1 31.1 0 0 0 .5 5.8a3 3 0 0 0 2.1 2.12c1.83.48 9.4.48 9.4.48s7.57 0 9.4-.48a3 3 0 0 0 2.1-2.12A31.1 31.1 0 0 0 24 12a31.1 31.1 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.24 3.6l-6.24 3.6Z"/></svg>',
		'chevron-up' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 8.59l-6.3 6.3l-1.4-1.42L12 5.76l7.7 7.71l-1.4 1.42z"/></svg>',
	];

	return $icons[ $name ] ?? '';
}

/**
 * Print the legacy GTM and GA snippets into the document head.
 */
function orientalradio_block_print_head_tracking(): void {
	?>
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-NSDVP5C');</script>
	<!-- End Google Tag Manager -->
	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-85013141-1"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', 'UA-85013141-1');
	</script>
	<?php
}

/**
 * Print the GTM noscript fallback at the start of the body.
 */
function orientalradio_block_print_body_tracking(): void {
	?>
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NSDVP5C" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->
	<?php
}

/**
 * Render the custom site header shell inside block templates.
 */
function orientalradio_block_shortcode_site_header(): string {
	$home_url        = esc_url( home_url( '/' ) );
	$search_page_url = esc_url( home_url( '/search-page/' ) );
	$english_url     = esc_url( home_url( '/en-home-page/' ) );
	$logo_url        = esc_url( orientalradio_block_logo_url() );
	$site_name       = esc_attr( get_bloginfo( 'name' ) );

	ob_start();
	?>
	<div id="page" class="hfeed site">
		<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'orientalradio-block' ); ?></a>
		<div class="header-clone"></div>
		<div id="custom-header-elements">
			<div class="header-logo">
				<a href="<?php echo $home_url; ?>">
					<img src="<?php echo $logo_url; ?>" alt="<?php echo $site_name; ?>">
				</a>
			</div>

			<div class="header-right-side">
				<div class="search-box-wrapper">
					<a href="<?php echo $search_page_url; ?>" class="search-icon-link" data-or-search-toggle aria-label="<?php esc_attr_e( 'Search', 'orientalradio-block' ); ?>">
						<i class="fas fa-search" aria-hidden="true"></i>
					</a>

					<div id="hidden-search-form" class="search-dropdown">
						<form id="my-custom-form" class="or-search-redirect-form" action="<?php echo $search_page_url; ?>" method="get" data-or-custom-search>
							<label class="screen-reader-text" for="gsc-input"><?php esc_html_e( 'Search', 'orientalradio-block' ); ?></label>
							<input
								type="text"
								id="gsc-input"
								class="search-input"
								placeholder="请输入搜索“”关键字,然后按搜索"
								title="请输入搜索“”关键字,然后按搜索"
								required
							/>
							<button type="submit" class="search-btn">搜索 Search</button>
						</form>
					</div>
				</div>

				<div class="lang-links">
					<a href="<?php echo $home_url; ?>">中文</a> | <a href="<?php echo $english_url; ?>">English</a>
				</div>
			</div>
		</div>
	<?php

	return trim( (string) ob_get_clean() );
}

/**
 * Render the custom footer shell.
 */
function orientalradio_block_shortcode_site_footer(): string {
	$home_url       = esc_url( home_url( '/' ) );
	$contact_url    = esc_url( home_url( '/contact-us-page/' ) );
	$privacy_zh_url = esc_url( home_url( '/chi-personal-data-protection-policy/' ) );
	$privacy_en_url = esc_url( home_url( '/en-personal-data-protection-policy/' ) );

	ob_start();
	?>
		<div class="or-floating-toolbar" data-or-floating-toolbar>
			<div class="or-floating-toolbar__group" role="group" aria-label="<?php esc_attr_e( 'Text size controls', 'orientalradio-block' ); ?>">
				<button type="button" class="or-float-tool or-float-tool--text" data-or-font-action="increase" aria-label="<?php esc_attr_e( 'Increase text size', 'orientalradio-block' ); ?>">
					<span class="or-float-tool__label" aria-hidden="true">A+</span>
				</button>
				<button type="button" class="or-float-tool or-float-tool--text" data-or-font-action="decrease" aria-label="<?php esc_attr_e( 'Decrease text size', 'orientalradio-block' ); ?>">
					<span class="or-float-tool__label" aria-hidden="true">A-</span>
				</button>
				<button type="button" class="or-float-tool or-float-tool--reset" data-or-font-action="reset" aria-label="<?php esc_attr_e( 'Reset text size', 'orientalradio-block' ); ?>">
					<span class="or-float-tool__label" aria-hidden="true">A</span>
				</button>
			</div>

			<a class="go-top or-float-tool or-float-tool--top" href="#" data-or-scroll-top aria-label="<?php esc_attr_e( 'Back to top', 'orientalradio-block' ); ?>">
				<span class="or-icon"><?php echo orientalradio_block_icon( 'chevron-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</a>
		</div>

		<footer id="colophon" class="site-footer" role="contentinfo">
			<div class="site-info container" align="center">
				<a href="<?php echo $home_url; ?>" class="footer-icon-link footer-icon-link--home" aria-label="<?php esc_attr_e( 'Home', 'orientalradio-block' ); ?>">
					<i class="fas fa-home" style="color:#c19d59;font-size:30px;" aria-hidden="true"></i>
				</a>
				<a href="https://www.facebook.com/guanyincittasg" target="_blank" rel="noopener noreferrer" class="footer-icon-link footer-icon-link--facebook" aria-label="<?php esc_attr_e( 'Facebook', 'orientalradio-block' ); ?>">
					<i class="fab fa-facebook-square" style="color:#4267b2;font-size:30px;margin-left:5px;" aria-hidden="true"></i>
				</a>
				<a href="https://www.youtube.com/channel/UCWFFOkPX3_6oKrgyMrxbRvw" target="_blank" rel="noopener noreferrer" class="footer-icon-link footer-icon-link--youtube" aria-label="<?php esc_attr_e( 'YouTube', 'orientalradio-block' ); ?>">
					<i class="fab fa-youtube-square" style="color:#FF0000;font-size:30px;margin-left:5px;" aria-hidden="true"></i>
				</a>
				<p class="or-footer-copy">
					<a href="<?php echo $contact_url; ?>" class="footer-link">联系我们 Contact Us</a><br>
					Copyright &copy; 2021 Oriental Radio Singapore. All rights reserved. <br><a href="<?php echo $privacy_zh_url; ?>" class="footer-link">隐私政策</a> | <a href="<?php echo $privacy_en_url; ?>" class="footer-link">Privacy Policy</a>
				</p>
			</div>
		</footer>
	</div>
	<?php

	return trim( (string) ob_get_clean() );
}

/**
 * Render the front-page content area inside the legacy shell.
 */
function orientalradio_block_shortcode_render_front_page(): string {
	ob_start();

	global $post;

	$previous_post = $post;
	$queried_post  = get_queried_object();
	$requested_post = $queried_post instanceof WP_Post ? $queried_post : null;

	if ( $queried_post instanceof WP_Post ) {
		$queried_post = orientalradio_block_resolve_page_post( $queried_post );
		$post = $queried_post;
		setup_postdata( $post );
		?>
		<div class="entry-content">
			<?php the_content(); ?>
		</div>
		<?php
	}

	$post = $previous_post;

	if ( $previous_post instanceof WP_Post ) {
		setup_postdata( $previous_post );
	} else {
		wp_reset_postdata();
	}

	return trim( (string) ob_get_clean() );
}

/**
 * Render the legacy page card layout.
 */
function orientalradio_block_shortcode_render_page(): string {
	ob_start();

	global $post;

	$previous_post = $post;
	$queried_post  = get_queried_object();
	$requested_post = $queried_post instanceof WP_Post ? $queried_post : null;

	if ( $queried_post instanceof WP_Post ) {
		$queried_post = orientalradio_block_resolve_page_post( $queried_post );
		$post = $queried_post;
		setup_postdata( $post );
		?>
		<div class="spiritual-page-wrapper">
			<div class="spiritual-page-container">
				<div class="post-wrap" role="main">
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'spiritual-single-card' ); ?>>
						<header class="spiritual-post-header">
							<h1 class="spiritual-post-title"><?php echo esc_html( orientalradio_block_page_title( $queried_post, $requested_post ) ); ?></h1>
						</header>

						<div class="entry-content spiritual-post-content">
							<?php
							the_content();
							wp_link_pages(
								[
									'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'orientalradio-block' ),
									'after'  => '</div>',
								]
							);
							?>
						</div>

						<footer class="entry-footer or-entry-footer">
							<?php
							edit_post_link(
								esc_html__( 'Edit Page', 'orientalradio-block' ),
								'<span class="edit-link or-edit-link">',
								'</span>'
							);
							?>
						</footer>
					</article>
				</div>
			</div>
		</div>
		<?php
	}

	$post = $previous_post;

	if ( $previous_post instanceof WP_Post ) {
		setup_postdata( $previous_post );
	} else {
		wp_reset_postdata();
	}

	return trim( (string) ob_get_clean() );
}

/**
 * Render the legacy single-post layout.
 */
function orientalradio_block_shortcode_render_single(): string {
	ob_start();

	global $post;

	$previous_post = $post;
	$queried_post  = get_queried_object();

	if ( $queried_post instanceof WP_Post ) {
		$post       = $queried_post;
		$categories = get_the_category( $post->ID );
		setup_postdata( $post );
		?>
		<div class="spiritual-single-wrapper">
			<div class="spiritual-single-container">
				<div class="post-wrap" role="main">
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'spiritual-single-card' ); ?>>
						<header class="spiritual-post-header">
							<h1 class="spiritual-post-title"><?php the_title(); ?></h1>

							<div class="spiritual-meta-row">
								<span class="spiritual-meta-date">
									<?php
									printf(
										/* translators: %s is the published date. */
										esc_html__( 'Published on %s', 'orientalradio-block' ),
										esc_html( get_the_date( 'F j, Y' ) )
									);
									?>
								</span>
							</div>
						</header>

						<?php if ( has_post_thumbnail() ) : ?>
							<div class="entry-thumb or-entry-thumb">
								<?php the_post_thumbnail( 'large' ); ?>
							</div>
						<?php endif; ?>

						<div class="entry-content spiritual-post-content">
							<?php
							the_content();
							wp_link_pages(
								[
									'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'orientalradio-block' ),
									'after'  => '</div>',
								]
							);
							?>
						</div>

						<?php if ( ! empty( $categories ) ) : ?>
							<footer class="spiritual-post-footer">
								<div class="spiritual-back-btn-wrapper">
									<a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>" class="btn-spiritual-back">
										<?php
										printf(
											/* translators: %s is the category name. */
											esc_html__( '← Back to %s', 'orientalradio-block' ),
											esc_html( $categories[0]->name )
										);
										?>
									</a>
								</div>
							</footer>
						<?php endif; ?>
					</article>

					<div class="spiritual-single-navigation">
						<div class="nav-box nav-previous">
							<?php previous_post_link( '%link', '<span class="nav-label">Previous</span><span class="nav-title">&larr; %title</span>' ); ?>
						</div>

						<div class="nav-box nav-next">
							<?php next_post_link( '%link', '<span class="nav-label">Next</span><span class="nav-title">%title &rarr;</span>' ); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	$post = $previous_post;

	if ( $previous_post instanceof WP_Post ) {
		setup_postdata( $previous_post );
	} else {
		wp_reset_postdata();
	}

	return trim( (string) ob_get_clean() );
}

/**
 * Render the legacy archive layout.
 */
function orientalradio_block_shortcode_render_archive(): string {
	ob_start();

	?>
	<div class="spiritual-archive-wrapper">
		<div class="spiritual-container">
			<header class="spiritual-header">
				<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
				<div class="taxonomy-description" style="color: #666; font-style: italic;">
					<?php echo wp_kses_post( term_description() ); ?>
				</div>
			</header>

			<div class="spiritual-posts-list">
				<?php if ( have_posts() ) : ?>
					<?php while ( have_posts() ) : the_post(); ?>
						<article id="post-<?php the_ID(); ?>" class="spiritual-card" onclick="location.href='<?php echo esc_url( get_permalink() ); ?>';" style="cursor: pointer;">
							<div class="spiritual-content" style="flex-grow: 1;">
								<h2 class="entry-title" style="font-size: 20px; margin: 0; color: #2c3e50;">
									<a href="<?php the_permalink(); ?>" style="color: #2c3e50; text-decoration: none;"><?php the_title(); ?></a>
								</h2>
							</div>

							<div class="spiritual-icon" style="font-size: 24px; color: #d4a017;">
								&#10046;
							</div>
						</article>
					<?php endwhile; ?>

					<div class="spiritual-pagination">
						<?php
						the_posts_pagination(
							[
								'mid_size'  => 2,
								'prev_text' => '&larr;',
								'next_text' => '&rarr;',
							]
						);
						?>
					</div>
				<?php else : ?>
					<p class="or-empty-state">No teachings found in this category.</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php

	return trim( (string) ob_get_clean() );
}

/**
 * Render native search results with the same card treatment as archives.
 */
function orientalradio_block_shortcode_render_search_results(): string {
	ob_start();

	?>
	<div class="spiritual-archive-wrapper">
		<div class="spiritual-container">
			<header class="spiritual-header">
				<h1 class="page-title">
					<?php
					printf(
						/* translators: %s is the current search query. */
						esc_html__( 'Search Results for: %s', 'orientalradio-block' ),
						esc_html( get_search_query() )
					);
					?>
				</h1>
			</header>

			<div class="spiritual-posts-list">
				<?php if ( have_posts() ) : ?>
					<?php while ( have_posts() ) : the_post(); ?>
						<article id="post-<?php the_ID(); ?>" class="spiritual-card" onclick="location.href='<?php echo esc_url( get_permalink() ); ?>';" style="cursor: pointer;">
							<div class="spiritual-content" style="flex-grow: 1;">
								<h2 class="entry-title" style="font-size: 20px; margin: 0; color: #2c3e50;">
									<a href="<?php the_permalink(); ?>" style="color: #2c3e50; text-decoration: none;"><?php the_title(); ?></a>
								</h2>
							</div>

							<div class="spiritual-icon" style="font-size: 24px; color: #d4a017;">
								&#10046;
							</div>
						</article>
					<?php endwhile; ?>

					<div class="spiritual-pagination">
						<?php
						the_posts_pagination(
							[
								'mid_size'  => 2,
								'prev_text' => '&larr;',
								'next_text' => '&rarr;',
							]
						);
						?>
					</div>
				<?php else : ?>
					<p class="or-empty-state">No search results were found.</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php

	return trim( (string) ob_get_clean() );
}

/**
 * Render the fallback posts index.
 */
function orientalradio_block_shortcode_render_blog_index(): string {
	ob_start();

	?>
	<div class="spiritual-archive-wrapper">
		<div class="spiritual-container">
			<header class="spiritual-header">
				<h1 class="page-title"><?php esc_html_e( 'Latest posts', 'orientalradio-block' ); ?></h1>
			</header>

			<div class="spiritual-posts-list">
				<?php if ( have_posts() ) : ?>
					<?php while ( have_posts() ) : the_post(); ?>
						<article id="post-<?php the_ID(); ?>" class="spiritual-card" onclick="location.href='<?php echo esc_url( get_permalink() ); ?>';" style="cursor: pointer;">
							<div class="spiritual-content" style="flex-grow: 1;">
								<h2 class="entry-title" style="font-size: 20px; margin: 0; color: #2c3e50;">
									<a href="<?php the_permalink(); ?>" style="color: #2c3e50; text-decoration: none;"><?php the_title(); ?></a>
								</h2>
							</div>

							<div class="spiritual-icon" style="font-size: 24px; color: #d4a017;">
								&#10046;
							</div>
						</article>
					<?php endwhile; ?>

					<div class="spiritual-pagination">
						<?php
						the_posts_pagination(
							[
								'mid_size'  => 2,
								'prev_text' => '&larr;',
								'next_text' => '&rarr;',
							]
						);
						?>
					</div>
				<?php else : ?>
					<p class="or-empty-state">No content found.</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php

	return trim( (string) ob_get_clean() );
}

add_action(
	'after_setup_theme',
	static function (): void {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );

		add_editor_style(
			[
				'style.css',
				'assets/css/theme.css',
			]
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		$version = orientalradio_block_theme_version();

		wp_enqueue_style(
			'orientalradio-block-typekit',
			'https://use.typekit.net/uah3yhm.css',
			[],
			null
		);

		wp_enqueue_style(
			'orientalradio-block-raleway',
			'https://fonts.googleapis.com/css?family=Raleway%3A400%2C600&subset=latin&display=swap',
			[],
			null
		);

		wp_enqueue_style(
			'orientalradio-block-playfair',
			'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap',
			[],
			null
		);

		wp_enqueue_style(
			'orientalradio-block-bootstrap',
			orientalradio_block_sydney_theme_uri( 'css/bootstrap/bootstrap.min.css' ),
			[],
			'1'
		);

		wp_enqueue_style(
			'orientalradio-block-sydney',
			orientalradio_block_sydney_theme_uri( 'style.css' ),
			[
				'orientalradio-block-bootstrap',
				'orientalradio-block-typekit',
				'orientalradio-block-raleway',
				'orientalradio-block-playfair',
			],
			'1.60'
		);

		$legacy_custom_css = orientalradio_block_legacy_custom_css();

		if ( '' !== $legacy_custom_css ) {
			wp_add_inline_style( 'orientalradio-block-sydney', $legacy_custom_css );
		}

		wp_enqueue_style(
			'orientalradio-block-theme',
			get_theme_file_uri( 'assets/css/theme.css' ),
			[
				'orientalradio-block-sydney',
			],
			$version
		);

		wp_enqueue_script(
			'orientalradio-block-theme',
			get_theme_file_uri( 'assets/js/theme.js' ),
			[],
			$version,
			true
		);

		wp_add_inline_script(
			'orientalradio-block-theme',
			'window.orientalRadioTheme = ' . wp_json_encode(
				[
					'searchPageUrl' => home_url( '/search-page/' ),
				]
			) . ';',
			'before'
		);
	}
);

add_action( 'wp_head', 'orientalradio_block_print_head_tracking', 5 );
add_action( 'wp_body_open', 'orientalradio_block_print_body_tracking', 5 );

add_action(
	'init',
	static function (): void {
		register_block_type(
			'orientalradio-block/site-header',
			[
				'render_callback' => 'orientalradio_block_shortcode_site_header',
			]
		);

		register_block_type(
			'orientalradio-block/site-footer',
			[
				'render_callback' => 'orientalradio_block_shortcode_site_footer',
			]
		);

		register_block_type(
			'orientalradio-block/front-page-content',
			[
				'render_callback' => 'orientalradio_block_shortcode_render_front_page',
			]
		);

		register_block_type(
			'orientalradio-block/page-content',
			[
				'render_callback' => 'orientalradio_block_shortcode_render_page',
			]
		);

		register_block_type(
			'orientalradio-block/single-content',
			[
				'render_callback' => 'orientalradio_block_shortcode_render_single',
			]
		);

		register_block_type(
			'orientalradio-block/archive-content',
			[
				'render_callback' => 'orientalradio_block_shortcode_render_archive',
			]
		);

		register_block_type(
			'orientalradio-block/search-results',
			[
				'render_callback' => 'orientalradio_block_shortcode_render_search_results',
			]
		);

		register_block_type(
			'orientalradio-block/blog-index',
			[
				'render_callback' => 'orientalradio_block_shortcode_render_blog_index',
			]
		);

		if ( function_exists( 'register_block_pattern_category' ) ) {
			register_block_pattern_category(
				'orientalradio-homepage',
				[
					'label' => __( 'Oriental Radio Homepage', 'orientalradio-block' ),
				]
			);
		}

		add_shortcode( 'or_site_header', 'orientalradio_block_shortcode_site_header' );
		add_shortcode( 'or_site_footer', 'orientalradio_block_shortcode_site_footer' );
		add_shortcode( 'or_render_front_page', 'orientalradio_block_shortcode_render_front_page' );
		add_shortcode( 'or_render_page', 'orientalradio_block_shortcode_render_page' );
		add_shortcode( 'or_render_single', 'orientalradio_block_shortcode_render_single' );
		add_shortcode( 'or_render_archive', 'orientalradio_block_shortcode_render_archive' );
		add_shortcode( 'or_render_search_results', 'orientalradio_block_shortcode_render_search_results' );
		add_shortcode( 'or_render_blog_index', 'orientalradio_block_shortcode_render_blog_index' );
	}
);
