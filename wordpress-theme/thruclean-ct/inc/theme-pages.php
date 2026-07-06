<?php
/**
 * Registered theme pages and template mapping.
 */

if ( ! function_exists( 'thruclean_get_page_definitions' ) ) {
	/**
	 * Default pages created on theme activation.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	function thruclean_get_page_definitions() {
		return array(
			'home'                   => array(
				'title'    => 'Home',
				'template' => '',
				'menu'     => array(
					'primary' => array( 'order' => 1 ),
					'footer'  => array( 'order' => 1 ),
				),
			),
			'about'                  => array(
				'title'    => 'About',
				'template' => 'page-templates/template-about.php',
				'menu'     => array(
					'primary' => array( 'order' => 2 ),
					'footer'  => array( 'order' => 2 ),
				),
			),
			'contact'                => array(
				'title'    => 'Contact',
				'template' => 'page-templates/template-contact.php',
				'menu'     => array(
					'primary' => array( 'order' => 4, 'label' => 'Contact us' ),
					'footer'  => array( 'order' => 6, 'label' => 'Contact us' ),
				),
			),
			'house-washing'          => array(
				'title'    => 'House Washing',
				'template' => 'page-templates/template-house-washing.php',
				'menu'     => array(
					'primary_services' => array( 'order' => 1 ),
					'footer'           => array( 'order' => 3 ),
				),
			),
			'window-cleaning'        => array(
				'title'        => 'Window Cleaning',
				'template'     => 'page-templates/template-service-page.php',
				'service_slug' => 'window-cleaning',
				'menu'         => array(
					'primary_services' => array( 'order' => 2 ),
					'footer'           => array( 'order' => 4 ),
				),
			),
			'solar-panel-cleaning'   => array(
				'title'        => 'Solar Panel Cleaning',
				'template'     => 'page-templates/template-service-page.php',
				'service_slug' => 'solar-panel-cleaning',
				'menu'         => array(
					'primary_services' => array( 'order' => 3 ),
					'footer'           => array( 'order' => 5 ),
				),
			),
		);
	}
}

if ( ! function_exists( 'thruclean_get_primary_menu_extras' ) ) {
	/**
	 * Non-page primary menu items (anchors).
	 *
	 * @return array<int, array<string, mixed>>
	 */
	function thruclean_get_primary_menu_extras() {
		return array(
			array(
				'key'   => 'services',
				'label' => 'Services',
				'url'   => thruclean_anchor_url( 'services' ),
				'order' => 3,
			),
		);
	}
}

if ( ! function_exists( 'thruclean_get_page_template_for_slug' ) ) {
	/**
	 * Resolve the PHP template for a page slug.
	 *
	 * @param string $slug Page slug.
	 * @return string Template path relative to theme root, or empty string.
	 */
	function thruclean_get_page_template_for_slug( $slug ) {
		$definitions = thruclean_get_page_definitions();

		if ( isset( $definitions[ $slug ]['template'] ) && $definitions[ $slug ]['template'] ) {
			return $definitions[ $slug ]['template'];
		}

		if ( thruclean_get_service_config( $slug ) ) {
			return 'page-templates/template-service-page.php';
		}

		return '';
	}
}

if ( ! function_exists( 'thruclean_get_page_by_slug' ) ) {
	/**
	 * @param string $slug Page slug.
	 * @return WP_Post|null
	 */
	function thruclean_get_page_by_slug( $slug ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );

		return $page instanceof WP_Post ? $page : null;
	}
}

if ( ! function_exists( 'thruclean_page_url' ) ) {
	/**
	 * Permalink for a theme page by slug, with optional hash fragment.
	 *
	 * @param string $slug Page slug. Use empty string for front page.
	 * @param string $hash Optional fragment without #.
	 * @return string
	 */
	function thruclean_page_url( $slug, $hash = '' ) {
		if ( '' === $slug || 'home' === $slug ) {
			$url = home_url( '/' );
		} else {
			$page = thruclean_get_page_by_slug( $slug );
			if ( $page ) {
				$url = get_permalink( $page );
			} else {
				$url = home_url( '/' . trim( $slug, '/' ) . '/' );
			}
		}

		if ( $hash ) {
			$url = strtok( $url, '#' ) . '#' . ltrim( $hash, '#' );
		}

		return $url;
	}
}

if ( ! function_exists( 'thruclean_anchor_url' ) ) {
	/**
	 * Front-page anchor URL (About, Services sections).
	 *
	 * @param string $fragment Fragment id without #.
	 * @return string
	 */
	function thruclean_anchor_url( $fragment ) {
		return thruclean_page_url( 'home', $fragment );
	}
}
