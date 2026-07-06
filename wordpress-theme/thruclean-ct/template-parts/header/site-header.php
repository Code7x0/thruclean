<?php
$site     = thruclean_get_site();
$pathname = thruclean_current_path();
?>
<header class="motion-header sticky top-0 z-50 bg-white" data-site-header>
	<div class="mx-auto max-w-[1920px] border-b border-black/5 px-5 sm:px-6 md:px-10 lg:px-[63px]">
		<div class="flex h-[52px] items-center sm:h-[68px]">
			<?php if ( has_custom_logo() ) : ?>
				<div class="custom-logo-wrap relative -ml-2 block h-[64px] w-[150px] shrink-0 sm:h-[112px] sm:w-[210px] lg:-ml-4">
					<?php the_custom_logo(); ?>
				</div>
			<?php else : ?>
				<a href="<?php echo esc_url( thruclean_page_url( 'home' ) ); ?>" class="relative -ml-2 block h-[64px] w-[150px] shrink-0 transition-transform duration-200 ease-out hover:scale-[1.02] sm:h-[112px] sm:w-[210px] lg:-ml-4" rel="home">
					<img src="<?php echo esc_url( thruclean_asset( 'images/logo-color.webp' ) ); ?>" alt="<?php echo esc_attr( $site['name'] ); ?> logo" class="absolute inset-0 h-full w-full object-contain object-left" />
				</a>
			<?php endif; ?>

			<nav aria-label="<?php esc_attr_e( 'Main navigation', 'thruclean-ct' ); ?>" class="hidden items-center gap-7 sm:ml-auto sm:flex md:gap-10 lg:gap-14 xl:gap-[210px] xl:pr-[90px]">
				<?php thruclean_render_primary_nav( 'desktop' ); ?>
			</nav>

			<button
				type="button"
				class="motion-menu-toggle ml-auto inline-flex h-11 w-11 items-center justify-center rounded-lg text-navy outline-none transition-colors hover:bg-navy/5 focus:outline-none active:outline-none sm:hidden"
				aria-expanded="false"
				aria-controls="mobile-menu"
				aria-label="<?php esc_attr_e( 'Open menu', 'thruclean-ct' ); ?>"
				data-mobile-menu-toggle
			>
				<span class="sr-only"><?php esc_html_e( 'Open menu', 'thruclean-ct' ); ?></span>
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" data-menu-icon-open>
					<path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
				</svg>
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" data-menu-icon-close class="hidden">
					<path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
				</svg>
			</button>
		</div>
	</div>

	<div
		id="mobile-menu"
		class="motion-mobile-menu block max-h-[calc(100dvh-7rem)] overflow-y-auto border-0 bg-navy text-white sm:hidden"
		aria-hidden="true"
		data-mobile-menu
	>
		<?php thruclean_render_primary_nav( 'mobile' ); ?>
	</div>
</header>
