<?php
$siding_types = array(
	array( 'title' => 'Vinyl Siding', 'image' => 'images/shared/siding-vinyl.webp', 'description' => 'Vinyl is Connecticut\'s most common siding type, and it responds beautifully to a professional soft wash. Seasonal pollen and organic buildup can dull its surface over time, the right solution and low pressure restore its original colour and brightness.' ),
	array( 'title' => 'Wood Siding and Cedar Shake', 'image' => 'images/shared/siding-wood.webp', 'description' => 'Wood and cedar shake bring warmth and character to a home\'s exterior. Our soft-wash approach cleans thoroughly without stressing the wood fibres or the finish, preserving the integrity and appearance that makes these materials worth having.' ),
	array( 'title' => 'Stucco', 'image' => 'images/shared/siding-stucco.webp', 'description' => 'Stucco\'s textured surface holds its character well, and a professional wash brings out that character fully. We use solutions and pressures calibrated to the porosity of your stucco, ensuring a deep clean that honours the surface.' ),
	array( 'title' => 'Brick', 'image' => 'images/shared/siding-brick.webp', 'description' => 'Brick ages beautifully, and a professional wash shows off that character at its best. We clean brick safely and effectively, lifting surface accumulation while respecting the mortar and the natural variation that gives brick its appeal.' ),
	array( 'title' => 'HardiePlank / Fiber Cement', 'image' => 'images/shared/siding-hardieplank.webp', 'description' => 'HardiePlank and fiber cement siding are durable and designed to last, and professional washing keeps them performing and looking their best. We use chemistry-first, low-pressure methods that complement the material\'s painted finish.' ),
	array( 'title' => 'Painted Wood Exteriors', 'image' => 'images/shared/siding-painted-wood.webp', 'description' => 'Professionally painted exteriors are a significant investment. Our soft-wash process keeps that investment looking its best, cleaning thoroughly while protecting the painted finish you\'ve worked to maintain.' ),
);
?>
<section class="overflow-x-clip bg-white pb-12 md:pb-16 lg:pb-20">
	<?php thruclean_container_open( 'pt-10 md:pt-12 lg:pt-16' ); ?>
		<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)] text-center mx-auto max-w-[760px]">Siding Types We Clean</h2>

		<div class="relative mt-8 min-w-0 overflow-hidden lg:mt-12" data-carousel="siding-types">
			<button type="button" aria-label="Previous siding types" data-carousel-prev disabled class="motion-btn absolute left-2 top-[28%] z-10 flex h-10 w-10 items-center justify-center rounded-full bg-navy/90 text-white shadow-lg disabled:cursor-not-allowed disabled:opacity-30 lg:h-12 lg:w-12 lg:-left-2 lg:-translate-x-1/2 lg:bg-navy xl:-left-4">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 5l-7 7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
			</button>
			<button type="button" aria-label="Next siding types" data-carousel-next class="motion-btn absolute right-2 top-[28%] z-10 flex h-10 w-10 items-center justify-center rounded-full bg-navy/90 text-white shadow-lg disabled:cursor-not-allowed disabled:opacity-30 lg:h-12 lg:w-12 lg:-right-2 lg:translate-x-1/2 lg:bg-navy xl:-right-4">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
			</button>

			<ul data-carousel-track class="flex w-full max-w-full snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth pb-2 [-ms-overflow-style:none] [scrollbar-width:none] lg:gap-8 [&::-webkit-scrollbar]:hidden">
				<?php foreach ( $siding_types as $item ) : ?>
					<li data-reveal-child class="w-[85%] shrink-0 snap-start sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-4rem)/3)]">
						<article class="motion-card flex h-full flex-col overflow-hidden bg-red-tint">
							<div class="motion-image-zoom relative aspect-[554/382] w-full overflow-hidden bg-[#d9d9d9]">
								<img src="<?php echo esc_url( thruclean_asset( $item['image'] ) ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" class="absolute inset-0 h-full w-full motion-image-target object-cover" />
							</div>
							<div class="flex flex-1 flex-col px-5 py-6 md:px-7 md:py-7">
								<h3 class="font-display text-navy text-[clamp(1.5rem,2.2vw,2rem)] leading-[1.2]"><?php echo esc_html( $item['title'] ); ?></h3>
								<p class="font-body mt-3 flex-1 text-base leading-[1.6] text-black/90 md:text-lg lg:text-xl lg:leading-[1.6]"><?php echo esc_html( $item['description'] ); ?></p>
							</div>
						</article>
					</li>
				<?php endforeach; ?>
			</ul>

			<div class="mt-6 flex items-center justify-center gap-2.5" data-carousel-dots>
				<button type="button" aria-label="Go to slide 1" aria-current="true" data-carousel-dot="0" class="h-2.5 rounded-full transition-all w-7 bg-navy"></button>
				<button type="button" aria-label="Go to slide 2" data-carousel-dot="1" class="h-2.5 rounded-full transition-all w-2.5 bg-navy/25 hover:bg-navy/40"></button>
			</div>
		</div>

		<div class="mt-10 flex justify-center lg:mt-12">
			<?php echo thruclean_button( 'GET A FREE QUOTE', thruclean_contact_url(), 'primary-lg', 'w-full max-w-[420px]' ); ?>
		</div>
	<?php thruclean_container_close(); ?>
</section>
