<?php
/**
 * Jabasoo Homepage Content (Used by front-page.php and index.php)
 *
 * @package Jabasoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$all_products       = jabasoo_get_poc_products();
$essential_products = array_slice( $all_products, 0, 4 );

$products_by_id = array();
foreach ( $all_products as $prod ) {
	$products_by_id[ $prod['id'] ] = $prod;
}

$timeline_phases = array(
	array(
		'id'     => 'morning',
		'title'  => 'Morning',
		'theme'  => 'dawn',
		'desc'   => 'Boxy heavyweight cotton t-shirts and relaxed straight-leg casual trousers for college or work.',
		'image'  => jabasoo_asset_url( 'images/indian_oversized_heavy_tee_1794202262499.jpg' ),
		'pieces' => array(
			$products_by_id['jab-tee-01'],
			$products_by_id['jab-trouser-03'],
		),
	),
	array(
		'id'     => 'evening',
		'title'  => 'Evening',
		'theme'  => 'twilight',
		'desc'   => 'Slouchy French terry hoodies and cozy fleece half-zips for coffee runs and evening hangouts.',
		'image'  => jabasoo_asset_url( 'images/indian_everyday_hoodie_1794202262940.jpg' ),
		'pieces' => array(
			$products_by_id['jab-hoodie-02'],
			$products_by_id['jab-sweatshirt-04'],
		),
	),
	array(
		'id'     => 'night',
		'title'  => 'Night',
		'theme'  => 'midnight',
		'desc'   => 'Breezy printed mulmul co-ords and easy drawstring lounge pants for unwinding at home.',
		'image'  => jabasoo_asset_url( 'images/indian_mulmul_coord_set_1794201738290.jpg' ),
		'pieces' => array(
			$products_by_id['jab-kurta-05'],
			$products_by_id['jab-coord-06'],
		),
	),
);

$fabrics = array(
	'cashmere' => array(
		'name'      => '240 GSM Heavy Combed Cotton',
		'spec'      => 'Pre-Shrunk Bio-Washed Ring-Spun Knit',
		'origin'    => 'Coimbatore & Tirupur, Tamil Nadu',
		'whyPriced' => 'High-density compact cotton jersey that holds its boxy structure and never shrinks or loses color after repeat machine washing. Thick anti-sag ribbed neckband built for daily wear.',
		'image'     => jabasoo_asset_url( 'images/indian_cotton_fabric_macro_1794202278252.jpg' ),
	),
	'silk'     => array(
		'name'      => '360 GSM Loopback French Terry',
		'spec'      => '100% Breathable Cotton · All-Season Comfort',
		'origin'    => 'Tirupur, Tamil Nadu',
		'whyPriced' => 'Plush unbrushed cotton loop interior creates cozy micro-pockets of air for effortless insulation without overheating. Ideal for air-conditioned spaces, travel, and cool Indian evenings.',
		'image'     => jabasoo_asset_url( 'images/indian_everyday_hoodie_1794202262940.jpg' ),
	),
	'waffle'   => array(
		'name'      => 'Cotton Stretch Twill',
		'spec'      => '230 GSM Flex Weave · Enzyme Washed',
		'origin'    => 'Surat & Ahmedabad, Gujarat',
		'whyPriced' => 'Durable cotton twill blended with 2% elastane for complete freedom of movement. Finished with garment enzyme washing for an instant soft broken-in feel from the very first day.',
		'image'     => jabasoo_asset_url( 'images/indian_relaxed_cotton_trousers_1794202263218.jpg' ),
	),
);

$promises = array(
	array(
		'title'  => 'Fair Honest Pricing',
		'detail' => 'Quality heavyweight essentials under ₹1,999 without unreasonable retail markups.',
	),
	array(
		'title'  => '100% Pure Indian Cotton',
		'detail' => 'Sourced directly from certified Indian spinning mills for reliable all-day breathability.',
	),
	array(
		'title'  => 'Anti-Shrink & Pre-Washed',
		'detail' => 'Enzyme bio-washed to prevent collar sagging, fading, or shrinking after machine wash.',
	),
	array(
		'title'  => 'Hassle-Free Easy Returns',
		'detail' => '7-day doorstep exchange and return policy across every Indian pincode.',
	),
);
?>

<div class="w-full">

	<!-- ========================================================= -->
	<!-- 1. HERO SECTION: 1 image, 1 headline, 1 button             -->
	<!-- ========================================================= -->
	<section class="relative w-full h-[88vh] md:h-[92vh] flex items-end overflow-hidden bg-[#F1F3F5]">
		<img
			id="hero-zoom-image"
			src="<?php echo esc_url( jabasoo_asset_url( 'images/indian_casual_hero_tshirt_hoodie_1794202260553.jpg' ) ); ?>"
			alt="Jabasoo Everyday Casual Wear, Tees, Hoodies, Trousers and Loungewear"
			class="absolute inset-0 w-full h-full object-cover object-[center_35%] transition-transform duration-150 ease-out select-none"
			style="transform: scale(1); transform-origin: center center; will-change: transform;"
			referrerpolicy="no-referrer"
		/>

		<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent pointer-events-none"></div>

		<div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-8 md:px-14 pb-14 md:pb-20 flex flex-col md:flex-row md:items-end justify-between gap-8 text-white">
			<div class="max-w-2xl space-y-4">
				<span class="text-[10px] sm:text-[11px] tracking-[0.3em] uppercase font-light text-white/80 block">
					Tees &bull; Hoodies &bull; Trousers &bull; Loungewear
				</span>
				<h1 class="text-3xl sm:text-5xl md:text-6xl font-light tracking-tight text-white leading-[1.08] text-balance">
					Everyday Wear for Easy Living.
				</h1>
			</div>

			<div class="shrink-0">
				<a
					href="#essentials-section"
					class="inline-flex items-center gap-3 bg-white text-[#0A0A0A] hover:bg-white/90 text-xs uppercase tracking-[0.22em] font-medium px-8 py-4 transition-all shadow-md cursor-pointer"
				>
					<span>Shop Essentials</span>
					<?php echo jabasoo_icon( 'arrow-right', 14 ); ?>
				</a>
			</div>
		</div>
	</section>

	<!-- ========================================================= -->
	<!-- 2. THE ESSENTIALS (4 cards + view all)                     -->
	<!-- ========================================================= -->
	<section id="essentials-section" class="w-full px-4 sm:px-8 md:px-14 py-20 md:py-28 bg-white text-[#0A0A0A] border-b border-[#E5E7EB]">
		<div class="max-w-6xl mx-auto">
			<div class="flex items-baseline justify-between mb-12 pb-4 border-b border-[#E5E7EB]">
				<div>
					<span class="text-[10px] tracking-[0.3em] uppercase text-[#71717A] block mb-1">
						CURATED WARDROBE
					</span>
					<h2 class="text-2xl sm:text-3xl md:text-4xl font-light tracking-tight text-[#0A0A0A]">
						The Essentials
					</h2>
				</div>
				<a
					href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '#essentials-section' ); ?>"
					class="text-xs uppercase tracking-[0.2em] font-medium text-[#71717A] hover:text-[#0A0A0A] hover:underline underline-offset-4 transition-colors cursor-pointer"
				>
					View All (8)
				</a>
			</div>

			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
				<?php foreach ( $essential_products as $product ) : ?>
					<?php get_template_part( 'template-parts/product-card', null, array( 'product' => $product ) ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ========================================================= -->
	<!-- 3. WEAR THROUGH THE HOURS (Scroll-linked theme & progress) -->
	<!-- ========================================================= -->
	<section
		id="timeline-section"
		class="w-full px-4 sm:px-8 md:px-14 py-24 md:py-32 transition-colors duration-700 bg-[#F8F9FA] relative origin-center border-b border-[#E5E7EB]"
		style="will-change: transform, opacity, border-radius;"
	>
		<div class="max-w-6xl mx-auto">
			<div class="max-w-xl mb-16">
				<h2 class="text-3xl sm:text-4xl md:text-5xl font-light tracking-tight leading-tight">
					Wear Through The Hours
				</h2>
				<p class="text-xs sm:text-sm opacity-75 font-light mt-2 leading-relaxed">
					Loungewear calibrated to the natural rhythm of day and night.
				</p>
			</div>

			<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16">
				<!-- Left Timeline Spine -->
				<div class="lg:col-span-3 relative">
					<div class="sticky top-28 pl-2">
						<div class="relative pl-6">
							<div class="absolute left-0 top-3 bottom-3 w-[1px] bg-current opacity-20"></div>
							<div
								id="timeline-progress-pill"
								class="absolute left-[-2px] w-[5px] h-9 bg-current transition-all duration-300 ease-out rounded-full opacity-90"
								style="top: 0%;"
							></div>

							<div class="space-y-10 py-1">
								<?php foreach ( $timeline_phases as $idx => $phase ) : ?>
									<button
										type="button"
										data-phase-btn="<?php echo esc_attr( $phase['id'] ); ?>"
										data-phase-theme="<?php echo esc_attr( $phase['theme'] ); ?>"
										data-phase-index="<?php echo esc_attr( $idx ); ?>"
										class="timeline-phase-nav w-full text-left transition-all duration-300 block cursor-pointer <?php echo 0 === $idx ? 'opacity-100 translate-x-1.5' : 'opacity-40 hover:opacity-75'; ?>"
									>
										<span class="text-base sm:text-lg font-light tracking-tight block">
											<?php echo esc_html( $phase['title'] ); ?>
										</span>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				</div>

				<!-- Right Phases -->
				<div class="lg:col-span-9 space-y-24">
					<?php foreach ( $timeline_phases as $phase ) : ?>
						<div id="phase-<?php echo esc_attr( $phase['id'] ); ?>" class="space-y-6">
							<div class="pb-3 border-b border-current opacity-20 flex items-baseline justify-between">
								<h3 class="text-2xl sm:text-3xl font-light tracking-tight">
									<?php echo esc_html( $phase['title'] ); ?>
								</h3>
								<button
									type="button"
									data-poc-notice="Collection filter (<?php echo esc_attr( $phase['title'] ); ?>) is omitted in this Homepage Proof-of-Concept."
									class="text-[11px] uppercase tracking-[0.2em] font-medium opacity-80 hover:opacity-100 hover:underline underline-offset-4 cursor-pointer"
								>
									Explore &rarr;
								</button>
							</div>

							<p class="text-xs sm:text-sm leading-relaxed opacity-80 font-light max-w-xl">
								<?php echo esc_html( $phase['desc'] ); ?>
							</p>

							<div class="grid grid-cols-1 sm:grid-cols-12 gap-6 items-start pt-2">
								<div class="sm:col-span-4 aspect-[3/4] overflow-hidden bg-current/5">
									<img
										src="<?php echo esc_url( $phase['image'] ); ?>"
										alt="<?php echo esc_attr( $phase['title'] ); ?>"
										class="w-full h-full object-cover object-center select-none"
										referrerpolicy="no-referrer"
									/>
								</div>

								<div class="sm:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
									<?php foreach ( $phase['pieces'] as $product ) : ?>
										<?php get_template_part( 'template-parts/product-card', null, array( 'product' => $product ) ); ?>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

			</div>
		</div>
	</section>

	<!-- ========================================================= -->
	<!-- 4. FIBERS THAT BREATHE: Sticky Card sliding over Section 3 -->
	<!-- ========================================================= -->
	<section
		id="fibers-section"
		data-fabrics="<?php echo esc_attr( wp_json_encode( $fabrics ) ); ?>"
		class="sticky top-0 z-20 w-full min-h-screen bg-white text-[#0A0A0A] shadow-[0_-40px_100px_rgba(0,0,0,0.25)] border-t border-[#E5E7EB] rounded-t-[32px] sm:rounded-t-[48px] overflow-hidden py-24 md:py-32 px-4 sm:px-8 md:px-14"
	>
		<div class="max-w-6xl mx-auto space-y-20">

			<!-- Main Editorial Split -->
			<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-center">
				<!-- Left Macro Image -->
				<div class="lg:col-span-5">
					<div class="aspect-[4/5] bg-[#F1F3F5] overflow-hidden rounded-xl">
						<img
							id="fabric-preview-image"
							src="<?php echo esc_url( $fabrics['cashmere']['image'] ); ?>"
							alt="<?php echo esc_attr( $fabrics['cashmere']['name'] ); ?>"
							class="w-full h-full object-cover object-center select-none"
							referrerpolicy="no-referrer"
						/>
					</div>
				</div>

				<!-- Right Fabric Switcher -->
				<div class="lg:col-span-7 space-y-8">
					<div>
						<span class="text-[10px] tracking-[0.3em] uppercase text-[#71717A] block mb-2 font-medium">
							CRAFT &bull; UNCOMPROMISED ORIGIN
						</span>
						<h2 class="text-3xl sm:text-4xl md:text-5xl font-light tracking-tight text-[#0A0A0A] leading-tight">
							Fibers That Breathe
						</h2>
					</div>

					<div class="flex gap-2 border-b border-[#E5E7EB] pb-3" role="tablist" aria-label="Fabric origins">
						<?php
						$fabric_tabs = array(
							'cashmere' => 'Cashmere',
							'silk'     => 'Mulberry Silk',
							'waffle'   => 'Organic Waffle',
						);
						foreach ( $fabric_tabs as $tab_id => $tab_label ) :
							$is_active_tab = ( 'cashmere' === $tab_id );
							?>
							<button
								type="button"
								role="tab"
								aria-selected="<?php echo $is_active_tab ? 'true' : 'false'; ?>"
								data-fabric-tab="<?php echo esc_attr( $tab_id ); ?>"
								class="fabric-tab-btn text-xs uppercase tracking-[0.18em] px-3 py-1.5 transition-colors cursor-pointer <?php echo $is_active_tab ? 'border-b-2 border-[#0A0A0A] font-semibold text-[#0A0A0A]' : 'text-[#71717A] hover:text-[#0A0A0A]'; ?>"
							>
								<?php echo esc_html( $tab_label ); ?>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="space-y-4">
						<div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
							<h3 id="fabric-title" class="text-base sm:text-lg font-medium text-[#0A0A0A]">
								<?php echo esc_html( $fabrics['cashmere']['name'] ); ?>
							</h3>
							<span id="fabric-spec" class="text-[11px] uppercase tracking-wider text-[#71717A]">
								<?php echo esc_html( $fabrics['cashmere']['spec'] ); ?>
							</span>
						</div>

						<p id="fabric-desc" class="text-xs sm:text-sm text-[#475569] leading-relaxed font-light">
							<?php echo esc_html( $fabrics['cashmere']['whyPriced'] ); ?>
						</p>

						<div class="text-[11px] tracking-wide text-[#71717A] pt-1">
							Origin: <span id="fabric-origin"><?php echo esc_html( $fabrics['cashmere']['origin'] ); ?></span>
						</div>
					</div>
				</div>
			</div>

			<!-- Promises Grid -->
			<div class="pt-16 border-t border-[#E5E7EB]">
				<div class="mb-8">
					<span class="text-[10px] tracking-[0.3em] uppercase text-[#71717A] block mb-1">
						STANDARDS
					</span>
					<h3 class="text-xl sm:text-2xl font-light tracking-tight text-[#0A0A0A]">
						Our Promises
					</h3>
				</div>

				<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
					<?php foreach ( $promises as $idx => $promise ) : ?>
						<div class="space-y-2">
							<span class="text-[11px] font-mono text-[#94A3B8] block">
								0<?php echo esc_html( $idx + 1 ); ?>
							</span>
							<h4 class="text-sm font-medium text-[#0A0A0A] tracking-tight">
								<?php echo esc_html( $promise['title'] ); ?>
							</h4>
							<p class="text-xs text-[#64748B] leading-relaxed font-light">
								<?php echo esc_html( $promise['detail'] ); ?>
							</p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

		</div>
	</section>

</div>
