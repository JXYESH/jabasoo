<?php
/**
 * Main Index Fallback Template
 * Routes Front Page -> Homepage POC; WooCommerce Product -> Single Product; Standard Pages -> WP Loop.
 *
 * @package Jabasoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( function_exists( 'is_product' ) && is_product() ) {
	while ( have_posts() ) :
		the_post();
		wc_get_template_part( 'content', 'single-product' );
	endwhile;
} elseif ( is_front_page() || is_home() ) {
	get_template_part( 'template-parts/home-content' );
} else {
	?>
	<div class="w-full max-w-6xl mx-auto px-4 sm:px-6 md:px-10 lg:px-14 py-12 md:py-16 min-h-[60vh]">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'space-y-6' ); ?>>
				<h1 class="text-2xl sm:text-3xl font-light tracking-tight text-[#0A0A0A]">
					<?php the_title(); ?>
				</h1>
				<div class="text-sm text-[#475569] leading-relaxed">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</div>
	<?php
}

get_footer();
