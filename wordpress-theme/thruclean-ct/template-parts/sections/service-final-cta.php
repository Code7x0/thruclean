<?php
global $thruclean_service_config;

if ( empty( $thruclean_service_config ) ) {
	return;
}

$config = $thruclean_service_config;
$site   = thruclean_get_site();
?>
<section class="relative overflow-hidden bg-black">
	<div class="relative min-h-[420px] md:min-h-[520px] lg:min-h-[600px]">
		<img src="<?php echo esc_url( $config['images']['finalCtaBg'] ); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover object-[center_20%] opacity-20" />
		<?php thruclean_container_open( 'relative flex min-h-[420px] flex-col items-center justify-center py-16 text-center md:min-h-[520px] lg:min-h-[600px]' ); ?>
			<h2 class="font-display max-w-[820px] text-white text-shadow-hero leading-[1.18] tracking-[-0.01em] text-[clamp(1.875rem,3.6vw,2.75rem)]"><?php echo esc_html( $config['finalCta']['heading'] ); ?></h2>
			<p class="font-body mx-auto mt-6 max-w-[760px] text-base leading-[1.6] text-white/90 md:text-lg lg:mt-7 lg:text-xl lg:leading-[1.65]">
				<?php if ( ! empty( $config['finalCta']['bodyEmphasis'] ) ) : ?>
					<?php echo esc_html( $config['finalCta']['body'] ); ?>
					<strong class="font-semibold text-white"><?php echo esc_html( $config['finalCta']['bodyEmphasis'] ); ?></strong>
				<?php else : ?>
					<?php echo esc_html( $config['finalCta']['body'] ); ?>
				<?php endif; ?>
			</p>
			<p class="font-body mt-6 text-lg leading-snug text-white/95 sm:mt-7 sm:text-xl md:text-2xl lg:text-[32px] lg:leading-normal">
				👉 Call Now:
				<a href="<?php echo esc_url( $site['phone_href'] ); ?>" class="underline-offset-4 transition-opacity hover:opacity-80 hover:underline"><?php echo esc_html( $site['phone'] ); ?></a>
			</p>
			<?php echo thruclean_button( 'REQUEST YOUR FREE QUOTE', thruclean_contact_url(), 'light', 'mt-8 w-full max-w-md' ); ?>
		<?php thruclean_container_close(); ?>
	</div>
</section>
