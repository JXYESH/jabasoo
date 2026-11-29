<?php
/**
 * Standard WordPress Page Template (Handles Cart, Checkout, My Account & regular pages)
 *
 * @package Jabasoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="w-full bg-white text-[#0A0A0A] min-h-[60vh]">
	<div class="w-full max-w-6xl mx-auto px-4 sm:px-6 md:px-10 lg:px-14 py-12 md:py-16">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<header class="pb-8 mb-8 border-b border-[#E5E7EB]">
				<h1 class="text-2xl sm:text-3xl font-light tracking-tight text-[#0A0A0A]">
					<?php the_title(); ?>
				</h1>
			</header>

			<div class="jabasoo-page-content text-sm text-[#0A0A0A]">
				<?php the_content(); ?>
			</div>
			<?php
		endwhile;
		?>
	</div>
</div>

<?php
get_footer();
