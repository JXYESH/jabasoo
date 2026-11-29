<?php
/**
 * Jabasoo Footer Template
 *
 * @package Jabasoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</main>

	<footer id="site-footer" class="w-full bg-white text-[#0A0A0A] border-t border-[#E5E7EB]">
		<div class="w-full px-4 sm:px-6 md:px-10 lg:px-14 py-16 md:py-20">

			<!-- Top Grid: Brand & Dispatch -->
			<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 pb-14 border-b border-[#E5E7EB]">

				<!-- Brand & Indian Atelier Information -->
				<div class="lg:col-span-7 space-y-6">
					<a
						href="<?php echo esc_url( home_url( '/' ) ); ?>"
						class="flex items-center gap-3 text-left group cursor-pointer w-fit"
						aria-label="Jabasoo Home"
					>
						<?php echo jabasoo_logo_svg( 22, 'text-[#0A0A0A]' ); ?>
						<span class="font-brand text-3xl md:text-4xl text-[#0A0A0A] leading-none">
							Jabasoo
						</span>
					</a>

					<p class="text-xs text-[#71717A] max-w-lg leading-relaxed font-light">
						Everyday Indian casuals &amp; loungewear crafted from breathable cottons, relaxed mulmul, and heavyweight french terry. Designed for effortless daily living.
					</p>

					<!-- Indian Atelier Details -->
					<div class="space-y-2 pt-2 text-xs text-[#475569] font-light">
						<div class="flex items-start gap-2.5">
							<?php echo jabasoo_icon( 'map-pin', 14, 'text-[#0A0A0A] shrink-0 mt-0.5' ); ?>
							<span>14 The Courtyard, 12th Main Road, Indiranagar, Bengaluru, Karnataka 560038, India</span>
						</div>
						<div class="flex flex-wrap items-center gap-6 pt-1">
							<div class="flex items-center gap-2">
								<?php echo jabasoo_icon( 'phone', 13, 'text-[#0A0A0A] shrink-0' ); ?>
								<a href="tel:+919845012890" class="hover:text-[#0A0A0A] transition-colors">+91 98450 12890</a>
							</div>
							<div class="flex items-center gap-2">
								<?php echo jabasoo_icon( 'mail', 13, 'text-[#0A0A0A] shrink-0' ); ?>
								<a href="mailto:concierge@jabasoo.in" class="hover:text-[#0A0A0A] transition-colors">concierge@jabasoo.in</a>
							</div>
						</div>
					</div>
				</div>

				<!-- Minimal Single-line Dispatch -->
				<div class="lg:col-span-5 flex flex-col justify-end space-y-3">
					<span class="text-[10px] tracking-[0.25em] uppercase text-[#71717A] font-medium block">
						ATELIER DISPATCH
					</span>
					<p class="text-xs text-[#71717A] font-light">
						Invitations to private fabric releases and seasonal editions.
					</p>

					<p id="dispatch-success-msg" class="hidden text-xs tracking-wider uppercase text-[#0A0A0A] font-medium pt-2">
						Thank you. You will receive private collection previews.
					</p>

					<form id="atelier-dispatch-form" class="flex items-center border-b border-[#0A0A0A] pb-2 pt-1">
						<input
							type="email"
							id="atelier-dispatch-email"
							required
							placeholder="Enter your email address"
							class="w-full bg-transparent text-xs text-[#0A0A0A] placeholder:text-[#9CA3AF] focus:outline-none"
						/>
						<button
							type="submit"
							class="text-xs uppercase tracking-[0.2em] font-medium text-[#0A0A0A] hover:text-[#71717A] transition-colors ml-4 shrink-0 flex items-center gap-1.5 cursor-pointer"
						>
							<span>Join</span>
							<?php echo jabasoo_icon( 'arrow-right', 12 ); ?>
						</button>
					</form>
				</div>
			</div>

			<!-- Bottom Strip: Policy Links, Designer Credit & Copyright -->
			<div class="pt-8 flex flex-col md:flex-row md:items-center justify-between gap-6 text-xs text-[#71717A]">
				<nav class="flex flex-wrap items-center gap-x-6 gap-y-2 uppercase tracking-[0.16em] text-[11px] font-medium text-[#0A0A0A]" aria-label="Footer Navigation">
					<button type="button" data-poc-notice="Contact page is omitted in this Homepage Proof-of-Concept." class="hover:text-[#71717A] transition-colors cursor-pointer">
						Contact
					</button>
					<button type="button" data-poc-notice="Shipping &amp; Returns policy page is omitted in this Homepage Proof-of-Concept." class="hover:text-[#71717A] transition-colors cursor-pointer">
						Shipping &amp; Returns
					</button>
					<button type="button" data-poc-notice="Privacy Policy page is omitted in this Homepage Proof-of-Concept." class="hover:text-[#71717A] transition-colors cursor-pointer">
						Privacy Policy
					</button>
					<button type="button" data-poc-notice="Terms of Service page is omitted in this Homepage Proof-of-Concept." class="hover:text-[#71717A] transition-colors cursor-pointer">
						Terms of Service
					</button>
				</nav>

				<div class="flex flex-wrap items-center gap-4 text-[11px] tracking-wider">
					<span class="text-[#0A0A0A] font-medium">
						Designed by <span class="font-semibold text-black tracking-[0.14em]">KRESQ</span>
					</span>
					<span>&bull;</span>
					<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> JABASOO INDIA</span>
				</div>
			</div>

		</div>
	</footer>

	<!-- Non-intrusive Proof-of-Concept Notice Toast -->
	<div
		id="jabasoo-poc-toast"
		role="status"
		aria-live="polite"
		class="fixed bottom-5 right-5 z-50 max-w-xs bg-[#0A0A0A] text-white text-xs px-4 py-3 shadow-xl border border-[#27272A] opacity-0 translate-y-3 pointer-events-none transition-all duration-300"
	></div>

</div><!-- #jabasoo-app -->

<?php wp_footer(); ?>
</body>
</html>
