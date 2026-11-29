<?php
/**
 * Single Product Content Template (Matches ProductDetailPage.tsx)
 *
 * @package Jabasoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
	$product = wc_get_product( get_the_ID() );
}

if ( ! $product ) {
	return;
}

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}

$pdata         = jabasoo_extract_wc_product_data( $product );
$view_labels   = array( 'Campaign Look', 'Tactile Texture', 'Living Drape', 'Atelier Tailoring' );
$colors        = $pdata['colors'];
$sizes         = $pdata['sizes'];
$has_colors    = ! empty( $colors );
$has_sizes     = ! empty( $sizes );
$initial_color = $has_colors ? $colors[0] : null;
$gallery_imgs  = ( $initial_color && ! empty( $initial_color['images'] ) ) ? $initial_color['images'] : $pdata['gallery'];

$is_one_size = ( 1 === count( $sizes ) && ( 'one size' === strtolower( $sizes[0]['name'] ) || 'one-size' === strtolower( $sizes[0]['slug'] ) ) );

$display_rating = $pdata['average_rating'] > 0 ? number_format( $pdata['average_rating'], 1 ) : '5.0';
$display_count  = $pdata['review_count'] > 0 ? $pdata['review_count'] : 0;

$currency_symbol = function_exists( 'get_woocommerce_currency_symbol' )
	? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' )
	: '₹';

// Preload related products for Complementary Pieces
$related_ids      = wc_get_related_products( $pdata['id'], 4 );
$related_products = array();
foreach ( $related_ids as $rid ) {
	$rp = wc_get_product( $rid );
	if ( $rp ) {
		$related_products[] = $rp;
	}
}
?>

<div
	id="product-<?php echo esc_attr( $pdata['id'] ); ?>"
	<?php wc_product_class( 'w-full bg-white text-[#0A0A0A] jabasoo-single-product', $product ); ?>
	data-product-config="<?php echo esc_attr(
		wp_json_encode(
			array(
				'id'             => $pdata['id'],
				'name'           => $pdata['name'],
				'isVariable'     => $pdata['is_variable'],
				'basePrice'      => $pdata['price'],
				'currencySymbol' => $currency_symbol,
				'colorAttrKey'   => $pdata['color_attr_key'],
				'sizeAttrKey'    => $pdata['size_attr_key'],
				'colors'         => $colors,
				'sizes'          => $sizes,
				'variations'     => $pdata['variations'],
				'gallery'        => $pdata['gallery'],
				'viewLabels'     => $view_labels,
				'inStock'        => $pdata['in_stock'],
				'composition'    => $pdata['composition'],
				'fitInfo'        => $pdata['fit_info'],
				'details'        => array_values( $pdata['details'] ),
				'care'           => array_values( $pdata['care'] ),
				'certificates'   => array_values( $pdata['certificates'] ),
			)
		)
	); ?>"
>

	<!-- WooCommerce Notices Hook (Hidden or cleanly styled if triggered via POST fallback) -->
	<div class="w-full px-4 sm:px-6 md:px-10 lg:px-14">
		<?php do_action( 'woocommerce_before_single_product' ); ?>
	</div>

	<!-- Breadcrumb strip -->
	<div class="w-full px-4 sm:px-6 md:px-10 lg:px-14 py-3.5 border-b border-[#E5E7EB]">
		<nav class="text-xs uppercase tracking-[0.16em] text-[#71717A] flex items-center gap-2" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#0A0A0A] transition-colors">Home</a>
			<span>/</span>
			<a href="<?php echo esc_url( $pdata['primary_cat_url'] ); ?>" class="hover:text-[#0A0A0A] transition-colors"><?php echo esc_html( $pdata['primary_cat'] ); ?></a>
			<span>/</span>
			<span class="text-[#0A0A0A] font-medium truncate max-w-[200px] sm:max-w-none"><?php echo esc_html( $pdata['name'] ); ?></span>
		</nav>
	</div>

	<div class="w-full px-4 sm:px-6 md:px-10 lg:px-14 py-6 md:py-10">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">

			<!-- LEFT: Large vertically scrollable product image gallery -->
			<div id="pdp-gallery-column" class="lg:col-span-7 space-y-6">
				<?php foreach ( $gallery_imgs as $idx => $img_src ) : ?>
					<?php $label = isset( $view_labels[ $idx ] ) ? $view_labels[ $idx ] : sprintf( 'View 0%d', $idx + 1 ); ?>
					<div class="relative aspect-[3/4] w-full bg-[#F1F3F5] overflow-hidden">
						<img
							src="<?php echo esc_url( $img_src ); ?>"
							alt="<?php echo esc_attr( $pdata['name'] . ' - ' . $label ); ?>"
							class="w-full h-full object-cover object-center"
							referrerpolicy="no-referrer"
						/>
						<span class="absolute bottom-5 left-5 text-[10px] tracking-[0.2em] uppercase font-medium text-[#0A0A0A] bg-white/90 backdrop-blur-sm px-3 py-1 border border-[#E5E7EB]">
							<?php echo esc_html( $label ); ?>
						</span>
					</div>
				<?php endforeach; ?>
			</div>

			<!-- RIGHT: Compact Sticky Purchase Panel -->
			<div class="lg:col-span-5 lg:sticky lg:top-24 flex flex-col items-center text-center py-2 md:py-4 space-y-5 max-w-lg mx-auto w-full">

				<!-- Header Block: Title, Ratings & Saved, Collapsing Description, Price -->
				<div class="w-full space-y-3 flex flex-col items-center">
					<h1 class="text-2xl sm:text-3xl font-light text-[#0A0A0A] leading-snug tracking-tight text-center max-w-md">
						<?php echo esc_html( $pdata['name'] ); ?>
					</h1>

					<!-- Rating & Save/Bookmark directly below the product name -->
					<div class="flex items-center justify-center gap-3.5 text-xs text-[#0A0A0A]">
						<div class="flex items-center gap-1.5">
							<div class="flex text-[#0A0A0A] text-xs tracking-tight select-none" aria-hidden="true">
								★★★★★
							</div>
							<span class="font-medium tabular-nums"><?php echo esc_html( $display_rating ); ?></span>
							<span class="text-[#71717A]">
								(<?php echo esc_html( $display_count > 0 ? $display_count . ' reviews' : 'New Release' ); ?>)
							</span>
						</div>

						<span class="text-[#D4D4D8] select-none">&bull;</span>

						<!-- Bookmark / Save Button -->
						<button
							type="button"
							id="pdp-bookmark-btn"
							data-bookmark-btn="<?php echo esc_attr( $pdata['id'] ); ?>"
							aria-label="Save item"
							class="flex items-center gap-1.5 text-xs text-[#0A0A0A] hover:text-[#71717A] transition-colors cursor-pointer group"
						>
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="bookmark-svg text-[#0A0A0A] group-hover:scale-110 transition-transform" aria-hidden="true">
								<path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/>
							</svg>
							<span id="pdp-bookmark-label" class="font-medium underline underline-offset-4 decoration-[#E5E7EB] group-hover:decoration-[#0A0A0A]">
								Save
							</span>
						</button>
					</div>

					<?php if ( ! empty( $pdata['short_desc'] ) ) : ?>
						<!-- Crisp 3-line product description (Collapses smoothly on scroll) -->
						<div
							id="pdp-collapsing-desc"
							class="transition-all duration-500 ease-in-out overflow-hidden max-w-md max-h-24 opacity-100 py-1"
						>
							<p class="text-xs text-[#475569] leading-relaxed font-light text-center line-clamp-3">
								<?php echo esc_html( $pdata['short_desc'] ); ?>
							</p>
						</div>
					<?php endif; ?>

					<!-- Price -->
					<div class="pt-0.5 flex items-baseline justify-center gap-2">
						<span id="pdp-price-display" class="text-2xl font-light text-[#0A0A0A] tabular-nums">
							<?php echo esc_html( jabasoo_format_inr( $pdata['price'] ) ); ?>
						</span>
						<span id="pdp-regular-price-display" class="text-sm text-[#71717A] line-through tabular-nums hidden"></span>
					</div>
				</div>

				<!-- Native WooCommerce Form Wrapper (Works with JS AJAX & standard POST fallback) -->
				<form
					id="pdp-cart-form"
					class="variations_form cart w-full space-y-5 flex flex-col items-center"
					action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>"
					method="post"
					enctype="multipart/form-data"
				>
					<input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $pdata['id'] ); ?>" />
					<input type="hidden" name="product_id" value="<?php echo esc_attr( $pdata['id'] ); ?>" />
					<input type="hidden" name="variation_id" id="pdp-variation-id" value="0" />

					<?php if ( $pdata['color_attr_key'] ) : ?>
						<input
							type="hidden"
							name="<?php echo esc_attr( $pdata['color_attr_key'] ); ?>"
							id="pdp-color-input"
							value="<?php echo esc_attr( $initial_color ? $initial_color['slug'] : '' ); ?>"
						/>
					<?php endif; ?>

					<?php if ( $pdata['size_attr_key'] ) : ?>
						<input
							type="hidden"
							name="<?php echo esc_attr( $pdata['size_attr_key'] ); ?>"
							id="pdp-size-input"
							value="<?php echo esc_attr( $is_one_size ? $sizes[0]['slug'] : '' ); ?>"
						/>
					<?php endif; ?>

					<?php if ( $has_colors ) : ?>
						<!-- Color Swatch Selection -->
						<div class="w-full space-y-2 flex flex-col items-center border-t border-[#E5E7EB] pt-4">
							<div class="text-xs flex items-center justify-center gap-2">
								<span class="uppercase tracking-[0.16em] text-[#71717A]">
									Color:
								</span>
								<span id="pdp-selected-color-name" class="text-[#0A0A0A] font-medium">
									<?php echo esc_html( $initial_color['name'] ); ?>
								</span>
							</div>

							<div class="flex items-center justify-center gap-3 pt-0.5">
								<?php foreach ( $colors as $idx => $color ) : ?>
									<?php $is_active = ( 0 === $idx ); ?>
									<button
										type="button"
										title="<?php echo esc_attr( $color['name'] ); ?>"
										data-pdp-color-btn
										data-color-index="<?php echo esc_attr( $idx ); ?>"
										data-color-slug="<?php echo esc_attr( $color['slug'] ); ?>"
										data-color-name="<?php echo esc_attr( $color['name'] ); ?>"
										class="pdp-color-btn group relative p-0.5 rounded-full border-2 transition-all cursor-pointer <?php echo $is_active ? 'border-[#0A0A0A] scale-110' : 'border-transparent hover:border-[#CBD5E1]'; ?>"
										aria-label="Select color <?php echo esc_attr( $color['name'] ); ?>"
									>
										<span
											class="w-6 h-6 rounded-full block border border-[#E5E7EB]"
											style="background-color: <?php echo esc_attr( $color['hex'] ); ?>;"
										></span>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>

					<?php if ( $has_sizes ) : ?>
						<!-- Size Selection -->
						<div class="w-full space-y-2.5 flex flex-col items-center border-t border-[#E5E7EB] pt-4">
							<div class="flex items-center justify-between w-full max-w-sm px-1 text-xs">
								<span class="uppercase tracking-[0.16em] text-[#71717A]">
									Select Size
								</span>
								<button
									type="button"
									data-open-drawer="size-guide"
									class="text-xs text-[#0A0A0A] underline underline-offset-4 hover:text-[#71717A] transition-colors cursor-pointer"
								>
									Size Guide
								</button>
							</div>

							<?php if ( $is_one_size ) : ?>
								<div class="w-full max-w-sm">
									<button
										type="button"
										data-pdp-size-btn
										data-size-slug="<?php echo esc_attr( $sizes[0]['slug'] ); ?>"
										data-size-name="<?php echo esc_attr( $sizes[0]['name'] ); ?>"
										class="pdp-size-btn w-full h-10 text-xs font-medium border transition-all cursor-pointer border-[#0A0A0A] bg-[#0A0A0A] text-white"
									>
										Universal Fit (One Size)
									</button>
								</div>
							<?php else : ?>
								<div class="grid grid-cols-5 gap-1.5 w-full max-w-sm" id="pdp-size-grid">
									<?php foreach ( $sizes as $sz ) : ?>
										<button
											type="button"
											data-pdp-size-btn
											data-size-slug="<?php echo esc_attr( $sz['slug'] ); ?>"
											data-size-name="<?php echo esc_attr( $sz['name'] ); ?>"
											class="pdp-size-btn h-9 text-xs font-medium border transition-all cursor-pointer border-[#E5E7EB] bg-white text-[#0A0A0A] hover:border-[#0A0A0A]"
										>
											<?php echo esc_html( $sz['name'] ); ?>
										</button>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<div id="pdp-size-error" class="hidden flex items-center justify-center gap-2 text-xs text-[#DC2626] pt-0.5">
								<?php echo jabasoo_icon( 'alert-circle', 13 ); ?>
								<span id="pdp-size-error-text">Please select a size to continue.</span>
							</div>

							<p id="pdp-stock-status" class="text-[11px] text-[#71717A] min-h-[16px]"></p>
						</div>
					<?php endif; ?>

					<!-- Quantity Selector & ADD TO BAG -->
					<div class="w-full max-w-sm space-y-3 pt-1">
						<div class="flex items-center gap-3 w-full">
							<!-- Quantity Stepper -->
							<div class="flex items-center border border-[#E5E7EB] bg-white h-12 px-1">
								<button
									type="button"
									id="pdp-qty-minus"
									class="w-8 h-full flex items-center justify-center text-[#71717A] hover:text-[#0A0A0A] transition-colors cursor-pointer"
									aria-label="Decrease quantity"
								>
									<?php echo jabasoo_icon( 'minus', 13 ); ?>
								</button>
								<input
									type="hidden"
									name="quantity"
									id="pdp-qty-input"
									value="1"
								/>
								<span id="pdp-qty-display" class="w-7 text-center text-xs font-medium tabular-nums text-[#0A0A0A]">
									1
								</span>
								<button
									type="button"
									id="pdp-qty-plus"
									class="w-8 h-full flex items-center justify-center text-[#71717A] hover:text-[#0A0A0A] transition-colors cursor-pointer"
									aria-label="Increase quantity"
								>
									<?php echo jabasoo_icon( 'plus', 13 ); ?>
								</button>
							</div>

							<!-- Primary Add to Bag Button -->
							<button
								type="submit"
								id="pdp-add-to-bag-btn"
								<?php echo ! $pdata['in_stock'] ? 'disabled' : ''; ?>
								class="flex-1 bg-[#0A0A0A] text-white h-12 text-xs uppercase tracking-[0.2em] font-medium flex items-center justify-center gap-2 hover:bg-[#27272A] transition-colors cursor-pointer shadow-sm disabled:opacity-40 disabled:cursor-not-allowed"
							>
								<span id="pdp-add-btn-label"><?php echo $pdata['in_stock'] ? 'Add to Bag' : 'Out of Stock'; ?></span>
								<span id="pdp-add-btn-price" class="tabular-nums opacity-80">
									<?php if ( $pdata['in_stock'] ) : ?>
										&middot; <?php echo esc_html( jabasoo_format_inr( $pdata['price'] ) ); ?>
									<?php endif; ?>
								</span>
							</button>
						</div>

						<!-- AJAX Add-to-Cart Confirmation / Error Feedback -->
						<div id="pdp-cart-feedback" class="hidden text-xs border border-[#E5E7EB] bg-[#F8F9FA] px-4 py-3 flex items-center justify-between gap-3 text-left">
							<span id="pdp-cart-feedback-text" class="text-[#0A0A0A] font-light"></span>
							<a
								id="pdp-view-bag-link"
								href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#' ); ?>"
								class="text-[11px] uppercase tracking-[0.16em] font-medium text-[#0A0A0A] underline underline-offset-4 shrink-0 hover:text-[#71717A]"
							>
								View Bag &rarr;
							</a>
						</div>

						<p class="text-[11px] text-[#71717A] text-center">
							Complimentary express shipping across India &amp; global delivery
						</p>
					</div>
				</form>

				<!-- Product Information Drawers -->
				<div class="w-full max-w-sm border-t border-[#E5E7EB] divide-y divide-[#E5E7EB] pt-1">
					<button
						type="button"
						data-open-drawer="details"
						class="w-full py-3.5 flex items-center justify-between text-xs uppercase tracking-[0.16em] font-medium text-[#0A0A0A] hover:text-[#71717A] transition-colors cursor-pointer"
					>
						<span>Garment Specifications</span>
						<span class="text-base font-light">+</span>
					</button>
					<button
						type="button"
						data-open-drawer="size-fit"
						class="w-full py-3.5 flex items-center justify-between text-xs uppercase tracking-[0.16em] font-medium text-[#0A0A0A] hover:text-[#71717A] transition-colors cursor-pointer"
					>
						<span>Fit &amp; Proportions</span>
						<span class="text-base font-light">+</span>
					</button>
					<button
						type="button"
						data-open-drawer="certificates"
						class="w-full py-3.5 flex items-center justify-between text-xs uppercase tracking-[0.16em] font-medium text-[#0A0A0A] hover:text-[#71717A] transition-colors cursor-pointer"
					>
						<span>Fiber Ethics &amp; Standards</span>
						<span class="text-base font-light">+</span>
					</button>
					<button
						type="button"
						data-open-drawer="returns"
						class="w-full py-3.5 flex items-center justify-between text-xs uppercase tracking-[0.16em] font-medium text-[#0A0A0A] hover:text-[#71717A] transition-colors cursor-pointer"
					>
						<span>Complimentary Delivery &amp; Returns</span>
						<span class="text-base font-light">+</span>
					</button>
				</div>

			</div>
		</div>

		<?php if ( ! empty( $related_products ) ) : ?>
			<!-- Pairing / Companion Section -->
			<div class="mt-20 pt-14 border-t border-[#E5E7EB]">
				<div class="flex items-baseline justify-between mb-8">
					<div>
						<span class="text-[10px] tracking-[0.25em] uppercase text-[#71717A] font-medium block mb-1">
							FOUNDATIONS
						</span>
						<h3 class="text-xl sm:text-2xl font-light text-[#0A0A0A]">
							Complementary Pieces
						</h3>
					</div>
					<a
						href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"
						class="text-xs uppercase tracking-[0.16em] font-medium text-[#0A0A0A] underline underline-offset-4 hover:text-[#71717A]"
					>
						View Full Collection
					</a>
				</div>

				<div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">
					<?php foreach ( $related_products as $companion ) : ?>
						<?php
						$comp_img = $companion->get_image_id()
							? wp_get_attachment_image_url( $companion->get_image_id(), 'large' )
							: wc_placeholder_img_src( 'large' );
						?>
						<a
							href="<?php echo esc_url( get_permalink( $companion->get_id() ) ); ?>"
							class="group cursor-pointer space-y-2.5 block"
						>
							<div class="aspect-[3/4] bg-[#F1F3F5] overflow-hidden">
								<img
									src="<?php echo esc_url( $comp_img ); ?>"
									alt="<?php echo esc_attr( $companion->get_name() ); ?>"
									class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
									referrerpolicy="no-referrer"
								/>
							</div>
							<h4 class="text-xs font-medium text-[#0A0A0A] group-hover:underline truncate">
								<?php echo esc_html( $companion->get_name() ); ?>
							</h4>
							<p class="text-xs text-[#71717A] tabular-nums">
								<?php echo esc_html( jabasoo_format_inr( $companion->get_price() ) ); ?>
							</p>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

	</div>
</div>

<?php
get_template_part( 'template-parts/product-info-drawer', null, array( 'pdata' => $pdata ) );
?>
