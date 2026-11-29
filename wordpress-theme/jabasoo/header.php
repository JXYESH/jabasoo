<?php
/**
 * Jabasoo Header Template
 *
 * @package Jabasoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wc_active   = class_exists( 'WooCommerce' ) && function_exists( 'WC' );
$cart_count  = ( $wc_active && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
$cart_url    = ( $wc_active && function_exists( 'wc_get_cart_url' ) ) ? wc_get_cart_url() : '';
$account_url = ( $wc_active && function_exists( 'wc_get_page_permalink' ) ) ? wc_get_page_permalink( 'myaccount' ) : '';
$shop_url    = ( $wc_active && function_exists( 'wc_get_page_permalink' ) ) ? wc_get_page_permalink( 'shop' ) : home_url( '/#essentials-section' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white text-[#111111] antialiased selection:bg-[#111111] selection:text-white' ); ?>>
<?php wp_body_open(); ?>

<div id="jabasoo-app" class="min-h-screen flex flex-col transition-colors duration-700 bg-[#FFFFFF] text-[#0A0A0A]">

	<header id="site-header" class="sticky top-0 z-50 bg-white/95 border-b border-[#E5E7EB] backdrop-blur-md transition-all">
		<!-- Top Bar Announcement / Trust Strip -->
		<div class="bg-[#0A0A0A] text-white text-[10px] md:text-[11px] tracking-[0.2em] uppercase py-1.5 px-4 text-center font-medium">
			Complimentary Global Express Delivery on All Orders
		</div>

		<div class="relative w-full px-4 sm:px-6 md:px-10 lg:px-14 h-16 md:h-20 flex items-center justify-between">
			<!-- Mobile Left: Menu Toggle & Search -->
			<div class="flex items-center gap-3 md:hidden">
				<button
					type="button"
					id="mobile-menu-toggle"
					class="p-2 -ml-2 text-[#0A0A0A] hover:text-[#71717A] focus:outline-none cursor-pointer"
					aria-label="Toggle mobile menu"
					aria-expanded="false"
					aria-controls="mobile-nav-drawer"
				>
					<span id="mobile-icon-menu"><?php echo jabasoo_icon( 'menu', 20 ); ?></span>
					<span id="mobile-icon-close" class="hidden"><?php echo jabasoo_icon( 'x', 20 ); ?></span>
				</button>

				<button
					type="button"
					data-poc-notice="Search Catalogue drawer is omitted in this build."
					class="p-2 text-[#0A0A0A] hover:text-[#71717A] focus:outline-none cursor-pointer"
					aria-label="Open search"
				>
					<?php echo jabasoo_icon( 'search', 18 ); ?>
				</button>
			</div>

			<!-- Desktop Left Navigation -->
			<nav class="hidden md:flex items-center gap-8 text-[12px] tracking-[0.16em] uppercase font-medium" aria-label="Primary Navigation">
				<button
					type="button"
					id="mega-menu-trigger"
					class="transition-colors py-2 relative hover:text-[#71717A] text-[#0A0A0A] cursor-pointer"
					aria-expanded="false"
					aria-controls="mega-menu"
				>
					SHOP
					<span id="shop-active-underline" class="hidden absolute bottom-0 left-0 w-full h-[1.5px] bg-[#0A0A0A]"></span>
				</button>

				<button
					type="button"
					data-poc-notice="Search Catalogue drawer is omitted in this build."
					class="transition-colors py-2 hover:text-[#71717A] text-[#0A0A0A] cursor-pointer"
				>
					SEARCH
				</button>

				<a
					href="<?php echo esc_url( home_url( '/#fibers-section' ) ); ?>"
					id="nav-about-link"
					class="transition-colors py-2 hover:text-[#71717A] text-[#0A0A0A]"
				>
					ABOUT
				</a>
			</nav>

			<!-- Center: Brand Wordmark that morphs/collapses in-place into Shiva Lingam logo on scroll -->
			<div class="flex-1 flex items-center justify-center md:absolute md:left-1/2 md:-translate-x-1/2 pointer-events-auto">
				<a
					href="<?php echo esc_url( home_url( '/' ) ); ?>"
					aria-label="JABASOO Home"
					class="relative w-36 sm:w-56 h-10 sm:h-12 flex items-center justify-center cursor-pointer"
				>
					<span
						id="brand-wordmark"
						class="absolute inset-0 flex items-center justify-center text-2xl sm:text-3xl md:text-4xl lg:text-[40px] font-brand text-[#0A0A0A] transition-all duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] transform opacity-100 scale-100"
					>
						Jabasoo
					</span>

					<div
						id="brand-emblem"
						class="absolute inset-0 flex items-center justify-center transition-all duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] transform opacity-0 scale-50 pointer-events-none"
					>
						<?php echo jabasoo_logo_svg( 26, 'text-[#111111]' ); ?>
					</div>
				</a>
			</div>

			<!-- Right Navigation -->
			<div class="flex items-center gap-3 sm:gap-6 text-[12px] tracking-[0.16em] uppercase font-medium">
				<?php if ( $account_url ) : ?>
					<a
						href="<?php echo esc_url( $account_url ); ?>"
						class="hidden md:inline-block text-[#111111] hover:text-[#777777] transition-colors py-2"
						title="Customer Account"
					>
						ACCOUNT
					</a>
				<?php else : ?>
					<button
						type="button"
						data-poc-notice="Customer Account area is omitted in this build."
						class="hidden md:inline-block text-[#111111] hover:text-[#777777] transition-colors py-2 cursor-pointer"
						title="Customer Account"
					>
						ACCOUNT
					</button>
				<?php endif; ?>

				<button
					type="button"
					data-poc-notice="Saved items are stored in your browser. Dedicated Wishlist page coming soon."
					class="relative flex items-center justify-center p-2 text-[#111111] hover:text-[#777777] transition-colors cursor-pointer"
					title="Saved Wishlist"
					aria-label="Wishlist"
				>
					<?php echo jabasoo_icon( 'bookmark', 19 ); ?>
					<span id="header-wishlist-count" class="text-[11px] tabular-nums font-semibold ml-1 hidden">(0)</span>
				</button>

				<?php if ( $cart_url ) : ?>
					<a
						href="<?php echo esc_url( $cart_url ); ?>"
						class="relative flex items-center justify-center p-2 text-[#111111] hover:text-[#777777] transition-colors"
						title="Shopping Bag"
						aria-label="Shopping Bag"
					>
						<?php echo jabasoo_icon( 'shopping-bag', 19 ); ?>
						<span id="header-bag-count" class="text-[11px] tabular-nums font-semibold ml-1">(<?php echo esc_html( $cart_count ); ?>)</span>
					</a>
				<?php else : ?>
					<button
						type="button"
						data-poc-notice="Activate WooCommerce to view your shopping bag."
						class="relative flex items-center justify-center p-2 text-[#111111] hover:text-[#777777] transition-colors cursor-pointer"
						title="Shopping Bag"
						aria-label="Shopping Bag"
					>
						<?php echo jabasoo_icon( 'shopping-bag', 19 ); ?>
						<span id="header-bag-count" class="text-[11px] tabular-nums font-semibold ml-1">(0)</span>
					</button>
				<?php endif; ?>
			</div>
		</div>

		<!-- Desktop Mega Menu Dropdown -->
		<?php get_template_part( 'template-parts/mega-menu' ); ?>

		<!-- Full-Screen Mobile Navigation Drawer -->
		<div
			id="mobile-nav-drawer"
			class="fixed inset-0 top-[88px] z-50 bg-white p-6 flex flex-col justify-between overflow-y-auto md:hidden hidden"
			aria-hidden="true"
		>
			<div class="space-y-6 pt-4">
				<div>
					<p class="text-[10px] tracking-[0.2em] uppercase text-[#777777] mb-3">
						COLLECTIONS
					</p>
					<div class="space-y-4">
						<a href="<?php echo esc_url( $shop_url ); ?>" data-mobile-close class="block text-xl font-light text-[#111111] text-left w-full hover:underline">
							All Everyday Wear
						</a>
						<a href="<?php echo esc_url( $shop_url ); ?>" data-mobile-close class="block text-xl font-light text-[#111111] text-left w-full hover:underline">
							Heavyweight Boxy Tees
						</a>
						<a href="<?php echo esc_url( $shop_url ); ?>" data-mobile-close class="block text-xl font-light text-[#111111] text-left w-full hover:underline">
							Everyday Hoodies &amp; Sweats
						</a>
						<a href="<?php echo esc_url( $shop_url ); ?>" data-mobile-close class="block text-xl font-light text-[#111111] text-left w-full hover:underline">
							Relaxed Casual Trousers
						</a>
						<a href="<?php echo esc_url( home_url( '/#timeline-section' ) ); ?>" data-mobile-close class="block text-xl font-light text-[#111111] text-left w-full hover:underline">
							Mulmul &amp; Khadi Lounge Sets
						</a>
						<a href="<?php echo esc_url( home_url( '/#timeline-section' ) ); ?>" data-mobile-close class="block text-xl font-light text-[#111111] text-left w-full hover:underline">
							Airy Linen Kaftans
						</a>
					</div>
				</div>

				<div class="border-t border-[#E5E5E5] pt-6 space-y-3">
					<a href="<?php echo esc_url( home_url( '/#fibers-section' ) ); ?>" data-mobile-close class="block text-sm tracking-[0.1em] uppercase text-[#111111] text-left w-full font-medium">
						About JABASOO
					</a>
					<?php if ( $account_url ) : ?>
						<a href="<?php echo esc_url( $account_url ); ?>" data-mobile-close class="block text-sm tracking-[0.1em] uppercase text-[#111111] text-left w-full font-medium">
							My Account
						</a>
					<?php endif; ?>
					<a href="#site-footer" data-mobile-close class="block text-sm tracking-[0.1em] uppercase text-[#111111] text-left w-full font-medium">
						Contact
					</a>
					<a href="#site-footer" data-mobile-close class="block text-sm tracking-[0.1em] uppercase text-[#777777] text-left w-full font-normal">
						Shipping &amp; Returns
					</a>
				</div>
			</div>

			<div class="pt-8 pb-4 border-t border-[#E5E5E5] text-xs text-[#777777] flex justify-between items-center">
				<div class="flex items-center gap-2">
					<?php echo jabasoo_logo_svg( 18, 'text-[#0A0A0A]' ); ?>
					<span class="font-brand text-xl text-[#0A0A0A]">Jabasoo</span>
					<span class="text-[10px] tracking-[0.2em] uppercase text-[#71717A]">ATELIER</span>
				</div>
				<span class="text-[11px] tracking-wider text-[#71717A]">BENGALURU &bull; INDIA</span>
			</div>
		</div>
	</header>

	<main class="flex-1">
