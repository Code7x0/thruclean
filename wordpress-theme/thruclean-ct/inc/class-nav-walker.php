<?php
/**
 * Custom navigation walkers preserving theme markup.
 */

if ( ! class_exists( 'Thruclean_Primary_Nav_Walker' ) ) {
	class Thruclean_Primary_Nav_Walker extends Walker_Nav_Menu {
		/** @var string */
		public $variant = 'desktop';

		/** @var int */
		protected $services_parent_id = 0;

		/** @var bool */
		protected $services_dropdown_open = false;

		/**
		 * @param string $variant desktop|mobile.
		 */
		public function __construct( $variant = 'desktop' ) {
			$this->variant = $variant;
		}

		public function start_lvl( &$output, $depth = 0, $args = null ) {
			if ( 0 === $depth && $this->services_dropdown_open && 'desktop' === $this->variant ) {
				$output .= '<div class="invisible absolute left-0 top-[calc(100%+14px)] z-50 min-w-[300px] bg-navy py-2 opacity-0 shadow-[0_14px_34px_rgba(12,45,106,0.3)] transition-[opacity,visibility] duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100" role="menu">';
			}
		}

		public function end_lvl( &$output, $depth = 0, $args = null ) {
			if ( 0 === $depth && $this->services_dropdown_open && 'desktop' === $this->variant ) {
				$output .= '</div></div>';
				$this->services_dropdown_open = false;
			}
		}

		public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
			$item = $data_object;
			$classes = (array) $item->classes;
			$is_services = in_array( 'menu-item-has-children', $classes, true ) && 'Services' === $item->title;
			$pathname    = thruclean_current_path();
			$item_path   = thruclean_path_from_url( $item->url );
			$is_active   = thruclean_is_nav_active( $item_path, $pathname );

			if ( 'Home' === $item->title && is_front_page() ) {
				$is_active = true;
			}

			if ( 0 === $depth && $is_services ) {
				$this->services_parent_id     = (int) $item->ID;
				$this->services_dropdown_open = true;

				if ( 'mobile' === $this->variant ) {
					$output .= '<div class="motion-mobile-menu-item px-3 py-2" style="transition-delay: 180ms">';
					$output .= '<p class="font-body mb-2 text-sm font-bold uppercase tracking-wide text-white/70">' . esc_html__( 'Services', 'thruclean-ct' ) . '</p>';
					$output .= '<div class="flex flex-col gap-1" data-services-dropdown="mobile">';
					return;
				}

				$service_active = thruclean_services_nav_is_active( $pathname );
				$output        .= '<div class="group relative" data-services-dropdown="desktop">';
				$output        .= '<button type="button" class="font-body motion-nav-link flex items-center gap-2 whitespace-nowrap text-base hover:text-navy/70 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-navy md:text-xl lg:text-2xl xl:text-[1.625rem]' . ( $service_active ? ' is-active font-bold text-black' : ' text-black' ) . '" aria-haspopup="true">';
				$output        .= esc_html( $item->title );
				$output        .= '<svg width="12" height="8" viewBox="0 0 12 8" fill="none" aria-hidden="true" class="transition-transform duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:rotate-180 group-focus-within:rotate-180"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>';
				$output        .= '</button>';
				return;
			}

			if ( 1 === $depth && (int) $item->menu_item_parent === $this->services_parent_id ) {
				$child_active = $item_path === $pathname;
				if ( 'mobile' === $this->variant ) {
					$output .= '<a href="' . esc_url( $item->url ) . '" class="font-body rounded-lg px-3 py-3 text-lg text-white transition-colors hover:bg-white/10 focus-visible:bg-white/10 focus-visible:outline-none' . ( $child_active ? ' font-bold' : '' ) . '">' . esc_html( $item->title ) . '</a>';
					return;
				}

				$output .= '<a href="' . esc_url( $item->url ) . '" role="menuitem" class="font-body block px-6 py-3 text-lg text-white transition-colors hover:bg-white/10 focus-visible:bg-white/10 focus-visible:outline-none' . ( $child_active ? ' font-bold' : '' ) . '">' . esc_html( $item->title ) . '</a>';
				return;
			}

			if ( 0 !== $depth ) {
				return;
			}

			$link_class = 'motion-nav-link font-body whitespace-nowrap text-base md:text-xl lg:text-2xl xl:text-[1.625rem] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-navy';
			if ( 'mobile' === $this->variant ) {
				$delay    = $this->mobile_delay_for_item( $item->title );
				$output  .= '<a href="' . esc_url( $item->url ) . '" class="motion-mobile-menu-item font-body rounded-lg px-3 py-3.5 text-lg text-white transition-colors hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white' . ( $is_active ? ' font-bold' : '' ) . '" style="transition-delay: ' . esc_attr( (string) $delay ) . 'ms" data-mobile-menu-link>' . esc_html( $item->title ) . '</a>';
				return;
			}

			$output .= '<a href="' . esc_url( $item->url ) . '" class="' . esc_attr( $link_class . ( $is_active ? ' is-active font-bold text-black' : ' text-black hover:text-navy/70' ) ) . '">' . esc_html( $item->title ) . '</a>';
		}

		public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
			$item = $data_object;
			$classes = (array) $item->classes;

			if ( 0 === $depth && in_array( 'menu-item-has-children', $classes, true ) && 'Services' === $item->title && 'mobile' === $this->variant ) {
				$output .= '</div></div>';
			}
		}

		/**
		 * @param string $title Menu item title.
		 * @return int
		 */
		protected function mobile_delay_for_item( $title ) {
			$map = array(
				'Home'        => 60,
				'About'       => 120,
				'Contact us'  => 240,
				'Contact'     => 240,
			);

			return $map[ $title ] ?? 180;
		}
	}
}

if ( ! class_exists( 'Thruclean_Footer_Nav_Walker' ) ) {
	class Thruclean_Footer_Nav_Walker extends Walker_Nav_Menu {
		/** @var string */
		public $link_class = 'motion-footer-link inline-flex min-h-[44px] items-center text-white/75 hover:text-white';

		public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
			$item = $data_object;
			$output .= '<li><a href="' . esc_url( $item->url ) . '" class="' . esc_attr( $this->link_class ) . '">' . esc_html( $item->title ) . '</a></li>';
		}
	}
}

if ( ! class_exists( 'Thruclean_Footer_Nav_Walker_Lg' ) ) {
	class Thruclean_Footer_Nav_Walker_Lg extends Thruclean_Footer_Nav_Walker {
		/** @var string */
		public $link_class = 'motion-footer-link inline-block text-white/80 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white';
	}
}
