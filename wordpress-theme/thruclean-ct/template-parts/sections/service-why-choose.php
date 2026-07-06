<?php
global $thruclean_service_config;

if ( empty( $thruclean_service_config ) ) {
	return;
}

$config = $thruclean_service_config;
?>
<section class="relative overflow-hidden bg-[#D9D9D933] py-12 md:py-16 lg:py-20">
	<div class="mx-auto max-w-[1320px] px-5 sm:px-6 md:px-10 lg:px-12">
		<div class="grid items-stretch gap-10 lg:grid-cols-[minmax(0,761fr)_minmax(0,858fr)] lg:gap-x-[64px]">
			<div class="flex flex-col justify-center">
				<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)]">
					<?php echo esc_html( $config['whyChoose']['heading'][0] ); ?>
					<span class="block"><?php echo esc_html( $config['whyChoose']['heading'][1] ); ?></span>
				</h2>
				<div class="font-body mt-6 max-w-[600px] space-y-5 text-base leading-[1.6] text-black/90 md:text-lg lg:mt-8 lg:space-y-6 lg:text-xl lg:leading-[1.65]">
					<?php foreach ( $config['whyChoose']['paragraphs'] as $paragraph ) : ?>
						<p><?php echo esc_html( $paragraph ); ?></p>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="flex min-h-[280px] flex-col gap-4 self-stretch sm:min-h-[360px] sm:flex-row sm:gap-0 lg:min-h-0">
				<div class="relative aspect-[4/3] w-full sm:aspect-auto sm:min-h-[320px] sm:flex-1 lg:basis-[426px] lg:grow">
					<img src="<?php echo esc_url( $config['images']['why1'] ); ?>" alt="<?php echo esc_attr( $config['whyChoose']['imageAlts'][0] ); ?>" class="absolute inset-0 h-full w-full object-cover object-center" />
				</div>
				<div class="relative aspect-[4/3] w-full sm:aspect-auto sm:min-h-[320px] sm:flex-1 sm:-ml-px lg:basis-[432px] lg:grow">
					<img src="<?php echo esc_url( $config['images']['why2'] ); ?>" alt="<?php echo esc_attr( $config['whyChoose']['imageAlts'][1] ); ?>" class="absolute inset-0 h-full w-full object-cover object-[85%_center]" />
				</div>
			</div>
		</div>
	</div>
</section>
