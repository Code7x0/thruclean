<?php
/**
 * Thru Clean CT theme bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'THRUCLEAN_THEME_VERSION', '1.0.0' );

require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/theme-pages.php';
require get_template_directory() . '/inc/service-configs.php';
require get_template_directory() . '/inc/theme-setup.php';
require get_template_directory() . '/inc/page-templates.php';
require get_template_directory() . '/inc/navigation.php';
require get_template_directory() . '/inc/theme-activation.php';
require get_template_directory() . '/inc/permalink-notice.php';
require get_template_directory() . '/inc/contact-form-styles.php';
require get_template_directory() . '/inc/enqueue.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/meta-boxes.php';

/**
 * Register widget areas.
 */
function thruclean_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer Widgets', 'thruclean-ct' ),
			'id'            => 'footer-1',
			'description'   => __( 'Optional footer widget area.', 'thruclean-ct' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="font-display text-xl text-white">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'thruclean_widgets_init' );

/**
 * Render service page sections.
 *
 * @param string $slug Service page slug.
 */
function thruclean_render_service_page( $slug ) {
	global $thruclean_service_config;

	$thruclean_service_config = thruclean_get_service_config( $slug );

	if ( empty( $thruclean_service_config ) ) {
		return;
	}

	get_template_part( 'template-parts/sections/service', 'hero' );
	get_template_part( 'template-parts/sections/service', 'trust-badges' );
	get_template_part( 'template-parts/sections/service', 'intro' );
	get_template_part( 'template-parts/sections/service', 'process-grid' );
	get_template_part( 'template-parts/sections/service', 'why-choose' );
	get_template_part( 'template-parts/sections/service', 'area' );
	get_template_part( 'template-parts/sections/service', 'types-carousel' );
	get_template_part( 'template-parts/sections/service', 'faq' );
	get_template_part( 'template-parts/sections/trust-contact-bar' );
	get_template_part( 'template-parts/sections/service', 'testimonials' );
	get_template_part( 'template-parts/sections/service', 'final-cta' );
}
