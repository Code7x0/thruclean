<?php
$services = array(
	array(
		'title'       => 'House Washing',
		'image'       => 'images/house-washing.webp',
		'description' => 'Don\'t let mold, mildew, or Connecticut\'s seasonal grime degrade your home\'s value. Our low-pressure house wash safely removes organic growth from vinyl, brick, and wood surfaces, ensuring a streak-free finish that protects your siding for years to come.',
	),
	array(
		'title'       => 'Window Cleaning',
		'image'       => 'images/window-cleaning.webp',
		'description' => 'We provide more than just glass cleaning. Our multi-step process includes frames, sills, and tracks for both residential and commercial properties. Whether it\'s a storefront in New Haven or a colonial in Hartford, we deliver crystal-clear results.',
	),
	array(
		'title'       => 'Solar Panel Cleaning',
		'image'       => 'images/solar-cleaning.webp',
		'description' => 'Dirty panels are expensive panels. Dust, pollen, and bird droppings create "shading" that slashes your solar efficiency. We use non-abrasive brushes and purified water to ensure your system produces maximum power, especially during peak CT summer months.',
	),
);
?>
<section id="services" class="bg-white py-12 md:py-14 lg:py-12">
	<?php thruclean_container_open( 'lg:px-6 xl:px-6' ); ?>
		<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)] text-center mx-auto max-w-[760px]">
			What We Do
		</h2>

		<div class="mt-8 grid grid-cols-1 gap-8 md:mx-auto md:max-w-[720px] md:grid-cols-2 md:gap-x-8 md:gap-y-10 lg:mt-10 lg:max-w-none lg:grid-cols-3 lg:gap-6 xl:gap-15">
			<?php foreach ( $services as $index => $service ) : ?>
				<article
					data-reveal-child
					class="motion-card flex flex-col overflow-hidden bg-red-tint<?php echo 2 === $index ? ' md:col-span-2 md:mx-auto md:w-[calc(50%-1rem)] lg:col-span-1 lg:w-auto' : ''; ?>"
				>
					<div class="motion-image-zoom relative aspect-[554/382] w-full overflow-hidden bg-[#d9d9d9]">
						<img src="<?php echo esc_url( thruclean_asset( $service['image'] ) ); ?>" alt="<?php echo esc_attr( $service['title'] ); ?>" class="absolute inset-0 h-full w-full motion-image-target object-cover" />
					</div>
					<div class="flex flex-1 flex-col px-5 py-5 sm:px-6 sm:py-6 md:px-6 md:py-6 lg:px-7 lg:py-7">
						<h3 class="font-display text-navy text-[clamp(1.5rem,2.2vw,2rem)] leading-[1.2]">
							<?php echo esc_html( $service['title'] ); ?>
						</h3>
						<p class="font-body mt-3 flex-1 text-base leading-[1.6] text-black/90 md:text-[1.0625rem] md:leading-[1.55] lg:text-xl lg:leading-[1.6]">
							<?php echo esc_html( $service['description'] ); ?>
						</p>
						<?php
						echo thruclean_button(
							'GET A FREE QUOTE',
							thruclean_contact_url(),
							'primary-sm',
							'mt-6 w-full sm:w-auto'
						);
						?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	<?php thruclean_container_close(); ?>
</section>
