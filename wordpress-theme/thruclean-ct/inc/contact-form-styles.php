<?php
/**
 * Contact form styling and plugin integration.
 */

function thruclean_disable_cf7_default_css() {
	if ( ! class_exists( 'WPCF7' ) ) {
		return;
	}

	add_filter( 'wpcf7_load_css', '__return_false' );
}
add_action( 'wp_enqueue_scripts', 'thruclean_disable_cf7_default_css', 20 );

function thruclean_enqueue_contact_form_styles() {
	if ( ! is_page( 'contact' ) ) {
		return;
	}

	wp_enqueue_style(
		'thruclean-contact-forms',
		get_template_directory_uri() . '/assets/css/contact-forms.css',
		array( 'thruclean-main' ),
		THRUCLEAN_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'thruclean_enqueue_contact_form_styles', 30 );

/**
 * Recommended Contact Form 7 markup (for admin reference).
 *
 * @return string
 */
function thruclean_get_recommended_cf7_markup() {
	return <<<'HTML'
<div class="thruclean-form-grid">
<p><label class="screen-reader-text">First Name</label>[text* first-name autocomplete:given-name placeholder "First Name"]</p>
<p><label class="screen-reader-text">Last Name</label>[text* last-name autocomplete:family-name placeholder "Last Name"]</p>
<p><label class="screen-reader-text">Email</label>[email* your-email autocomplete:email placeholder "Email"]</p>
<p><label class="screen-reader-text">Phone Number</label>[tel* your-phone autocomplete:tel placeholder "Phone Number"]</p>
</div>
<p class="thruclean-form-submit">[submit "GET A FREE QUOTE"]</p>
HTML;
}

function thruclean_cf7_form_notice() {
	if ( ! current_user_can( 'manage_options' ) || ! class_exists( 'WPCF7' ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'wpcf7_contact_form' !== $screen->id ) {
		return;
	}

	echo '<div class="notice notice-info"><p><strong>';
	echo esc_html__( 'Thru Clean CT:', 'thruclean-ct' );
	echo '</strong> ';
	echo esc_html__( 'Replace the default form fields with the recommended markup (First Name, Last Name, Email, Phone in a 2-column grid) so the contact page matches the site design.', 'thruclean-ct' );
	echo '</p><textarea readonly rows="8" class="large-text code" onclick="this.select();">';
	echo esc_textarea( thruclean_get_recommended_cf7_markup() );
	echo '</textarea></div>';
}
add_action( 'admin_notices', 'thruclean_cf7_form_notice' );
