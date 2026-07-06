<?php
/**
 * About page template.
 *
 * Template Name: About Page
 */

get_header();
?>

<main class="min-w-0 flex-1 overflow-x-clip">
	<?php
	get_template_part( 'template-parts/sections/about-hero' );
	get_template_part( 'template-parts/sections/about-content' );
	?>
</main>

<?php
get_footer();
