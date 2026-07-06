<?php
/**
 * Search results template.
 */

get_header();
?>

<main class="min-w-0 flex-1 overflow-x-clip">
	<section class="bg-white py-16">
		<?php thruclean_container_open(); ?>
			<h1 class="font-display text-navy text-[clamp(2rem,4vw,3rem)]">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Search Results for: %s', 'thruclean-ct' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
			<?php if ( have_posts() ) : ?>
				<ul class="font-body mt-8 space-y-4 text-lg">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<li><a class="motion-footer-link text-navy hover:underline" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
						<?php
					endwhile;
					?>
				</ul>
			<?php else : ?>
				<p class="font-body mt-6 text-lg"><?php esc_html_e( 'No results found.', 'thruclean-ct' ); ?></p>
			<?php endif; ?>
		<?php thruclean_container_close(); ?>
	</section>
</main>

<?php
get_footer();
