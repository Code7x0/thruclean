<?php
$site         = thruclean_get_site();
$contact_page = $site['contact_page'];
?>
<section data-hero class="relative overflow-hidden">
	<div class="relative h-[360px] sm:h-[420px] md:h-[480px] lg:h-[540px] xl:h-[580px]">
		<img src="<?php echo esc_url( thruclean_asset( 'images/contact/hero.webp' ) ); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full motion-image-target object-cover object-center" />

		<div class="relative flex h-full items-end justify-center px-5 pb-14 sm:px-6 sm:pb-16 md:pb-[18%] lg:px-12 lg:pb-[16%] xl:mb-100">
			<div class="motion-hero">
				<h1 class="font-display max-w-[1458px] text-center text-cream text-shadow-hero leading-[1.12] tracking-[-0.01em] text-[clamp(2.25rem,6vw,4rem)] md:text-[clamp(2.5rem,6vw,4rem)] lg:text-[4rem]">
					<?php echo esc_html( $contact_page['hero']['title'] ); ?>
				</h1>
			</div>
		</div>
	</div>
</section>
