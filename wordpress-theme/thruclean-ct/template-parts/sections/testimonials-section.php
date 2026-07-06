<?php
$testimonials = array(
	array(
		'quote'  => 'The transformation was remarkable. Our house looked completely refreshed — like it had been painted, but it was just a thorough, professional clean. Highly recommend Thru Clean CT to anyone who wants real results.',
		'author' => 'Homeowner, Glastonbury, CT',
	),
	array(
		'quote'  => 'They cleaned our solar panels and we noticed an immediate bump in our app\'s production numbers. Very professional, efficient, and great value. We\'ve already scheduled them for next year.',
		'author' => 'Homeowner, Avon, CT',
	),
	array(
		'quote'  => 'The light in our living room is genuinely better — brighter and warmer. Every screen, every sill, every pane was done to perfection. Easy to book and they arrived exactly when they said they would.',
		'author' => 'Homeowner, Simsbury, CT',
	),
);
?>
<section class="bg-white py-12 md:py-16 lg:py-20">
	<?php thruclean_container_open(); ?>
		<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)] text-center mx-auto max-w-4xl">
			What Our Customers Say
		</h2>

		<div class="relative mt-10 min-w-0 overflow-hidden lg:mt-14" data-carousel="testimonials">
			<ul
				data-carousel-track
				class="flex w-full max-w-full snap-x snap-mandatory items-stretch gap-x-6 overflow-x-auto scroll-smooth pb-2 [-ms-overflow-style:none] [scrollbar-width:none] md:gap-x-8 xl:grid xl:grid-cols-3 xl:gap-x-10 xl:overflow-visible [&::-webkit-scrollbar]:hidden"
			>
				<?php foreach ( $testimonials as $item ) : ?>
					<li data-reveal-child class="w-[88%] shrink-0 snap-start sm:w-[70%] md:w-[calc((100%-2rem)/2)] xl:w-auto">
						<article class="flex h-full flex-col">
							<div class="relative flex min-h-[240px] flex-1 flex-col px-8 pb-16 pt-9 md:px-10 md:pt-10 lg:px-12 lg:pb-[72px]">
								<svg aria-hidden="true" viewBox="0 0 782 354.613" preserveAspectRatio="none" class="absolute inset-0 h-full w-full [filter:drop-shadow(0_3px_8px_rgba(12,45,106,0.10))]">
									<path d="M781.5 0.5H0.5V305.5H319L390 354L456 305.5H781.5V0.5Z" fill="white" stroke="#111111" stroke-width="1" vector-effect="non-scaling-stroke" />
								</svg>
								<span aria-hidden="true" class="absolute inset-x-0 top-0 h-[3px] bg-[#111111]"></span>
								<blockquote class="font-body relative text-base leading-[1.6] text-black/90 md:text-lg lg:text-xl lg:leading-[1.6]">
									<?php echo esc_html( $item['quote'] ); ?>
								</blockquote>
							</div>
							<cite class="font-body mt-6 block min-h-[3rem] pl-2 text-lg font-bold not-italic leading-[1.2] text-navy md:min-h-[3.5rem] md:text-xl lg:text-[22px]">
								<?php echo esc_html( $item['author'] ); ?>
							</cite>
						</article>
					</li>
				<?php endforeach; ?>
			</ul>

			<div class="mt-8 flex items-center justify-center gap-2.5 xl:hidden" data-carousel-dots>
				<button type="button" aria-label="Go to testimonial 1" aria-current="true" data-carousel-dot="0" class="h-2.5 min-h-[10px] min-w-[10px] rounded-full transition-all w-7 bg-navy"></button>
				<button type="button" aria-label="Go to testimonial 2" data-carousel-dot="1" class="h-2.5 min-h-[10px] min-w-[10px] rounded-full transition-all w-2.5 bg-navy/25 hover:bg-navy/40"></button>
				<button type="button" aria-label="Go to testimonial 3" data-carousel-dot="2" class="h-2.5 min-h-[10px] min-w-[10px] rounded-full transition-all w-2.5 bg-navy/25 hover:bg-navy/40"></button>
			</div>
		</div>
	<?php thruclean_container_close(); ?>
</section>
