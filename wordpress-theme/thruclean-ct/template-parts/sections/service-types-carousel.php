<?php
global $thruclean_service_config;

if ( empty( $thruclean_service_config ) ) {
	return;
}

$config = $thruclean_service_config;
?>
<section class="overflow-x-clip bg-white pb-12 md:pb-16 lg:pb-20">
	<?php thruclean_container_open( 'pt-10 md:pt-12 lg:pt-16' ); ?>
		<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)] text-center mx-auto max-w-[760px]"><?php echo esc_html( $config['typesSection']['heading'] ); ?></h2>

		<div class="relative mt-8 min-w-0 overflow-hidden lg:mt-12" data-carousel="service-types">
			<button type="button" aria-label="Previous service types" data-carousel-prev disabled class="motion-btn absolute left-2 top-[28%] z-10 flex h-10 w-10 items-center justify-center rounded-full bg-navy/90 text-white shadow-lg disabled:cursor-not-allowed disabled:opacity-30 lg:h-12 lg:w-12 lg:-left-2 lg:-translate-x-1/2 lg:bg-navy xl:-left-4">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 5l-7 7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
			</button>
			<button type="button" aria-label="Next service types" data-carousel-next class="motion-btn absolute right-2 top-[28%] z-10 flex h-10 w-10 items-center justify-center rounded-full bg-navy/90 text-white shadow-lg disabled:cursor-not-allowed disabled:opacity-30 lg:h-12 lg:w-12 lg:-right-2 lg:translate-x-1/2 lg:bg-navy xl:-right-4">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
			</button>

			<ul data-carousel-track class="flex w-full max-w-full snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth pb-2 [-ms-overflow-style:none] [scrollbar-width:none] lg:gap-8 [&::-webkit-scrollbar]:hidden">
				<?php foreach ( $config['typesSection']['items'] as $item ) : ?>
					<li data-reveal-child class="w-[85%] shrink-0 snap-start sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-4rem)/3)]">
						<article class="motion-card flex h-full flex-col overflow-hidden bg-red-tint">
							<div class="motion-image-zoom relative aspect-[554/382] w-full overflow-hidden bg-[#d9d9d9]">
								<img src="<?php echo esc_url( $config['images']['typeCards'][ $item['imageKey'] ] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" class="absolute inset-0 h-full w-full motion-image-target object-cover" />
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
