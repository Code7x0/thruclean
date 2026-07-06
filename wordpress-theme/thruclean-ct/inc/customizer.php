<?php
/**
 * Theme Customizer settings.
 */

function thruclean_customize_register( $wp_customize ) {
	$site = thruclean_get_site();

	$wp_customize->add_section(
		'thruclean_contact',
		array(
			'title'    => __( 'Contact & Map', 'thruclean-ct' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'thruclean_contact_form_shortcode',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'thruclean_contact_form_shortcode',
		array(
			'label'       => __( 'Contact Form Shortcode', 'thruclean-ct' ),
			'description' => __( 'Paste a form plugin shortcode (Fluent Forms, WPForms, Contact Form 7, etc.).', 'thruclean-ct' ),
			'section'     => 'thruclean_contact',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'thruclean_map_embed_src',
		array(
			'default'           => $site['map_embed_src'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		'thruclean_map_embed_src',
		array(
			'label'       => __( 'Google Maps Embed URL', 'thruclean-ct' ),
			'description' => __( 'Paste the iframe embed src URL from Google Maps.', 'thruclean-ct' ),
			'section'     => 'thruclean_contact',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting(
		'thruclean_maps_link',
		array(
			'default'           => $site['maps_href'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		'thruclean_maps_link',
		array(
			'label'   => __( 'Google Maps Link URL', 'thruclean-ct' ),
			'section' => 'thruclean_contact',
			'type'    => 'url',
		)
	);
}
add_action( 'customize_register', 'thruclean_customize_register' );
