<?php
/**
 * Theme activation: pages, menus, permalinks, homepage.
 */

function thruclean_run_theme_setup() {
	thruclean_ensure_pretty_permalinks();
	thruclean_create_default_pages();
	thruclean_create_default_menus();
	thruclean_configure_reading_settings();
	flush_rewrite_rules( true );
	update_option( 'thruclean_theme_setup_version', THRUCLEAN_THEME_VERSION );
}
add_action( 'after_switch_theme', 'thruclean_run_theme_setup' );

/**
 * Ensure required pages exist on any request (covers upload without re-activation).
 */
function thruclean_bootstrap_theme_content() {
	static $bootstrapped = false;

	if ( $bootstrapped ) {
		return;
	}

	$bootstrapped = true;
	$missing      = false;

	foreach ( array_keys( thruclean_get_page_definitions() ) as $slug ) {
		if ( ! thruclean_get_page_by_slug( $slug ) ) {
			$missing = true;
			break;
		}
	}

	if ( ! $missing ) {
		return;
	}

	thruclean_ensure_pretty_permalinks();
	thruclean_create_default_pages();
	thruclean_create_default_menus();
	thruclean_configure_reading_settings();
	flush_rewrite_rules( true );
	update_option( 'thruclean_theme_setup_version', THRUCLEAN_THEME_VERSION );
}
add_action( 'init', 'thruclean_bootstrap_theme_content', 5 );

/**
 * Point existing About menu items at the /about page instead of /#about.
 */
function thruclean_sync_about_menu_links() {
	$about = thruclean_get_page_by_slug( 'about' );
	if ( ! $about ) {
		return;
	}

	$about_url = get_permalink( $about );
	$locations = array( 'primary', 'footer' );

	foreach ( $locations as $location ) {
		$menu_id = thruclean_get_assigned_menu_id( $location );
		if ( ! $menu_id ) {
			continue;
		}

		$items = wp_get_nav_menu_items( $menu_id );
		if ( empty( $items ) ) {
			continue;
		}

		foreach ( $items as $item ) {
			if ( 'About' !== $item->title ) {
				continue;
			}

			if ( 'post_type' === $item->type && (int) $item->object_id === (int) $about->ID ) {
				continue;
			}

			wp_update_nav_menu_item(
				$menu_id,
				$item->ID,
				array(
					'menu-item-title'     => 'About',
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $about->ID,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $item->menu_order,
				)
			);
		}
	}
}
add_action( 'init', 'thruclean_sync_about_menu_links', 20 );

/**
 * @param string $location Theme menu location.
 * @return int
 */
function thruclean_get_assigned_menu_id( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return 0;
	}

	return (int) $locations[ $location ];
}

function thruclean_ensure_pretty_permalinks() {
	if ( '' === get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
}

function thruclean_create_default_pages() {
	$definitions = thruclean_get_page_definitions();

	foreach ( $definitions as $slug => $definition ) {
		$existing = thruclean_get_page_by_slug( $slug );

		if ( $existing ) {
			thruclean_assign_page_template_meta( $existing->ID, $slug );
			if ( ! empty( $definition['service_slug'] ) ) {
				update_post_meta( $existing->ID, '_thruclean_service_slug', $definition['service_slug'] );
			}
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_title'   => $definition['title'],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			),
			true
		);

		if ( is_wp_error( $page_id ) || ! $page_id ) {
			continue;
		}

		thruclean_assign_page_template_meta( $page_id, $slug );

		if ( ! empty( $definition['service_slug'] ) ) {
			update_post_meta( $page_id, '_thruclean_service_slug', $definition['service_slug'] );
		}
	}
}

function thruclean_configure_reading_settings() {
	$home = thruclean_get_page_by_slug( 'home' );
	if ( ! $home ) {
		return;
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home->ID );

	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page === $home->ID ) {
		update_option( 'page_for_posts', 0 );
	}
}

function thruclean_get_or_create_menu( $name ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		return (int) $menu->term_id;
	}

	$menu_id = wp_create_nav_menu( $name );
	return is_wp_error( $menu_id ) ? 0 : (int) $menu_id;
}

function thruclean_menu_is_empty( $menu_id ) {
	$items = wp_get_nav_menu_items( $menu_id );
	return empty( $items );
}

