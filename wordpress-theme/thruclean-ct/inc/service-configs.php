<?php
/**
 * Load service page configuration from JSON exports.
 */

if ( ! function_exists( 'thruclean_resolve_image_urls' ) ) {
	/**
	 * Recursively convert /images/... paths to theme asset URLs.
	 *
	 * @param mixed $data Config data.
	 * @return mixed
	 */
	function thruclean_resolve_image_urls( $data ) {
		if ( is_string( $data ) ) {
			if ( str_starts_with( $data, '/images/' ) ) {
				return thruclean_asset( ltrim( $data, '/' ) );
			}
			return $data;
		}

		if ( is_array( $data ) ) {
			foreach ( $data as $key => $value ) {
				$data[ $key ] = thruclean_resolve_image_urls( $value );
			}
		}

		return $data;
	}
}

if ( ! function_exists( 'thruclean_get_service_config' ) ) {
	/**
	 * @param string $slug Service page slug.
	 * @return array<string, mixed>|null
	 */
	function thruclean_get_service_config( $slug ) {
		static $cache = array();

		if ( isset( $cache[ $slug ] ) ) {
			return $cache[ $slug ];
		}

		$file = get_template_directory() . '/inc/data/' . sanitize_file_name( $slug ) . '.json';

		if ( ! file_exists( $file ) ) {
			return null;
		}

		$json = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$data = json_decode( $json, true );

		if ( ! is_array( $data ) ) {
			return null;
		}

		$cache[ $slug ] = thruclean_resolve_image_urls( $data );

		return $cache[ $slug ];
	}
}
