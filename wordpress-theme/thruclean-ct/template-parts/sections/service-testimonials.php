<?php
global $thruclean_service_config;

if ( empty( $thruclean_service_config ) ) {
	return;
}

$config = $thruclean_service_config;
?>
<section class="bg-white py-12 md:py-16 lg:py-20">
	<?php thruclean_container_open(); ?>
		<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)] text-center mx-auto max-w-[820px]">
			<?php echo esc_html( $config['testimonials']['heading'][0] ); ?>
			<span class="block"><?php echo esc_html( $config['testimonials']['heading'][1] ); ?></span>
		</h2>
		<div class="relative mt-10 min-w-0 overflow-hidden lg:mt-14" data-carousel="testimonials">
			<ul data-carousel-track class="flex w-full max-w-full snap-x snap-mandatory items-stretch gap-x-6 overflow-x-auto scroll-smooth pb-2 [-ms-overflow-style:none] [scrollbar-width:none] md:gap-x-8 xl:grid xl:grid-cols-3 xl:gap-x-10 xl:overflow-visible [&::-webkit-scrollbar]:hidden">
				<?php foreach ( $config['testimonials']['items'] as $item ) : ?>
					<li data-reveal-child class="w-[88%] shrink-0 snap-start sm:w-[70%] md:w-[calc((100%-2rem)/2)] xl:w-auto">
						<article class="flex h-full flex-col">
							<div class="relative flex min-h-[240px] flex-1 flex-col px-8 pb-16 pt-9 md:px-10 md:pt-10 lg:px-12 lg:pb-[72px]">
								<svg aria-hidden="true" viewBox="0 0 782 354.613" preserveAspectRatio="none" class="absolute inset-0 h-full w-full [filter:drop-shadow(0_3px_8px_rgba(12,45,106,0.10))]"><path d="M781.5 0.5H0.5V305.5H319L390 354L456 305.5H781.5V0.5Z" fill="white" stroke="#111111" stroke-width="1" vector-effect="non-scaling-stroke" /></svg>
								<span aria-hidden="true" class="absolute inset-x-0 top-0 h-[3px] bg-[#111111]"></span>
								<blockquote class="font-body relative text-base leading-[1.6] text-black/90 md:text-lg lg:text-xl lg:leading-[1.6]"><?php echo esc_html( $item['quote'] ); ?></blockquote>
							</div>
							<cite class="font-body mt-6 block min-h-[3rem] pl-2 text-lg font-bold not-italic leading-[1.2] text-navy md:min-h-[3.5rem] md:text-xl lg:text-[22px]"><?php echo esc_html( $item['author'] ); ?></cite>
						</article>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="mt-8 flex items-center justify-center gap-2.5 xl:hidden" data-carousel-dots>
				<?php foreach ( $config['testimonials']['items'] as $page => $item ) : ?>
					<button type="button" aria-label="<?php echo esc_attr( 'Go to testimonial ' . ( $page + 1 ) ); ?>" <?php echo 0 === $page ? 'aria-current="true"' : ''; ?> data-carousel-dot="<?php echo esc_attr( (string) $page ); ?>" class="h-2.5 min-h-[10px] min-w-[10px] rounded-full transition-all<?php echo 0 === $page ? ' w-7 bg-navy' : ' w-2.5 bg-navy/25 hover:bg-navy/40'; ?>"></button>
				<?php endforeach; ?>
			</div>
		</div>
	<?php thruclean_container_close(); ?>
</section>
