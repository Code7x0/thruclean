<?php
$about_page = thruclean_get_site()['about_page'];
$experience = $about_page['experience'];
$images     = $experience['images'];
?>
<section class="bg-white py-11 sm:py-12 md:py-14 lg:py-16">
	<?php thruclean_container_open( 'px-5 sm:px-6 md:px-10 lg:max-w-[1620px] lg:px-[28px]' ); ?>
		<div class="grid items-start gap-10 sm:gap-10 md:gap-12 lg:grid-cols-[minmax(0,0.84fr)_minmax(0,1.32fr)] lg:items-start lg:gap-9 xl:gap-10">
			<div class="flex min-w-0 flex-col lg:max-w-[700px] lg:min-h-[650px] lg:justify-between">
				<?php echo thruclean_section_heading( $experience['heading'], 'left', 'h2', 'max-w-[680px] text-[clamp(2.125rem,4vw,3rem)]' ); ?>

				<div class="font-body mt-4 space-y-4 text-base leading-[1.6] text-black/90 sm:mt-5 sm:text-lg md:mt-6 md:text-xl lg:mt-6 lg:text-2xl xl:text-2xl">
					<?php foreach ( $experience['paragraphs'] as $paragraph ) : ?>
						<p><?php echo wp_kses_post( $paragraph ); ?></p>
					<?php endforeach; ?>
				</div>

				<div class="mt-7 sm:mt-8">
					<?php
					echo thruclean_button(
						$experience['cta_label'],
						thruclean_contact_url(),
						'primary-lg',
						'w-full max-w-[380px]'
					);
					?>
				</div>
			</div>

			<div class="grid min-h-[360px] min-w-0 grid-cols-[minmax(0,0.9fr)_minmax(0,1.35fr)] gap-[2px] sm:min-h-[400px] md:min-h-[520px] lg:min-h-[700px]">
				<div class="grid h-full grid-rows-2 gap-[2px]">
					<div class="motion-image-zoom relative min-h-[170px] overflow-hidden bg-[#d9d9d9] sm:min-h-[190px] md:min-h-[250px] lg:h-full lg:min-h-0">
						<img
							src="<?php echo esc_url( thruclean_asset( $images[0]['src'] ) ); ?>"
							alt="<?php echo esc_attr( $images[0]['alt'] ); ?>"
							class="absolute inset-0 h-full w-full motion-image-target object-cover"
							loading="lazy"
						/>
					</div>
					<div class="motion-image-zoom relative min-h-[170px] overflow-hidden bg-[#d9d9d9] sm:min-h-[190px] md:min-h-[250px] lg:h-full lg:min-h-0">
						<img
							src="<?php echo esc_url( thruclean_asset( $images[1]['src'] ) ); ?>"
							alt="<?php echo esc_attr( $images[1]['alt'] ); ?>"
							class="absolute inset-0 h-full w-full motion-image-target object-cover"
							loading="lazy"
						/>
					</div>
				</div>

				<div class="motion-image-zoom relative min-h-[360px] overflow-hidden bg-[#d9d9d9] sm:min-h-[400px] md:min-h-[520px] lg:h-full lg:min-h-0">
					<img
						src="<?php echo esc_url( thruclean_asset( $images[2]['src'] ) ); ?>"
						alt="<?php echo esc_attr( $images[2]['alt'] ); ?>"
						class="absolute inset-0 h-full w-full motion-image-target object-cover"
						loading="lazy"
					/>
				</div>
			</div>
		</div>
	<?php thruclean_container_close(); ?>
</section>
