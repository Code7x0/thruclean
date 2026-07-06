<?php
/**
 * Navigation rendering helpers.
 */

require get_template_directory() . '/inc/class-nav-walker.php';

if ( ! function_exists( 'thruclean_services_nav_is_active' ) ) {
	/**
	 * @param string|null $pathname Current path.
	 * @return bool
	 */
	function thruclean_services_nav_is_active( $pathname = null ) {
		if ( null === $pathname ) {
			$pathname = thruclean_current_path();
		}

		$definitions = thruclean_get_page_definitions();
		foreach ( $definitions as $slug => $definition ) {
			if ( empty( $definition['menu']['primary_services'] ) ) {
				continue;
			}
			$path = '/' . $slug;
			if ( $path === $pathname || str_starts_with( $pathname, $path . '/' ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'thruclean_render_primary_nav' ) ) {
	/**
	 * @param string $variant desktop|mobile.
	 */
	function thruclean_render_primary_nav( $variant = 'desktop' ) {
		$items_wrap = '%3$s';
		$menu_class = '';

		if ( 'mobile' === $variant ) {
			$items_wrap = '<div class="flex flex-col gap-1 px-5 py-5">%3$s</div>';
		}

		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'       => $menu_class,
				'items_wrap'       => $items_wrap,
				'fallback_cb'      => 'thruclean_primary_nav_fallback',
				'depth'            => 2,
				'walker'           => new Thruclean_Primary_Nav_Walker( $variant ),
			)
		);
	}
}

if ( ! function_exists( 'thruclean_primary_nav_fallback' ) ) {
	/**
	 * Fallback navigation before a menu is assigned.
	 *
	 * @param array<string, mixed> $args Menu args.
	 */
	function thruclean_primary_nav_fallback( $args = array() ) {
		$site     = thruclean_get_site();
		$pathname = thruclean_current_path();
		$variant  = isset( $args['walker'] ) && $args['walker'] instanceof Thruclean_Primary_Nav_Walker
			? $args['walker']->variant
			: 'desktop';

		if ( 'mobile' === $variant ) {
			echo '<div class="flex flex-col gap-1 px-5 py-5">';
		}

		foreach ( $site['nav_links'] as $index => $link ) {
			if ( ! empty( $link['has_dropdown'] ) ) {
				if ( 'mobile' === $variant ) {
					echo '<div class="motion-mobile-menu-item px-3 py-2" style="transition-delay: ' . esc_attr( (string) ( 180 ) ) . 'ms">';
					echo '<p class="font-body mb-2 text-sm font-bold uppercase tracking-wide text-white/70">' . esc_html__( 'Services', 'thruclean-ct' ) . '</p>';
				}

				get_template_part(
					'template-parts/header/services-dropdown',
					null,
					array(
						'variant'  => $variant,
						'pathname' => $pathname,
					)
				);

				if ( 'mobile' === $variant ) {
					echo '</div>';
				}
				continue;
			}

			$url = thruclean_home_url_for_path( $link['href'] );

			if ( 'mobile' === $variant ) {
				printf(
					'<a href="%s" class="motion-mobile-menu-item font-body rounded-lg px-3 py-3.5 text-lg text-white transition-colors hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white %s" style="transition-delay: %sms" data-mobile-menu-link>%s</a>',
					esc_url( $url ),
					thruclean_is_nav_active( $link['href'], $pathname ) ? 'font-bold' : '',
					esc_attr( (string) ( 60 + $index * 60 ) ),
					esc_html( $link['label'] )
				);
				continue;
			}

			printf(
				'<a href="%s" class="motion-nav-link font-body whitespace-nowrap text-base md:text-xl lg:text-2xl xl:text-[1.625rem] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-navy %s">%s</a>',
				esc_url( $url ),
				esc_attr( thruclean_is_nav_active( $link['href'], $pathname ) ? 'is-active font-bold text-black' : 'text-black hover:text-navy/70' ),
				esc_html( $link['label'] )
			);
		}

		if ( 'mobile' === $variant ) {
			echo '</div>';
		}
	}
}

if ( ! function_exists( 'thruclean_render_footer_nav' ) ) {
	/**
	 * @param string $variant mobile|tablet|desktop.
	 */
	function thruclean_render_footer_nav( $variant = 'mobile' ) {
		$walker = new Thruclean_Footer_Nav_Walker();
		$class  = 'font-body mt-4 space-y-3 text-[0.9375rem] text-white/75';

		if ( 'tablet' === $variant ) {
			$walker->link_class = 'motion-footer-link inline-flex min-h-[44px] items-center text-white/80 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white';
			$class              = 'font-body mt-5 space-y-3 text-base text-white/80';
		} elseif ( 'desktop' === $variant ) {
			$walker = new Thruclean_Footer_Nav_Walker_Lg();
			$class  = 'font-body mt-6 space-y-3 text-lg text-white/80';
		}

		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => $class,
				'fallback_cb'    => 'thruclean_footer_nav_fallback',
				'walker'         => $walker,
				'depth'          => 1,
				'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
			)
		);
	}
}

if ( ! function_exists( 'thruclean_footer_nav_fallback' ) ) {
	/**
	 * @param array<string, mixed> $args Menu args.
	 */
	function thruclean_footer_nav_fallback( $args = array() ) {
		$site  = thruclean_get_site();
		$class = isset( $args['menu_class'] ) ? $args['menu_class'] : '';

		echo '<ul class="' . esc_attr( $class ) . '">';
		foreach ( $site['footer_links'] as $link ) {
			printf(
				'<li><a href="%s" class="motion-footer-link inline-flex min-h-[44px] items-center text-white/75 hover:text-white">%s</a></li>',
				esc_url( thruclean_home_url_for_path( $link['href'] ) ),
				esc_html( $link['label'] )
			);
		}
		echo '</ul>';
	}
}

if ( ! function_exists( 'thruclean_get_service_menu_links' ) ) {
	/**
	 * Service submenu links resolved from WordPress pages.
	 *
	 * @return array<int, array{label: string, href: string}>
	 */
	function thruclean_get_service_menu_links() {
		$links       = array();
		$definitions = thruclean_get_page_definitions();

		foreach ( $definitions as $slug => $definition ) {
			if ( empty( $definition['menu']['primary_services'] ) ) {
				continue;
			}

			$page = thruclean_get_page_by_slug( $slug );
			$links[] = array(
				'label' => $definition['title'],
				'href'  => $page ? get_permalink( $page ) : thruclean_page_url( $slug ),
				'path'  => '/' . $slug,
				'order' => $definition['menu']['primary_services']['order'],
			);
		}

		usort(
			$links,
			function ( $a, $b ) {
				return $a['order'] <=> $b['order'];
			}
		);

		return $links;
	}
}
