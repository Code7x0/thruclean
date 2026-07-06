<?php
/**
 * Front page template.
 */

get_header();
?>

<main class="min-w-0 flex-1 overflow-x-clip">
	<?php
	get_template_part( 'template-parts/sections/hero-section' );
	get_template_part( 'template-parts/sections/trust-badges-section' );
	get_template_part( 'template-parts/sections/intro-section' );
	get_template_part( 'template-parts/sections/services-section' );
	get_template_part( 'template-parts/sections/service-area-section' );
	get_template_part( 'template-parts/sections/why-choose-us-section' );
	get_template_part( 'template-parts/sections/how-it-works-section' );
	get_template_part( 'template-parts/sections/trust-contact-bar' );
	get_template_part( 'template-parts/sections/testimonials-section' );
	get_template_part( 'template-parts/sections/before-after-section' );
	get_template_part( 'template-parts/sections/final-cta-section' );
	?>
</main>

<?php
get_footer();
