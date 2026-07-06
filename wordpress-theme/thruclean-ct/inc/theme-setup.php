<?php
/**
 * Theme setup.
 */

if ( ! function_exists( 'thruclean_setup' ) ) {
	function thruclean_setup() {
		load_theme_textdomain( 'thruclean-ct', get_template_directory() . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo', array(
			'height'      => 112,
			'width'       => 210,
			'flex-height' => true,
			'flex-width'  => true,
		) );
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'customize-selective-refresh-widgets' );

		register_nav_menus(
			array(
				'primary' => __( 'Primary Navigation', 'thruclean-ct' ),
				'footer'  => __( 'Footer Navigation', 'thruclean-ct' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'thruclean_setup' );

/**
 * Style the custom logo to match the original header layout.
 *
 * @param string $html Custom logo markup.
 * @return string
 */
function thruclean_custom_logo_html( $html ) {
	if ( empty( $html ) ) {
		return $html;
	}

	$html = str_replace(
		'class="custom-logo-link"',
		'class="custom-logo-link relative block h-full w-full transition-transform duration-200 ease-out hover:scale-[1.02]"',
		$html
	);

	$html = str_replace(
		'class="custom-logo"',
		'class="custom-logo absolute inset-0 h-full w-full object-contain object-left"',
		$html
	);

	return $html;
}
add_filter( 'get_custom_logo', 'thruclean_custom_logo_html' );
