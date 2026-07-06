<?php
/**
 * Automatic page template assignment by slug.
 */

function thruclean_filter_page_template( $template ) {
	if ( ! is_page() ) {
		return $template;
	}

	$page = get_queried_object();
	if ( ! $page instanceof WP_Post ) {
		return $template;
	}

	$assigned = get_page_template_slug( $page );
	if ( $assigned ) {
		$located = locate_template( $assigned );
		if ( $located ) {
			return $located;
		}
	}

	$mapped = thruclean_get_page_template_for_slug( $page->post_name );
	if ( ! $mapped ) {
		return $template;
	}

	$located = locate_template( $mapped );
	return $located ? $located : $template;
}
add_filter( 'template_include', 'thruclean_filter_page_template', 20 );

/**
 * Ensure service pages carry their config slug meta.
 */
function thruclean_sync_service_page_meta( $post_id, $post, $update ) {
	if ( wp_is_post_revision( $post_id ) || 'page' !== $post->post_type ) {
		return;
	}

	$definitions = thruclean_get_page_definitions();
	$slug        = $post->post_name;

	if ( ! isset( $definitions[ $slug ]['service_slug'] ) ) {
		return;
	}

	$service_slug = $definitions[ $slug ]['service_slug'];
	$current      = get_post_meta( $post_id, '_thruclean_service_slug', true );

	if ( $current !== $service_slug ) {
		update_post_meta( $post_id, '_thruclean_service_slug', $service_slug );
	}
}
add_action( 'save_post_page', 'thruclean_sync_service_page_meta', 10, 3 );

/**
 * Assign stored page template meta when pages are created programmatically.
 *
 * @param int    $post_id Page ID.
 * @param string $slug    Page slug.
 */
function thruclean_assign_page_template_meta( $post_id, $slug ) {
	$template = thruclean_get_page_template_for_slug( $slug );
	if ( $template ) {
		update_post_meta( $post_id, '_wp_page_template', $template );
	}
}
