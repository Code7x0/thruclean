<?php
global $thruclean_service_config;

if ( empty( $thruclean_service_config ) ) {
	return;
}

$config = $thruclean_service_config;
?>
<section class="bg-white px-5 py-12 sm:px-6 md:px-10 lg:px-12 lg:py-20">
	<div class="mx-auto max-w-[1320px] overflow-hidden rounded-[20px] bg-off-white shadow-[0_4px_24px_rgba(0,0,0,0.08)]">
		<div class="grid items-stretch gap-6 p-6 sm:gap-8 sm:p-8 lg:grid-cols-[minmax(0,1fr)_560px] lg:gap-[56px] lg:pb-16 lg:pl-[56px] lg:pr-[42px] lg:pt-16 xl:pt-20">
			<div class="flex max-w-[640px] flex-col justify-center">
				<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)] max-w-[600px]"><?php echo esc_html( $config['intro']['heading'] ); ?></h2>
				<div class="font-body mt-5 space-y-4 text-[0.9375rem] leading-[1.6] text-black/90 sm:mt-6 sm:space-y-4 sm:text-base sm:leading-[1.6] md:text-lg lg:mt-8 lg:space-y-5 lg:text-xl lg:leading-[1.65]">
					<?php foreach ( $config['intro']['paragraphs'] as $paragraph ) : ?>
						<p><?php echo esc_html( $paragraph ); ?></p>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="relative min-h-[280px] w-full sm:min-h-[360px] lg:h-full lg:min-h-0">
				<img src="<?php echo esc_url( $config['images']['intro'] ); ?>" alt="<?php echo esc_attr( $config['intro']['imageAlt'] ); ?>" class="absolute inset-0 h-full w-full object-cover object-[center_30%]" />
			</div>
		</div>
	</div>
</section>
