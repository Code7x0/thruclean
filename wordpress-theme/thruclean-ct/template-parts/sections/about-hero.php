<?php
$site       = thruclean_get_site();
$about_page = $site['about_page'];
$hero_cta_class = 'motion-btn font-display box-border inline-flex min-h-[48px] shrink-0 items-center justify-center rounded-xl bg-off-white px-4 text-center text-base leading-normal text-navy whitespace-nowrap hover:brightness-110 sm:h-[58px] sm:px-6 sm:text-lg lg:h-[66px] lg:text-xl';
?>
<section data-hero class="relative overflow-hidden">
	<div class="relative min-h-[460px] sm:min-h-[580px] md:min-h-[680px] lg:min-h-[800px] xl:min-h-[860px]">
		<div class="absolute inset-0 overflow-hidden">
			<img
				src="<?php echo esc_url( thruclean_asset( 'images/about/hero.webp' ) ); ?>"
				alt="Thru Clean CT professional cleaning a Connecticut home exterior"
				class="absolute inset-0 h-full w-full motion-image-target object-cover object-center"
			/>
		</div>

		<div class="absolute inset-0 bg-black/40" aria-hidden="true"></div>

		<div class="relative flex min-h-[460px] flex-col items-center justify-center px-5 py-14 text-center sm:min-h-[580px] sm:px-6 sm:py-16 md:min-h-[680px] md:px-10 lg:min-h-[800px] lg:px-12 lg:py-24 xl:min-h-[860px]">
			<div class="motion-hero flex w-full max-w-[1560px] flex-col items-center">
				<h1 class="font-body max-w-[1200px] text-[clamp(1.875rem,4vw,3.25rem)] leading-[1.35] text-white">
					<?php echo esc_html( $about_page['hero']['title_lead'] ); ?><em class="font-bold italic"><?php echo esc_html( $about_page['hero']['title_em'] ); ?></em>
				</h1>

				<div class="mt-6 flex w-full max-w-[940px] flex-col items-center gap-3.5 sm:mt-8 sm:flex-row sm:justify-center sm:gap-4 lg:mt-10">
					<a href="<?php echo esc_url( thruclean_contact_url() ); ?>" class="<?php echo esc_attr( $hero_cta_class ); ?> w-full max-w-[432px] sm:w-auto sm:min-w-[280px] lg:min-w-[352px]">
						<?php echo esc_html( $about_page['hero']['quote_label'] ); ?>
					</a>
					<a href="<?php echo esc_url( $site['phone_href'] ); ?>" class="<?php echo esc_attr( $hero_cta_class ); ?> w-full max-w-[452px] sm:w-auto sm:min-w-[300px] lg:min-w-[452px]">
						<?php echo esc_html( $about_page['hero']['phone_label'] ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
