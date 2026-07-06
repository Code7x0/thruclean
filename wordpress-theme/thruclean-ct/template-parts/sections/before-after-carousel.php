<?php
$pairs = array(
	array(
		'before'     => 'images/before-house.webp',
		'after'      => 'images/after-house.webp',
		'before_alt' => 'House exterior before professional cleaning',
		'after_alt'  => 'House exterior after professional cleaning',
	),
	array(
		'before'     => 'images/before-solar.webp',
		'after'      => 'images/after-solar.webp',
		'before_alt' => 'Solar panels before professional cleaning',
		'after_alt'  => 'Solar panels after professional cleaning',
	),
	array(
		'before'     => 'images/before-siding.webp',
		'after'      => 'images/after-siding.webp',
		'before_alt' => 'Home siding before professional cleaning',
		'after_alt'  => 'Home siding after professional cleaning',
	),
);
?>
<div class="relative min-w-0" data-carousel="before-after">
	<button
		type="button"
		aria-label="Previous transformation"
		data-carousel-prev
		disabled
		class="motion-btn absolute left-2 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-navy/90 text-white shadow-lg backdrop-blur disabled:cursor-not-allowed disabled:opacity-0 lg:h-11 lg:w-11"
	>
		<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
			<path d="M15 5l-7 7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
		</svg>
	</button>
	<button
		type="button"
		aria-label="Next transformation"
		data-carousel-next
		class="motion-btn absolute right-2 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-navy/90 text-white shadow-lg backdrop-blur disabled:cursor-not-allowed disabled:opacity-0 lg:h-11 lg:w-11"
	>
		<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
			<path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
		</svg>
	</button>

	<div
		data-carousel-track
		class="flex w-full max-w-full snap-x snap-mandatory overflow-x-auto scroll-smooth [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
	>
		<?php foreach ( $pairs as $pair ) : ?>
			<div class="w-full shrink-0 snap-start">
				<div class="grid grid-cols-2 gap-1.5 sm:gap-2">
					<figure class="motion-image-zoom relative aspect-[4/5] overflow-hidden bg-[#d9d9d9] shadow-sm">
						<img src="<?php echo esc_url( thruclean_asset( $pair['before'] ) ); ?>" alt="<?php echo esc_attr( $pair['before_alt'] ); ?>" class="absolute inset-0 h-full w-full motion-image-target object-cover" />
						<figcaption class="font-display absolute left-3 top-3 rounded bg-navy px-3 py-1 text-sm text-white md:text-base">
							Before
						</figcaption>
					</figure>
					<figure class="motion-image-zoom relative aspect-[4/5] overflow-hidden bg-[#d9d9d9] shadow-sm">
						<img src="<?php echo esc_url( thruclean_asset( $pair['after'] ) ); ?>" alt="<?php echo esc_attr( $pair['after_alt'] ); ?>" class="absolute inset-0 h-full w-full motion-image-target object-cover" />
						<figcaption class="font-display absolute left-3 top-3 rounded bg-navy px-3 py-1 text-sm text-white md:text-base">
							After
						</figcaption>
					</figure>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="mt-5 flex items-center justify-center gap-2.5" data-carousel-dots>
		<?php foreach ( $pairs as $page => $pair ) : ?>
			<button
				type="button"
				aria-label="<?php echo esc_attr( 'Go to transformation ' . ( $page + 1 ) ); ?>"
				<?php echo 0 === $page ? 'aria-current="true"' : ''; ?>
				data-carousel-dot="<?php echo esc_attr( (string) $page ); ?>"
				class="h-2.5 rounded-full transition-all<?php echo 0 === $page ? ' w-7 bg-navy' : ' w-2.5 bg-navy/25 hover:bg-navy/40'; ?>"
			></button>
		<?php endforeach; ?>
	</div>
</div>
