<?php
$site         = thruclean_get_site();
$hero_cta_class = 'motion-btn font-display box-border inline-flex min-h-[48px] shrink-0 items-center justify-center rounded-xl bg-off-white px-4 text-center text-base leading-normal text-navy whitespace-nowrap hover:brightness-110 sm:h-[58px] sm:px-6 sm:text-lg lg:h-[66px] lg:text-xl';
?>
<section data-hero class="relative overflow-hidden">
	<div class="relative h-[500px] sm:h-[560px] md:h-[640px] lg:h-[820px] xl:h-[876px]">
		<div class="absolute inset-0 overflow-hidden">
			<img src="<?php echo esc_url( thruclean_asset( 'images/house-washing/hero.webp' ) ); ?>" alt="Professional soft-wash house cleaning on a Connecticut home" class="absolute inset-0 h-full w-full motion-image-target object-cover object-center" />
		</div>

		<div class="absolute inset-0 bg-gradient-to-l from-[rgba(255,248,248,0)] from-[1.186%] to-[rgba(0,0,0,0.7)] to-[87.019%]" aria-hidden="true"></div>

		<div class="relative flex h-full flex-col justify-end px-5 pb-10 sm:px-6 sm:pb-12 md:hidden">
			<div class="motion-hero">
				<h1 class="font-display max-w-[1001px] text-white text-shadow-hero leading-[1.15] text-[clamp(1.75rem,5vw,3.5rem)]">
					Professional House
					<span class="block">Washing in</span>
					<span class="block">Connecticut</span>
				</h1>
				<p class="font-body mt-5 max-w-[778px] text-[0.9375rem] leading-[1.5] text-white sm:mt-6 sm:text-lg sm:leading-[1.45]">
					Reveal the true beauty of your home&apos;s exterior. Our soft-wash
					house washing service lifts years of natural buildup from any siding
					type, safely, thoroughly, and with lasting results
				</p>
				<div class="mt-8 flex flex-col gap-4">
					<a href="<?php echo esc_url( thruclean_contact_url() ); ?>" class="<?php echo esc_attr( $hero_cta_class ); ?> w-full max-w-[352px] px-4 sm:px-5">GET A FREE QUOTE</a>
					<a href="<?php echo esc_url( $site['phone_href'] ); ?>" class="<?php echo esc_attr( $hero_cta_class ); ?> w-full max-w-[452px] px-4 sm:px-5">Call Now: <?php echo esc_html( $site['phone'] ); ?></a>
				</div>
			</div>
		</div>

		<div class="relative hidden h-full flex-col justify-center px-10 md:flex lg:hidden">
			<div class="motion-hero">
				<h1 class="font-display max-w-[580px] text-[clamp(2rem,4.5vw,2.75rem)] leading-[1.12] tracking-[-0.01em] text-white text-shadow-hero">
					Professional House
					<span class="block">Washing in</span>
					<span class="block">Connecticut</span>
				</h1>
				<p class="font-body mt-5 max-w-[520px] text-lg leading-[1.5] text-white/90">
					Reveal the true beauty of your home&apos;s exterior. Our soft-wash
					house washing service lifts years of natural buildup from any siding
					type, safely, thoroughly, and with lasting results
				</p>
				<div class="mt-8 flex flex-wrap items-center gap-4">
					<a href="<?php echo esc_url( thruclean_contact_url() ); ?>" class="<?php echo esc_attr( $hero_cta_class ); ?> w-[280px]">GET A FREE QUOTE</a>
					<a href="<?php echo esc_url( $site['phone_href'] ); ?>" class="<?php echo esc_attr( $hero_cta_class ); ?> w-[320px]">Call Now: <?php echo esc_html( $site['phone'] ); ?></a>
				</div>
			</div>
		</div>

		<div class="relative hidden h-full lg:block">
			<div class="motion-hero contents">
				<h1 class="font-display absolute left-[87px] top-[104px] w-[1001px] text-[64px] leading-[1.1] tracking-[-0.01em] text-white text-shadow-hero xl:text-[72px]">
					Professional House
					<span class="block">Washing in</span>
					<span class="block">Connecticut</span>
				</h1>
				<p class="font-body absolute left-[87px] top-[420px] w-[778px] text-2xl leading-[1.5] text-white/90 xl:text-[28px]">
					Reveal the true beauty of your home&apos;s exterior. Our soft-wash
					house washing service lifts years of natural buildup from any siding
					type, safely, thoroughly, and with lasting results
				</p>
				<div class="absolute left-[87px] top-[620px] flex items-center gap-6">
					<a href="<?php echo esc_url( thruclean_contact_url() ); ?>" class="<?php echo esc_attr( $hero_cta_class ); ?> w-[352px]">GET A FREE QUOTE</a>
					<a href="<?php echo esc_url( $site['phone_href'] ); ?>" class="<?php echo esc_attr( $hero_cta_class ); ?> w-[452px]">Call Now: <?php echo esc_html( $site['phone'] ); ?></a>
				</div>
			</div>
		</div>
	</div>
</section>
