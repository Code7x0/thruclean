<?php
/**
 * Theme template helpers used by template parts.
 */

if ( ! function_exists( 'thruclean_get_site' ) ) {
	/**
	 * @return array<string, mixed>
	 */
	function thruclean_get_site() {
		static $site = null;

		if ( null === $site ) {
			$site = require get_template_directory() . '/inc/data/site.php';
		}

		return $site;
	}
}

if ( ! function_exists( 'thruclean_asset' ) ) {
	function thruclean_asset( $path ) {
		return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
	}
}

if ( ! function_exists( 'thruclean_contact_url' ) ) {
	function thruclean_contact_url() {
		return thruclean_page_url( 'contact' );
	}
}

if ( ! function_exists( 'thruclean_button' ) ) {
	/**
	 * Render a CTA anchor styled as a button.
	 *
	 * @param string $label   Visible button text.
	 * @param string $url     Destination URL (already escaped by caller if dynamic).
	 * @param string $variant One of: primary-sm, primary-md, primary-lg, inverse, light.
	 * @param string $class   Additional Tailwind utility classes.
	 * @param array  $attrs   Optional extra HTML attributes.
	 * @return string
	 */
	function thruclean_button( $label, $url, $variant = 'primary-sm', $class = '', $attrs = array() ) {
		$variants = array(
			'primary-sm' => 'bg-navy text-white text-[0.9375rem] md:text-base lg:text-base px-5 py-3 min-h-[44px] sm:px-6 md:min-h-[48px]',
			'primary-md' => 'bg-navy text-white text-base md:text-lg lg:text-lg px-6 py-3.5 min-h-[48px] sm:px-7 sm:py-4 sm:min-h-[50px] md:min-h-[52px]',
			'primary-lg' => 'bg-navy text-white text-base sm:text-lg md:text-lg lg:text-xl px-7 py-4 min-h-[52px] sm:min-h-[56px] sm:px-8 md:min-h-[60px] lg:min-h-[64px] lg:px-10',
			'inverse'    => 'bg-off-white text-navy text-base md:text-lg lg:text-xl px-6 py-3.5 min-h-[48px] sm:px-7 sm:py-4 sm:min-h-[52px] md:min-h-[56px]',
			'light'      => 'bg-off-white text-navy text-base md:text-lg lg:text-xl px-6 py-3.5 min-h-[48px] sm:min-h-[52px] sm:px-7 sm:py-4 md:min-h-[58px]',
		);

		$base = 'motion-btn font-display inline-flex items-center justify-center rounded-xl text-center leading-[1.4] hover:brightness-110 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy disabled:pointer-events-none disabled:opacity-80';
		$variant_class = isset( $variants[ $variant ] ) ? $variants[ $variant ] : $variants['primary-sm'];
		$classes       = trim( $base . ' ' . $variant_class . ' ' . $class );

		$attr_string = '';
		foreach ( $attrs as $key => $value ) {
			$attr_string .= sprintf( ' %s="%s"', esc_attr( $key ), esc_attr( $value ) );
		}

		return sprintf(
			'<a href="%s" class="%s"%s>%s</a>',
			esc_url( $url ),
			esc_attr( $classes ),
			$attr_string,
			esc_html( $label )
		);
	}
}

if ( ! function_exists( 'thruclean_section_heading' ) ) {
	function thruclean_section_heading( $text, $align = 'left', $tag = 'h2', $class = '' ) {
		$classes = 'font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)]';
		if ( 'center' === $align ) {
			$classes .= ' text-center';
		}
		if ( $class ) {
			$classes .= ' ' . $class;
		}

		return sprintf(
			'<%1$s class="%2$s">%3$s</%1$s>',
			tag_escape( $tag ),
			esc_attr( $classes ),
			wp_kses_post( $text )
		);
	}
}

if ( ! function_exists( 'thruclean_container_open' ) ) {
	function thruclean_container_open( $class = '', $tag = 'div' ) {
		$classes = 'mx-auto w-full min-w-0 max-w-[1320px] px-5 sm:px-6 md:px-10 lg:px-12';
		if ( $class ) {
			$classes .= ' ' . $class;
		}

		printf( '<%1$s class="%2$s">', tag_escape( $tag ), esc_attr( $classes ) );
	}
}

if ( ! function_exists( 'thruclean_container_close' ) ) {
	function thruclean_container_close( $tag = 'div' ) {
		printf( '</%s>', tag_escape( $tag ) );
	}
}

if ( ! function_exists( 'thruclean_path_from_url' ) ) {
	/**
	 * @param string $url URL.
	 * @return string
	 */
	function thruclean_path_from_url( $url ) {
		$path = wp_parse_url( $url, PHP_URL_PATH );
		if ( ! $path ) {
			return '/';
		}

		$home_path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		if ( $home_path && str_starts_with( $path, $home_path ) ) {
			$path = substr( $path, strlen( untrailingslashit( $home_path ) ) );
		}

		$path = untrailingslashit( $path );
		return '' === $path ? '/' : $path;
	}
}

if ( ! function_exists( 'thruclean_current_path' ) ) {
	function thruclean_current_path() {
		if ( is_front_page() ) {
			return '/';
		}

		if ( is_page() ) {
			$slug = get_post_field( 'post_name', get_queried_object_id() );
			return '/' . $slug;
		}

		$permalink = get_permalink();
		if ( $permalink ) {
			return thruclean_path_from_url( $permalink );
		}

		return '/';
	}
}

if ( ! function_exists( 'thruclean_is_nav_active' ) ) {
	function thruclean_is_nav_active( $href, $pathname = null ) {
		if ( null === $pathname ) {
			$pathname = thruclean_current_path();
		}

		if ( in_array( $href, array( '/', '/home' ), true ) ) {
			return is_front_page();
		}

		if ( str_contains( $href, '#' ) ) {
			return false;
		}

		$href_path = untrailingslashit( $href );

		return $href_path === $pathname || str_starts_with( $pathname, $href_path . '/' );
	}
}

if ( ! function_exists( 'thruclean_home_url_for_path' ) ) {
	function thruclean_home_url_for_path( $path ) {
		if ( str_contains( $path, '#' ) ) {
			$clean = ltrim( $path, '/' );
			$parts = explode( '#', $clean, 2 );
			$base  = $parts[0] ?? '';
			$hash  = $parts[1] ?? '';

			if ( '' === $base ) {
				return thruclean_page_url( 'home', $hash );
			}

			return thruclean_page_url( $base, $hash );
		}

		$slug = trim( $path, '/' );
		if ( '' === $slug ) {
			return thruclean_page_url( 'home' );
		}

		return thruclean_page_url( $slug );
	}
}
