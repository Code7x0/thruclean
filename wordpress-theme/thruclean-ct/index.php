<?php
/**
 * Fallback index template.
 */

get_header();
?>

<main class="min-w-0 flex-1 overflow-x-clip">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<section class="bg-white py-16">
				<?php thruclean_container_open(); ?>
					<h1 class="font-display text-navy text-[clamp(2rem,4vw,3rem)]"><?php the_title(); ?></h1>
					<div class="font-body mt-8 text-lg leading-relaxed">
						<?php the_content(); ?>
					</div>
				<?php thruclean_container_close(); ?>
			</section>
			<?php
		endwhile;
		?>
	<?php endif; ?>
</main>

<?php
get_footer();
