<?php
$steps = array(
	array( 'number' => '01', 'title' => 'Property Assessment', 'description' => 'Every house wash begins with a walkthrough. We assess your siding type, surface conditions, surrounding landscaping, and any areas to ensure the right solutions and pressures are selected for your specific home.' ),
	array( 'number' => '02', 'title' => 'Plant and Surface Preparation', 'description' => 'We pre-saturate your surrounding plants, garden beds, and lawn with fresh water before beginning. This protective step ensures your landscaping stays lush and healthy throughout the process.' ),
	array( 'number' => '03', 'title' => 'Soft-Wash Application', 'description' => 'We apply biodegradable cleaning solutions at low pressure to break down mold, algae, and buildup at the source for a deeper, longer-lasting clean.' ),
	array( 'number' => '04', 'title' => 'Rinse and Final Review', 'description' => 'After the solution has done its work, we rinse the exterior with controlled low pressure and complete a final walkthrough to ensure every detail meets our quality standards.' ),
	array( 'number' => '05', 'title' => 'Post-Rinse Plant Care', 'description' => 'We give your surrounding greenery a final fresh-water rinse. Your gardens and lawn leave the appointment just as they started it.' ),
);
$process_images = array(
	'images/house-washing/process-01.webp',
	'images/house-washing/process-02.webp',
	'images/house-washing/process-03.webp',
	'images/house-washing/process-04.webp',
	'images/house-washing/process-05.webp',
);
$grid_placement = array(
	'md:col-span-1 lg:col-span-2 lg:col-start-1',
	'md:col-span-1 lg:col-span-2 lg:col-start-3',
	'md:col-span-1 lg:col-span-2 lg:col-start-5',
	'md:col-span-1 lg:col-span-2 lg:col-start-2',
	'md:col-span-2 md:mx-auto md:max-w-[480px] lg:col-span-2 lg:col-start-4 lg:mx-0 lg:max-w-none',
);
?>
<section class="bg-white pt-8 pb-12 md:pt-10 md:pb-14 lg:pt-10 lg:pb-16">
	<?php thruclean_container_open(); ?>
		<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)] text-center mx-auto mb-10 max-w-[760px] md:mb-12 lg:mb-14">
			How We Wash Your Home:
			<span class="block">The Soft-Wash Difference</span>
		</h2>
	<?php thruclean_container_close(); ?>

	<div class="mx-auto grid w-full max-w-[720px] grid-cols-1 gap-y-6 px-5 sm:gap-y-8 sm:px-6 md:grid-cols-2 md:gap-x-8 md:gap-y-8 md:px-10 lg:max-w-[1550px] lg:grid-cols-6 lg:gap-x-[40px] lg:gap-y-[clamp(24px,2.6vw,46px)] lg:px-12">
		<?php foreach ( $steps as $index => $step ) : ?>
			<div class="<?php echo esc_attr( $grid_placement[ $index ] ); ?>" data-reveal-child>
				<article class="motion-card relative flex h-full w-full flex-col overflow-hidden shadow-[0_8px_18px_rgba(0,0,0,0.22)] md:min-h-[400px] lg:min-h-[440px]">
					<img src="<?php echo esc_url( thruclean_asset( $process_images[ $index ] ) ); ?>" alt="" class="absolute inset-0 h-full w-full motion-image-target object-cover" />
					<div class="absolute inset-0 bg-black/45" aria-hidden="true"></div>
					<div class="relative flex h-full flex-col p-6 sm:p-7 md:p-8">
						<div class="flex h-[66px] w-[70px] shrink-0 items-center justify-center bg-red-accent sm:h-[72px] sm:w-[78px] md:h-[80px] md:w-[86px]">
							<span class="font-display text-[clamp(1.75rem,6vw,2.125rem)] leading-none text-white md:text-[34px]"><?php echo esc_html( $step['number'] ); ?></span>
						</div>
						<h3 class="font-display mt-5 text-[clamp(1.375rem,4.5vw,1.625rem)] leading-[1.18] text-white sm:text-2xl md:mt-6 md:text-[clamp(1.375rem,2vw,1.75rem)] lg:text-[28px]"><?php echo esc_html( $step['title'] ); ?></h3>
						<p class="font-body mt-3 text-[0.9375rem] leading-[1.55] text-white/90 sm:text-base md:mt-4 lg:text-lg lg:leading-[1.55]"><?php echo esc_html( $step['description'] ); ?></p>
					</div>
				</article>
			</div>
		<?php endforeach; ?>
	</div>

	<?php thruclean_container_open(); ?>
		<div class="mt-10 flex justify-center lg:mt-12">
			<?php echo thruclean_button( 'GET A FREE QUOTE', thruclean_contact_url(), 'primary-lg', 'w-full max-w-[420px]' ); ?>
		</div>
	<?php thruclean_container_close(); ?>
</section>
