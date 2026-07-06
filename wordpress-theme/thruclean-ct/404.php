<?php
/**
 * 404 template.
 */

get_header();
?>

<main class="min-w-0 flex-1 overflow-x-clip">
	<section class="bg-white py-24">
		<?php thruclean_container_open(); ?>
			<h1 class="font-display text-navy text-[clamp(2rem,4vw,3rem)]"><?php esc_html_e( 'Page Not Found', 'thruclean-ct' ); ?></h1>
			<p class="font-body mt-6 text-lg text-black/80"><?php esc_html_e( 'The page you are looking for could not be found.', 'thruclean-ct' ); ?></p>
			<div class="mt-10">
				<?php echo thruclean_button( __( 'Return Home', 'thruclean-ct' ), thruclean_page_url( 'home' ), 'primary-lg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php thruclean_container_close(); ?>
	</section>
</main>

<?php
get_footer();
