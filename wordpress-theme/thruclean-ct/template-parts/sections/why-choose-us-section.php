<?php
$features = array(
	array(
		'title'       => 'The Right Method for Every Surface',
		'description' => 'We use the right pressure and choose the safest, most effective cleaning agents for each specific surface to ensure a deep clean without damage.',
		'icon'        => 'images/icon-house.webp',
		'icon_size'   => 52,
	),
	array(
		'title'       => 'Focused Expertise That Shows',
		'description' => 'We specialize in exterior cleaning, so every job reflects precision, consistency, and attention to detail.',
		'icon'        => 'images/icon-cleaning-alt.webp',
		'icon_size'   => 62,
	),
	array(
		'title'       => 'Results That Go Beyond Looks',
		'description' => 'We remove buildup that affects your home\'s appearance, durability, and even solar efficiency.',
		'icon'        => 'images/icon-house-alt.webp',
		'icon_size'   => 60,
	),
	array(
		'title'       => 'Built for Connecticut Conditions',
		'description' => 'Our approach is tailored to handle local challenges like pollen, moisture, and seasonal buildup.',
		'icon'        => 'images/icon-cleaning.webp',
		'icon_size'   => 56,
	),
	array(
		'title'       => 'Reliable, On-Time Service',
		'description' => 'Clear scheduling, prompt arrival, and no last-minute surprises, we respect your time.',
		'icon'        => 'images/icon-cleaner.webp',
		'icon_size'   => 56,
	),
);
?>
<section class="bg-white py-12 md:py-14 lg:py-20">
	<div class="mx-auto w-full max-w-[1360px] px-5 sm:px-6 md:px-10">
		<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)] text-center mx-auto w-full max-w-[680px] text-[clamp(1.375rem,3vw,2.375rem)] md:max-w-[760px] lg:max-w-[1360px] lg:whitespace-nowrap lg:text-[38px]">
			Why Connecticut Homeowners Choose Thru Clean CT
		</h2>

		<div class="mt-8 grid grid-cols-1 justify-items-stretch gap-5 sm:mt-10 sm:gap-6 md:mx-auto md:max-w-[560px] md:gap-y-7 lg:mt-14 lg:max-w-none lg:grid-cols-2 lg:justify-items-center lg:gap-x-[56px] lg:gap-y-[40px]">
			<?php foreach ( array_slice( $features, 0, 4 ) as $feature ) : ?>
				<div data-reveal-child>
					<article class="motion-card mx-auto flex w-full max-w-[640px] gap-4 overflow-hidden rounded-[12px] bg-white p-5 shadow-card sm:gap-5 sm:p-6 md:max-w-[560px] lg:relative lg:h-[200px] lg:w-[640px] lg:max-w-none lg:p-0">
						<div class="motion-icon flex h-[64px] w-[72px] shrink-0 items-center justify-center rounded-[12px] bg-pink-tint sm:h-[72px] sm:w-[82px] lg:absolute lg:left-[24px] lg:top-1/2 lg:-translate-y-1/2">
							<img src="<?php echo esc_url( thruclean_asset( $feature['icon'] ) ); ?>" alt="" aria-hidden="true" width="<?php echo esc_attr( (string) $feature['icon_size'] ); ?>" height="<?php echo esc_attr( (string) $feature['icon_size'] ); ?>" class="object-contain" />
						</div>
						<div class="min-w-0 flex-1 lg:contents">
							<h3 class="font-display text-[clamp(1.125rem,4.2vw,1.625rem)] leading-[1.2] text-navy lg:absolute lg:left-[120px] lg:top-[32px] lg:max-w-[480px] lg:text-[26px]">
								<?php echo esc_html( $feature['title'] ); ?>
							</h3>
							<p class="font-body mt-2 text-[clamp(0.9375rem,2.8vw,1.125rem)] leading-[1.6] text-black/90 lg:absolute lg:left-[120px] lg:top-[96px] lg:mt-0 lg:max-w-[480px] lg:text-lg lg:leading-[1.6]">
								<?php echo esc_html( $feature['description'] ); ?>
							</p>
						</div>
					</article>
				</div>
			<?php endforeach; ?>

			<div class="lg:col-span-2 lg:flex lg:w-full lg:justify-center" data-reveal-child>
				<?php $feature = $features[4]; ?>
				<article class="motion-card mx-auto flex w-full max-w-[640px] gap-4 overflow-hidden rounded-[12px] bg-white p-5 shadow-card sm:gap-5 sm:p-6 md:max-w-[560px] lg:relative lg:h-[200px] lg:w-[640px] lg:max-w-none lg:p-0">
					<div class="motion-icon flex h-[64px] w-[72px] shrink-0 items-center justify-center rounded-[12px] bg-pink-tint sm:h-[72px] sm:w-[82px] lg:absolute lg:left-[24px] lg:top-1/2 lg:-translate-y-1/2">
						<img src="<?php echo esc_url( thruclean_asset( $feature['icon'] ) ); ?>" alt="" aria-hidden="true" width="<?php echo esc_attr( (string) $feature['icon_size'] ); ?>" height="<?php echo esc_attr( (string) $feature['icon_size'] ); ?>" class="object-contain" />
					</div>
					<div class="min-w-0 flex-1 lg:contents">
						<h3 class="font-display text-[clamp(1.125rem,4.2vw,1.625rem)] leading-[1.2] text-navy lg:absolute lg:left-[120px] lg:top-[32px] lg:max-w-[480px] lg:text-[26px]">
							<?php echo esc_html( $feature['title'] ); ?>
						</h3>
						<p class="font-body mt-2 text-[clamp(0.9375rem,2.8vw,1.125rem)] leading-[1.6] text-black/90 lg:absolute lg:left-[120px] lg:top-[96px] lg:mt-0 lg:max-w-[480px] lg:text-lg lg:leading-[1.6]">
							<?php echo esc_html( $feature['description'] ); ?>
						</p>
					</div>
				</article>
			</div>
		</div>
	</div>
</section>
