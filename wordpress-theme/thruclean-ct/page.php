<?php
/**
 * Default page template.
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
				<div class="font-body prose mt-8 max-w-none text-lg leading-relaxed">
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
