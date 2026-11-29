<?php
/**
 * WooCommerce Shop / Category Archive Template
 *
 * @package Jabasoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="w-full bg-white text-[#0A0A0A] pb-28">
	<div class="w-full px-4 sm:px-6 md:px-10 lg:px-14 pt-12 pb-8 border-b border-[#E5E7EB]">
		<nav class="text-xs uppercase tracking-[0.16em] text-[#71717A] mb-3 flex items-center gap-2" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#0A0A0A] transition-colors">Home</a>
			<span>/</span>
			<span class="text-[#0A0A0A] font-medium"><?php woocommerce_page_title(); ?></span>
		</nav>
		<h1 class="text-3xl md:text-4xl font-light text-[#0A0A0A] tracking-tight">
			<?php woocommerce_page_title(); ?>
		</h1>
	</div>

	<div class="w-full px-4 sm:px-6 md:px-10 lg:px-14 pt-10">
		<?php if ( woocommerce_product_loop() ) : ?>
			<div class="grid grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
				<?php
				while ( have_posts() ) :
					the_post();
					$wc_prod = wc_get_product( get_the_ID() );
					if ( $wc_prod ) {
						$mapped = jabasoo_map_wc_product_to_card( $wc_prod );
						get_template_part( 'template-parts/product-card', null, array( 'product' => $mapped ) );
					}
				endwhile;
				?>
			</div>

			<div class="pt-12">
				<?php woocommerce_pagination(); ?>
			</div>
		<?php else : ?>
			<div class="py-24 text-center">
				<h3 class="text-xl font-light tracking-tight text-[#0A0A0A] mb-2">
					No products found in this collection
				</h3>
				<p class="text-xs text-[#71717A] max-w-sm mx-auto mb-6">
					Publish products in WooCommerce to display them here.
				</p>
				<a
					href="<?php echo esc_url( home_url( '/' ) ); ?>"
					class="inline-block bg-[#0A0A0A] text-white text-xs uppercase tracking-[0.16em] font-medium px-6 py-3 hover:bg-[#27272A] transition-colors"
				>
					Return Home
				</a>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
