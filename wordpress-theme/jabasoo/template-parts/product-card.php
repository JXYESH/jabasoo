<?php
/**
 * Product Card Template Part
 *
 * Expects $args['product'] array.
 *
 * @package Jabasoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$product = isset( $args['product'] ) ? $args['product'] : null;
if ( ! $product ) {
	return;
}

$colors        = $product['colors'];
$active_color  = $colors[0];
$primary_img   = $active_color['images'][0];
$secondary_img = isset( $active_color['images'][1] ) ? $active_color['images'][1] : $primary_img;
$shade_count   = count( $colors );
$permalink     = ! empty( $product['permalink'] ) ? $product['permalink'] : '';
?>
<div
	class="jabasoo-product-card group cursor-pointer flex flex-col relative transition-all duration-500 hover:-translate-y-1.5"
	data-product-id="<?php echo esc_attr( $product['id'] ); ?>"
	<?php if ( $permalink ) : ?>
		data-product-url="<?php echo esc_url( $permalink ); ?>"
	<?php else : ?>
		data-poc-notice="Product Detail Page (<?php echo esc_attr( $product['name'] ); ?>) is not yet linked to a published WooCommerce product."
	<?php endif; ?>
>
	<!-- Image Container with Consistent Aspect Ratio (3:4 luxury editorial portrait) -->
	<div class="relative aspect-[3/4] w-full bg-[#F1F3F5] overflow-hidden mb-4">
		<img
			src="<?php echo esc_url( $primary_img ); ?>"
			alt="<?php echo esc_attr( $product['name'] ); ?>"
			data-primary-img="<?php echo esc_url( $primary_img ); ?>"
			data-secondary-img="<?php echo esc_url( $secondary_img ); ?>"
			class="product-card-img w-full h-full object-cover object-center transition-all duration-700 ease-out group-hover:scale-[1.02]"
			referrerpolicy="no-referrer"
		/>

		<!-- Bookmark Button (Bookmark icon, strictly not a heart icon) -->
		<button
			type="button"
			data-bookmark-btn="<?php echo esc_attr( $product['id'] ); ?>"
			aria-label="Save to wishlist"
			class="absolute top-3.5 right-3.5 w-9 h-9 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center text-[#0A0A0A] hover:bg-white transition-all shadow-sm z-10 border border-[#E5E7EB] cursor-pointer"
		>
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="bookmark-svg transition-colors text-[#0A0A0A] group-hover:text-black" aria-hidden="true">
				<path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/>
			</svg>
		</button>

		<?php if ( ! empty( $product['is_new'] ) ) : ?>
			<div class="absolute top-3.5 left-3.5 text-[10px] uppercase tracking-[0.18em] font-medium text-[#0A0A0A] bg-white/90 backdrop-blur-sm px-2.5 py-0.5 border border-[#E5E7EB]">
				New
			</div>
		<?php endif; ?>
	</div>

	<!-- Product Meta -->
	<div class="flex flex-col gap-1.5 px-0.5">
		<div class="flex items-baseline justify-between gap-2">
			<h3 class="text-sm md:text-[15px] font-medium text-[#0A0A0A] leading-snug group-hover:underline underline-offset-4 line-clamp-1">
				<?php echo esc_html( $product['name'] ); ?>
			</h3>
			<span class="text-sm font-normal text-[#0A0A0A] tabular-nums whitespace-nowrap shrink-0">
				<?php echo esc_html( jabasoo_format_inr( $product['price'] ) ); ?>
			</span>
		</div>

		<p class="text-xs text-[#71717A] line-clamp-1">
			<?php echo esc_html( $product['composition'] ); ?>
		</p>

		<!-- Color Swatches -->
		<div class="flex items-center gap-2 pt-1.5">
			<?php foreach ( $colors as $idx => $color ) : ?>
				<?php
				$c_primary   = $color['images'][0];
				$c_secondary = isset( $color['images'][1] ) ? $color['images'][1] : $c_primary;
				$is_active   = ( 0 === $idx );
				?>
				<button
					type="button"
					title="<?php echo esc_attr( $color['name'] ); ?>"
					data-swatch-btn
					data-swatch-primary="<?php echo esc_url( $c_primary ); ?>"
					data-swatch-secondary="<?php echo esc_url( $c_secondary ); ?>"
					class="w-3.5 h-3.5 rounded-full border transition-all cursor-pointer <?php echo $is_active ? 'ring-1 ring-[#0A0A0A] ring-offset-2 border-[#0A0A0A]' : 'border-[#D1D5DB] hover:border-[#6B7280]'; ?>"
					style="background-color: <?php echo esc_attr( $color['hex'] ); ?>;"
					aria-label="Select color <?php echo esc_attr( $color['name'] ); ?>"
				></button>
			<?php endforeach; ?>
			<span class="text-[11px] text-[#71717A] ml-1">
				<?php echo esc_html( $shade_count . ' ' . ( 1 === $shade_count ? 'shade' : 'shades' ) ); ?>
			</span>
		</div>
	</div>
</div>
