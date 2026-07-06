<?php
/**
 * Enqueue scripts and styles.
 */

function thruclean_enqueue_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );
	$theme_uri     = get_template_directory_uri();

	wp_enqueue_style(
		'thruclean-google-fonts',
		'https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'thruclean-main',
		$theme_uri . '/assets/css/main.css',
		array( 'thruclean-google-fonts' ),
		$theme_version
	);

	wp_enqueue_script(
		'thruclean-theme',
		$theme_uri . '/assets/js/theme.js',
		array(),
		$theme_version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'thruclean_enqueue_assets' );

function thruclean_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'thruclean_resource_hints', 10, 2 );
