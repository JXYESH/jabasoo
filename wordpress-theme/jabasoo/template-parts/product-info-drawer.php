<?php
/**
 * Slide-Over Product Information & Size Guide Drawer (Matches ProductInfoDrawer.tsx)
 *
 * @package Jabasoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pdata = isset( $args['pdata'] ) ? $args['pdata'] : array();

$size_chart = array(
	array( 'size' => 'XS',  'bustCm' => '82-86',   'bustIn' => '32-34',    'waistCm' => '64-68',   'waistIn' => '25-27',    'hipCm' => '90-94',   'hipIn' => '35-37' ),
	array( 'size' => 'S',   'bustCm' => '86-90',   'bustIn' => '34-35.5',  'waistCm' => '68-72',   'waistIn' => '27-28.5',  'hipCm' => '94-98',   'hipIn' => '37-38.5' ),
	array( 'size' => 'M',   'bustCm' => '90-94',   'bustIn' => '35.5-37',  'waistCm' => '72-76',   'waistIn' => '28.5-30',  'hipCm' => '98-102',  'hipIn' => '38.5-40' ),
	array( 'size' => 'L',   'bustCm' => '94-100',  'bustIn' => '37-39.5',  'waistCm' => '76-82',   'waistIn' => '30-32',    'hipCm' => '102-108', 'hipIn' => '40-42.5' ),
	array( 'size' => 'XL',  'bustCm' => '100-106', 'bustIn' => '39.5-42',  'waistCm' => '82-88',   'waistIn' => '32-34.5',  'hipCm' => '108-114', 'hipIn' => '42.5-45' ),
	array( 'size' => 'XXL', 'bustCm' => '106-114', 'bustIn' => '42-45',    'waistCm' => '88-96',   'waistIn' => '34.5-38',  'hipCm' => '114-122', 'hipIn' => '45-48' ),
	array( 'size' => '3XL', 'bustCm' => '114-122', 'bustIn' => '45-48',    'waistCm' => '96-104',  'waistIn' => '38-41',    'hipCm' => '122-130', 'hipIn' => '48-51' ),
	array( 'size' => '4XL', 'bustCm' => '122-130', 'bustIn' => '48-51',    'waistCm' => '104-112', 'waistIn' => '41-44',    'hipCm' => '130-138', 'hipIn' => '51-54.5' ),
	array( 'size' => '5XL', 'bustCm' => '130-138', 'bustIn' => '51-54.5',  'waistCm' => '112-120', 'waistIn' => '44-47',    'hipCm' => '138-146', 'hipIn' => '54.5-57.5' ),
	array( 'size' => '6XL', 'bustCm' => '138-146', 'bustIn' => '54.5-57.5','waistCm' => '120-128', 'waistIn' => '47-50',    'hipCm' => '146-154', 'hipIn' => '57.5-60.5' ),
);
?>
<div id="pdp-info-drawer" class="fixed inset-0 z-50 overflow-hidden hidden" aria-hidden="true">
	<!-- Backdrop -->
	<div
		id="pdp-info-drawer-backdrop"
		class="absolute inset-0 bg-black/35 backdrop-blur-[1px] transition-opacity duration-350 ease-out opacity-0"
	></div>

	<div class="absolute inset-y-0 right-0 max-w-full flex">
		<div
			id="pdp-info-drawer-panel"
			class="w-screen max-w-lg bg-white flex flex-col shadow-2xl z-10 border-l border-[#E5E5E5] transform transition-transform duration-400 ease-[cubic-bezier(0.16,1,0.3,1)] translate-x-full"
		>
			<!-- Header -->
			<div class="px-8 py-6 border-b border-[#E5E5E5] flex items-center justify-between">
				<div>
					<p class="text-[10px] tracking-[0.2em] uppercase text-[#777777] font-medium">
						PRODUCT INFORMATION
					</p>
					<h2 id="pdp-info-drawer-title" class="text-xl font-light tracking-tight text-[#0A0A0A]">
						Garment Details &amp; Construction
					</h2>
				</div>
				<button
					type="button"
					id="pdp-info-drawer-close"
					class="p-2 -mr-2 text-[#111111] hover:text-[#777777] transition-colors cursor-pointer"
					aria-label="Close information drawer"
				>
					<?php echo jabasoo_icon( 'x', 20 ); ?>
				</button>
			</div>

			<!-- Drawer Body -->
			<div class="flex-1 overflow-y-auto px-8 py-8 space-y-6">

				<!-- Panel: Details -->
				<div data-drawer-section="details" class="space-y-6 hidden">
					<div>
						<h3 class="text-xs uppercase tracking-[0.16em] text-[#777777] mb-2 font-medium">
							Composition
						</h3>
						<p class="text-sm font-medium text-[#111111]">
							<?php echo esc_html( ! empty( $pdata['composition'] ) ? $pdata['composition'] : '100% Breathable Indian Cotton' ); ?>
						</p>
					</div>

					<?php if ( ! empty( $pdata['details'] ) ) : ?>
						<div>
							<h3 class="text-xs uppercase tracking-[0.16em] text-[#777777] mb-3 font-medium">
								Key Features
							</h3>
							<ul class="space-y-2.5">
								<?php foreach ( $pdata['details'] as $detail ) : ?>
									<li class="text-sm text-[#333333] flex items-start gap-2.5">
										<span class="w-1.5 h-1.5 rounded-full bg-[#111111] mt-2 shrink-0"></span>
										<span><?php echo esc_html( $detail ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $pdata['care'] ) ) : ?>
						<div class="border-t border-[#E5E5E5] pt-6">
							<h3 class="text-xs uppercase tracking-[0.16em] text-[#777777] mb-3 font-medium">
								Care Guidelines
							</h3>
							<ul class="space-y-2">
								<?php foreach ( $pdata['care'] as $care_line ) : ?>
									<li class="text-sm text-[#555555] flex items-center gap-2">
										<?php echo jabasoo_icon( 'check', 14, 'text-[#111111] shrink-0' ); ?>
										<span><?php echo esc_html( $care_line ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>

				<!-- Panel: Size & Fit -->
				<div data-drawer-section="size-fit" class="space-y-6 hidden">
					<div>
						<h3 class="text-xs uppercase tracking-[0.16em] text-[#777777] mb-2 font-medium">
							Silhouette Overview
						</h3>
						<p class="text-sm text-[#111111] leading-relaxed">
							<?php echo esc_html( ! empty( $pdata['fit_info'] ) ? $pdata['fit_info'] : 'Relaxed everyday silhouette with balanced ease.' ); ?>
						</p>
					</div>

					<div class="p-4 bg-[#F5F5F5] border border-[#E5E5E5] space-y-2">
						<p class="text-xs uppercase tracking-[0.16em] text-[#111111] font-medium">
							Designer Fit Recommendation
						</p>
						<p class="text-xs text-[#555555] leading-relaxed">
							Our everyday wear is engineered with comfortable ease. Order your true size for the intended boxy or straight silhouette, or size down for a closer fit.
						</p>
					</div>

					<div class="border-t border-[#E5E5E5] pt-6">
						<h3 class="text-xs uppercase tracking-[0.16em] text-[#777777] mb-3 font-medium">
							Model Specifications
						</h3>
						<div class="grid grid-cols-2 gap-4 text-xs">
							<div class="p-3 border border-[#E5E5E5]">
								<span class="text-[#777777] block mb-1">Height</span>
								<span class="text-[#111111] font-medium">173 cm / 5&apos;8&quot;</span>
							</div>
							<div class="p-3 border border-[#E5E5E5]">
								<span class="text-[#777777] block mb-1">Size Worn</span>
								<span class="text-[#111111] font-medium">Size M</span>
							</div>
						</div>
					</div>
				</div>

				<!-- Panel: Certificates -->
				<div data-drawer-section="certificates" class="space-y-6 hidden">
					<div>
						<h3 class="text-xs uppercase tracking-[0.16em] text-[#777777] mb-3 font-medium">
							Verified Accreditations
						</h3>
						<div class="space-y-3">
							<?php foreach ( $pdata['certificates'] as $cert ) : ?>
								<div class="p-4 border border-[#E5E5E5] flex items-start gap-3 bg-[#FAF8F5]">
									<?php echo jabasoo_icon( 'shield-check', 18, 'text-[#111111] mt-0.5 shrink-0' ); ?>
									<div>
										<p class="text-sm font-medium text-[#111111]"><?php echo esc_html( $cert ); ?></p>
										<p class="text-xs text-[#777777] mt-0.5">
											Audited across certified Indian spinning and dye mills.
										</p>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="border-t border-[#E5E5E5] pt-6">
						<h3 class="text-xs uppercase tracking-[0.16em] text-[#777777] mb-2 font-medium">
							Supply Chain Transparency
						</h3>
						<p class="text-xs text-[#555555] leading-relaxed">
							Sourced directly from partner mills in Coimbatore, Tirupur, and Gujarat with AZO-free garment dyes and pre-shrunk enzyme finishing.
						</p>
					</div>
				</div>

				<!-- Panel: Returns -->
				<div data-drawer-section="returns" class="space-y-6 hidden">
					<div class="flex items-start gap-3.5 p-4 bg-[#F5F5F5] border border-[#E5E5E5]">
						<?php echo jabasoo_icon( 'truck', 20, 'text-[#111111] mt-0.5 shrink-0' ); ?>
						<div>
							<h4 class="text-sm font-medium text-[#111111]">
								7-Day Hassle-Free Returns &amp; Exchanges
							</h4>
							<p class="text-xs text-[#555555] mt-1 leading-relaxed">
								Complimentary doorstep pick-up for size exchanges and returns across every Indian pincode within 7 days of delivery.
							</p>
						</div>
					</div>

					<div class="space-y-3">
						<h3 class="text-xs uppercase tracking-[0.16em] text-[#777777] font-medium">
							Return Requirements
						</h3>
						<ul class="space-y-2 text-xs text-[#555555]">
							<li class="flex items-start gap-2">
								<span class="w-1 h-1 rounded-full bg-[#111111] mt-1.5"></span>
								<span>Items must be unwashed, unworn, and unaltered in original condition.</span>
							</li>
							<li class="flex items-start gap-2">
								<span class="w-1 h-1 rounded-full bg-[#111111] mt-1.5"></span>
								<span>Original tags and packaging must remain intact.</span>
							</li>
							<li class="flex items-start gap-2">
								<span class="w-1 h-1 rounded-full bg-[#111111] mt-1.5"></span>
								<span>Exchanges for alternative sizes ship free of charge.</span>
							</li>
						</ul>
					</div>

					<div class="border-t border-[#E5E5E5] pt-4 text-xs text-[#777777]">
						<p>Questions? Contact concierge@jabasoo.in or +91 98450 12890.</p>
					</div>
				</div>

				<!-- Panel: Size Guide -->
				<div data-drawer-section="size-guide" class="space-y-6 hidden">
					<div class="flex items-center justify-between">
						<p class="text-xs text-[#777777]">
							Standard Garment Body Measurements
						</p>
						<div class="flex border border-[#E5E5E5]">
							<button
								type="button"
								data-size-unit="cm"
								class="size-unit-btn px-3 py-1 text-xs font-medium transition-colors bg-[#111111] text-white cursor-pointer"
							>
								CM
							</button>
							<button
								type="button"
								data-size-unit="in"
								class="size-unit-btn px-3 py-1 text-xs font-medium transition-colors text-[#777777] hover:text-[#111111] cursor-pointer"
							>
								INCHES
							</button>
						</div>
					</div>

					<div class="border border-[#E5E5E5] overflow-x-auto">
						<table class="w-full text-left text-xs border-collapse">
							<thead>
								<tr class="bg-[#F5F5F5] border-b border-[#E5E5E5] text-[#777777] uppercase tracking-[0.1em]">
									<th class="p-3 font-medium">Size</th>
									<th class="p-3 font-medium">Bust (<span class="size-unit-label">cm</span>)</th>
									<th class="p-3 font-medium">Waist (<span class="size-unit-label">cm</span>)</th>
									<th class="p-3 font-medium">Hip (<span class="size-unit-label">cm</span>)</th>
								</tr>
							</thead>
							<tbody class="divide-y divide-[#E5E5E5] tabular-nums">
								<?php foreach ( $size_chart as $row ) : ?>
									<tr class="hover:bg-[#FAF8F5] transition-colors">
										<td class="p-3 font-semibold text-[#111111]"><?php echo esc_html( $row['size'] ); ?></td>
										<td class="p-3 text-[#555555]" data-cm="<?php echo esc_attr( $row['bustCm'] ); ?>" data-in="<?php echo esc_attr( $row['bustIn'] ); ?>"><?php echo esc_html( $row['bustCm'] ); ?></td>
										<td class="p-3 text-[#555555]" data-cm="<?php echo esc_attr( $row['waistCm'] ); ?>" data-in="<?php echo esc_attr( $row['waistIn'] ); ?>"><?php echo esc_html( $row['waistCm'] ); ?></td>
										<td class="p-3 text-[#555555]" data-cm="<?php echo esc_attr( $row['hipCm'] ); ?>" data-in="<?php echo esc_attr( $row['hipIn'] ); ?>"><?php echo esc_html( $row['hipCm'] ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>

					<div class="border-t border-[#E5E5E5] pt-6 space-y-3">
						<h3 class="text-xs uppercase tracking-[0.16em] text-[#777777] font-medium flex items-center gap-1.5">
							<?php echo jabasoo_icon( 'ruler', 14 ); ?>
							<span>How to Measure</span>
						</h3>
						<div class="space-y-2 text-xs text-[#555555] leading-relaxed">
							<p><strong>Bust:</strong> Measure around the fullest part of your chest, keeping tape comfortably horizontal.</p>
							<p><strong>Waist:</strong> Measure around your natural waistline, where your trousers naturally rest.</p>
							<p><strong>Hip:</strong> Stand with feet together and measure around the fullest point of your hips.</p>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>
