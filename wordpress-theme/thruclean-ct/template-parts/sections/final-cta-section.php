<?php
$site = thruclean_get_site();
?>
<section class="relative overflow-hidden">
	<div class="relative min-h-[420px] md:min-h-[520px] lg:min-h-[600px]">
		<img src="<?php echo esc_url( thruclean_asset( 'images/final-cta-bg.webp' ) ); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover" />
		<div class="absolute inset-0 bg-black/70" aria-hidden="true"></div>

		<?php thruclean_container_open( 'relative flex min-h-[420px] flex-col items-center justify-center py-16 text-center md:min-h-[520px] lg:min-h-[600px]' ); ?>
			<h2 class="font-display max-w-[820px] text-cream text-shadow-hero leading-[1.18] tracking-[-0.01em] text-[clamp(1.75rem,3.6vw,2.75rem)]">
				Stop letting buildup damage your home&apos;s exterior.
				<span class="block">
					Get professional cleaning that&apos;s done right.
				</span>
			</h2>

			<p class="font-body mt-6 text-lg leading-snug text-white/95 sm:mt-7 sm:text-xl md:text-2xl lg:text-[32px] lg:leading-normal">
				👉 Call Now:
				<a
					href="<?php echo esc_url( $site['phone_href'] ); ?>"
					class="underline-offset-4 transition-opacity hover:opacity-80 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
				>
					<?php echo esc_html( $site['phone'] ); ?>
				</a>
			</p>

			<?php
			echo thruclean_button(
				'REQUEST YOUR FREE QUOTE',
				thruclean_contact_url(),
				'light',
				'mt-8 w-full max-w-md'
			);
			?>
		<?php thruclean_container_close(); ?>
	</div>
</section>
