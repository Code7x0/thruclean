<?php
$site     = thruclean_get_site();
$variant  = isset( $args['variant'] ) ? $args['variant'] : 'desktop';
$extra    = isset( $args['class'] ) ? $args['class'] : '';
$pathname = isset( $args['pathname'] ) ? $args['pathname'] : thruclean_current_path();

$service_links = thruclean_get_service_menu_links();
$service_paths = wp_list_pluck( $service_links, 'path' );
$is_active     = in_array( $pathname, $service_paths, true ) || array_filter(
	$service_paths,
	function ( $path ) use ( $pathname ) {
		return str_starts_with( $pathname, $path . '/' );
	}
);

if ( 'mobile' === $variant ) :
	?>
	<div class="flex flex-col gap-1 <?php echo esc_attr( $extra ); ?>" data-services-dropdown="mobile">
		<?php foreach ( $service_links as $link ) : ?>
			<a
				href="<?php echo esc_url( $link['href'] ); ?>"
				class="font-body rounded-lg px-3 py-3 text-lg text-white transition-colors hover:bg-white/10 focus-visible:bg-white/10 focus-visible:outline-none<?php echo $pathname === $link['path'] ? ' font-bold' : ''; ?>"
			>
				<?php echo esc_html( $link['label'] ); ?>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
	return;
endif;
?>
<div class="group relative <?php echo esc_attr( $extra ); ?>" data-services-dropdown="desktop">
	<button
		type="button"
		class="font-body motion-nav-link flex items-center gap-2 whitespace-nowrap text-base hover:text-navy/70 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-navy md:text-xl lg:text-2xl xl:text-[1.625rem]<?php echo $is_active ? ' is-active font-bold text-black' : ' text-black'; ?>"
		aria-haspopup="true"
	>
		Services
		<svg
			width="12"
			height="8"
			viewBox="0 0 12 8"
			fill="none"
			aria-hidden="true"
			class="transition-transform duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:rotate-180 group-focus-within:rotate-180"
		>
			<path
				d="M1 1.5L6 6.5L11 1.5"
				stroke="currentColor"
				stroke-width="1.5"
				stroke-linecap="round"
				stroke-linejoin="round"
			/>
		</svg>
	</button>

	<div
		class="invisible absolute left-0 top-[calc(100%+14px)] z-50 min-w-[300px] bg-navy py-2 opacity-0 shadow-[0_14px_34px_rgba(12,45,106,0.3)] transition-[opacity,visibility] duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100"
		role="menu"
	>
		<?php foreach ( $service_links as $link ) : ?>
			<a
				href="<?php echo esc_url( $link['href'] ); ?>"
				role="menuitem"
				class="font-body block px-6 py-3 text-lg text-white transition-colors hover:bg-white/10 focus-visible:bg-white/10 focus-visible:outline-none<?php echo $pathname === $link['path'] ? ' font-bold' : ''; ?>"
			>
				<?php echo esc_html( $link['label'] ); ?>
			</a>
		<?php endforeach; ?>
	</div>
</div>
