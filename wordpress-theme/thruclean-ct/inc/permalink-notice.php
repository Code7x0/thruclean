<?php
/**
 * Admin guidance when pretty permalinks may not be routing correctly.
 */

function thruclean_permalink_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_GET['thruclean_dismiss_permalink_notice'] ) ) {
		check_admin_referer( 'thruclean_dismiss_permalink_notice' );
		update_option( 'thruclean_permalink_notice_dismissed', 1 );
		return;
	}

	if ( get_option( 'thruclean_permalink_notice_dismissed' ) ) {
		return;
	}

	if ( '' === get_option( 'permalink_structure' ) ) {
		return;
	}

	$contact = thruclean_get_page_by_slug( 'contact' );
	if ( ! $contact ) {
		return;
	}

	$plain_url  = home_url( '/?pagename=contact' );
	$pretty_url = get_permalink( $contact );

	echo '<div class="notice notice-warning"><p><strong>';
	echo esc_html__( 'Thru Clean CT: If nav links show an Apache "Not Found" error, pretty permalinks are not reaching WordPress.', 'thruclean-ct' );
	echo '</strong></p><ol style="margin-left:1.25rem; list-style:decimal;">';
	echo '<li>' . esc_html__( 'Settings → Permalinks → Post name → Save Changes', 'thruclean-ct' ) . '</li>';
	echo '<li>' . esc_html__( 'Copy wordpress-theme/setup/.htaccess to your WordPress root (folder with wp-config.php)', 'thruclean-ct' ) . '</li>';
	echo '<li>' . esc_html__( 'Apache: enable mod_rewrite and AllowOverride All for your DocumentRoot, then restart Apache', 'thruclean-ct' ) . '</li>';
	echo '</ol><p>';
	printf(
		/* translators: 1: pretty test URL, 2: plain test URL */
		esc_html__( 'Test: %1$s should load Contact. If only %2$s works, fix .htaccess / Apache rewrites.', 'thruclean-ct' ),
		'<a href="' . esc_url( $pretty_url ) . '" target="_blank" rel="noopener">' . esc_html( $pretty_url ) . '</a>',
		'<a href="' . esc_url( $plain_url ) . '" target="_blank" rel="noopener">' . esc_html( $plain_url ) . '</a>'
	);
	echo '</p><p><a class="button button-primary" href="' . esc_url( admin_url( 'options-permalink.php' ) ) . '">';
	echo esc_html__( 'Open Permalink Settings', 'thruclean-ct' );
	echo '</a> ';
	echo '<a class="button" href="' . esc_url( wp_nonce_url( admin_url( '?thruclean_dismiss_permalink_notice=1' ), 'thruclean_dismiss_permalink_notice' ) ) . '">';
	echo esc_html__( 'Dismiss', 'thruclean-ct' );
	echo '</a></p></div>';
}
add_action( 'admin_notices', 'thruclean_permalink_admin_notice' );

/**
 * Flush rewrite rules when requested from admin.
 */
function thruclean_maybe_flush_rewrites() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( ! isset( $_GET['thruclean_flush_rewrites'] ) ) {
		return;
	}

	check_admin_referer( 'thruclean_flush_rewrites' );
	flush_rewrite_rules( true );
	wp_safe_redirect( admin_url( 'options-permalink.php?settings-updated=true' ) );
	exit;
}
add_action( 'admin_init', 'thruclean_maybe_flush_rewrites' );
