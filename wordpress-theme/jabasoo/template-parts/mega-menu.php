<?php
/**
 * Desktop Minimal Mega Menu
 *
 * @package Jabasoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mega_data     = jabasoo_get_mega_menu_data();
$categories    = $mega_data['categories'];
$shop_url      = $mega_data['shop_url'];
$previews_json = wp_json_encode( $mega_data['previews'] );
$default_cards = $mega_data['previews']['all'];
?>
<div
	id="mega-menu"
	data-previews="<?php echo esc_attr( $previews_json ); ?>"
	class="hidden md:block absolute top-full left-0 w-full bg-white border-b border-[#E5E7EB] shadow-[0_16px_36px_rgba(0,0,0,0.06)] z-40 transform transition-all duration-200 ease-[cubic-bezier(0.16,1,0.3,1)] opacity-0 -translate-y-2 pointer-events-none"
	aria-hidden="true"
>
	<div class="w-full px-4 sm:px-8 md:px-14 py-8">
		<div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-14 items-start">

			<!-- LEFT-ALIGNED: Clean text-only links pushed to the far left without boxes or lines -->
			<div class="md:col-span-5 lg:col-span-4 space-y-2.5" id="mega-menu-links">
				<?php foreach ( $categories as $index => $item ) : ?>
					<?php $is_first = ( 0 === $index ); ?>
					<div>
						<a
							href="<?php echo esc_url( $shop_url ); ?>"
							data-mega-cat="<?php echo esc_attr( $item['cat'] ); ?>"
							class="mega-cat-btn text-sm tracking-wide transition-colors py-1 block text-left cursor-pointer <?php echo $is_first ? 'text-[#0A0A0A] font-medium underline underline-offset-4' : 'text-[#52525B] hover:text-[#0A0A0A]'; ?>"
						>
							<?php echo esc_html( $item['label'] ); ?>
						</a>
					</div>
				<?php endforeach; ?>
			</div>

			<!-- RIGHT: Compact minimal small images that dynamically change with hover -->
			<div id="mega-menu-previews" class="md:col-span-7 lg:col-span-8 flex items-center justify-end gap-5">
				<?php foreach ( $default_cards as $card ) : ?>
					<a
						href="<?php echo esc_url( ! empty( $card['url'] ) ? $card['url'] : $shop_url ); ?>"
						class="group text-left block cursor-pointer w-28 sm:w-32"
					>
						<div class="aspect-[3/4] bg-[#F8F9FA] overflow-hidden mb-2">
							<img
								src="<?php echo esc_url( $card['img'] ); ?>"
								alt="<?php echo esc_attr( $card['title'] ); ?>"
								class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
								referrerpolicy="no-referrer"
							/>
						</div>
						<div class="space-y-0.5">
							<h4 class="text-[11px] font-normal text-[#0A0A0A] truncate">
								<?php echo esc_html( $card['title'] ); ?>
							</h4>
							<div class="flex items-center justify-between text-[11px] text-[#71717A]">
								<span class="tabular-nums"><?php echo esc_html( $card['price'] ); ?></span>
								<span class="opacity-0 group-hover:opacity-100 transition-opacity text-[#0A0A0A]">
									<?php echo jabasoo_icon( 'arrow-right', 10 ); ?>
								</span>
							</div>
						</div>
					</a>
				<?php endforeach; ?>
			</div>

		</div>
	</div>
</div>