function thruclean_create_default_menus() {
	$primary_id = thruclean_get_or_create_menu( 'Primary Menu' );
	$footer_id  = thruclean_get_or_create_menu( 'Footer Menu' );

	if ( $primary_id && thruclean_menu_is_empty( $primary_id ) ) {
		thruclean_populate_primary_menu( $primary_id );
	}

	if ( $footer_id && thruclean_menu_is_empty( $footer_id ) ) {
		thruclean_populate_footer_menu( $footer_id );
	}

	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	$changed   = false;

	if ( $primary_id && empty( $locations['primary'] ) ) {
		$locations['primary'] = $primary_id;
		$changed              = true;
	}

	if ( $footer_id && empty( $locations['footer'] ) ) {
		$locations['footer'] = $footer_id;
		$changed             = true;
	}

	if ( $changed ) {
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}

function thruclean_populate_primary_menu( $menu_id ) {

	$definitions = thruclean_get_page_definitions();
	$item_ids    = array();

	// Home.
	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'    => 'Home',
			'menu-item-url'      => thruclean_page_url( 'home' ),
			'menu-item-type'     => 'custom',
			'menu-item-status'   => 'publish',
			'menu-item-position' => 1,
		)
	);

	// About page.
	$about = thruclean_get_page_by_slug( 'about' );
	if ( $about ) {
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => 'About',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $about->ID,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => 2,
			)
		);
	}

	// Services parent.
	$services_parent = wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'     => 'Services',
			'menu-item-url'       => thruclean_anchor_url( 'services' ),
			'menu-item-type'      => 'custom',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => 3,
			'menu-item-classes'   => 'services-menu',
		)
	);

	$service_order = array();
	foreach ( $definitions as $slug => $definition ) {
		if ( empty( $definition['menu']['primary_services'] ) ) {
			continue;
		}
		$service_order[ $definition['menu']['primary_services']['order'] ] = $slug;
	}
	ksort( $service_order );

	$position = 1;
	foreach ( $service_order as $slug ) {
		$page = thruclean_get_page_by_slug( $slug );
		if ( ! $page ) {
			continue;
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $definitions[ $slug ]['title'],
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page->ID,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $services_parent,
				'menu-item-position'  => $position,
			)
		);
		++$position;
	}

	// Contact.
	$contact = thruclean_get_page_by_slug( 'contact' );
	if ( $contact ) {
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => 'Contact us',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $contact->ID,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => 4,
			)
		);
	}
}

function thruclean_populate_footer_menu( $menu_id ) {

	$definitions = thruclean_get_page_definitions();
	$entries     = array();

	foreach ( $definitions as $slug => $definition ) {
		if ( empty( $definition['menu']['footer'] ) ) {
			continue;
		}

		if ( 'home' === $slug ) {
			$entries[] = array(
				'custom'   => true,
				'label'    => $definition['menu']['footer']['label'] ?? $definition['title'],
				'url'      => thruclean_page_url( 'home' ),
				'position' => $definition['menu']['footer']['order'],
			);
			continue;
		}

		$page = thruclean_get_page_by_slug( $slug );
		if ( ! $page ) {
			continue;
		}

		$entries[] = array(
			'page'     => $page,
			'label'    => $definition['menu']['footer']['label'] ?? $definition['title'],
			'position' => $definition['menu']['footer']['order'],
		);
	}

	usort(
		$entries,
		function ( $a, $b ) {
			return $a['position'] <=> $b['position'];
		}
	);

	foreach ( $entries as $entry ) {
		if ( ! empty( $entry['custom'] ) ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'    => $entry['label'],
					'menu-item-url'      => $entry['url'],
					'menu-item-type'     => 'custom',
					'menu-item-status'   => 'publish',
					'menu-item-position' => $entry['position'],
				)
			);
			continue;
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $entry['label'],
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $entry['page']->ID,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $entry['position'],
			)
		);
	}
}

/**
 * Admin notice after setup.
 */
function thruclean_setup_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$home = thruclean_get_page_by_slug( 'home' );
	if ( ! $home ) {
		return;
	}

	if ( THRUCLEAN_THEME_VERSION !== get_option( 'thruclean_theme_setup_version', '' ) ) {
		return;
	}

	if ( get_option( 'thruclean_setup_notice_dismissed' ) ) {
		return;
	}

	$contact_shortcode = get_theme_mod( 'thruclean_contact_form_shortcode', '' );
	if ( $contact_shortcode ) {
		return;
	}

	echo '<div class="notice notice-info is-dismissible"><p>';
	echo esc_html__( 'Thru Clean CT: Pages and menus are ready. Add your contact form shortcode under Appearance → Customize → Contact & Map.', 'thruclean-ct' );
	echo '</p></div>';
}
add_action( 'admin_notices', 'thruclean_setup_admin_notice' );
