<?php
/**
 * Admin meta boxes.
 */

function thruclean_add_service_meta_box() {
	add_meta_box(
		'thruclean_service_slug',
		__( 'Service Page Slug', 'thruclean-ct' ),
		'thruclean_render_service_slug_meta_box',
		'page',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'thruclean_add_service_meta_box' );

/**
 * @param WP_Post $post Current post.
 */
function thruclean_render_service_slug_meta_box( $post ) {
	wp_nonce_field( 'thruclean_save_service_slug', 'thruclean_service_slug_nonce' );

	$value = get_post_meta( $post->ID, '_thruclean_service_slug', true );
	?>
	<p>
		<label for="thruclean_service_slug"><?php esc_html_e( 'Config slug', 'thruclean-ct' ); ?></label>
		<input
			type="text"
			id="thruclean_service_slug"
			name="thruclean_service_slug"
			value="<?php echo esc_attr( $value ); ?>"
			class="widefat"
			placeholder="window-cleaning"
		/>
	</p>
	<p class="description">
		<?php esc_html_e( 'Used by the Service Page template. Examples: window-cleaning, solar-panel-cleaning.', 'thruclean-ct' ); ?>
	</p>
	<?php
}

/**
 * @param int $post_id Post ID.
 */
function thruclean_save_service_slug_meta( $post_id ) {
	if ( ! isset( $_POST['thruclean_service_slug_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['thruclean_service_slug_nonce'] ) ), 'thruclean_save_service_slug' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$slug = isset( $_POST['thruclean_service_slug'] ) ? sanitize_title( wp_unslash( $_POST['thruclean_service_slug'] ) ) : '';
	update_post_meta( $post_id, '_thruclean_service_slug', $slug );
}
add_action( 'save_post_page', 'thruclean_save_service_slug_meta' );
