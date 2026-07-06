<?php
/**
 * Single post template.
 */

get_header();
?>

<main class="min-w-0 flex-1 overflow-x-clip">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="bg-white py-16">
			<?php thruclean_container_open(); ?>
				<h1 class="font-display text-navy text-[clamp(2rem,4vw,3rem)]"><?php the_title(); ?></h1>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="relative mt-8 aspect-[16/9] overflow-hidden">
						<?php the_post_thumbnail( 'large', array( 'class' => 'absolute inset-0 h-full w-full object-cover' ) ); ?>
					</div>
				<?php endif; ?>
				<div class="font-body mt-8 text-lg leading-relaxed">
					<?php the_content(); ?>
				</div>
			<?php thruclean_container_close(); ?>
		</section>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
