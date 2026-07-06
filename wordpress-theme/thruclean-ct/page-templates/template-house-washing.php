<?php
/**
 * House Washing page template.
 *
 * Template Name: House Washing
 */

get_header();
?>

<main class="min-w-0 flex-1 overflow-x-clip">
	<?php
	get_template_part( 'template-parts/sections/house-washing-hero' );
	get_template_part( 'template-parts/sections/house-washing-trust-badges' );
	get_template_part( 'template-parts/sections/house-washing-intro' );
	get_template_part( 'template-parts/sections/process-step-grid' );
	get_template_part( 'template-parts/sections/why-choose-split' );
	get_template_part( 'template-parts/sections/house-washing-service-area' );
	get_template_part( 'template-parts/sections/siding-types-section' );
	get_template_part( 'template-parts/sections/faq-accordion' );
	get_template_part( 'template-parts/sections/trust-contact-bar' );
	get_template_part( 'template-parts/sections/house-washing-testimonials' );
	get_template_part( 'template-parts/sections/house-washing-final-cta' );
	?>
</main>

<?php
get_footer();
