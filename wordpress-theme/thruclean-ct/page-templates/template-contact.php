<?php
/**
 * Contact page template.
 *
 * Template Name: Contact Page
 */

get_header();
?>

<main class="min-w-0 flex-1 overflow-x-clip">
	<?php
	get_template_part( 'template-parts/sections/contact-hero' );
	get_template_part( 'template-parts/sections/contact-intro' );
	get_template_part( 'template-parts/sections/contact-form-section' );
	get_template_part( 'template-parts/sections/contact-map-section' );
	?>
</main>

<?php
get_footer();
