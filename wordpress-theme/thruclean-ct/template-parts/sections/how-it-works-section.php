<?php
$steps = array(
	array(
		'number'         => '01',
		'text'           => 'Request a quote!',
		'x'              => 8.9,
		'y'              => 595.9,
		'label_placement' => 'below',
		'label_width'    => 280,
		'label_align'    => 'center',
	),
	array(
		'number'         => '02',
		'text'           => 'We assess your property and recommend the right cleaning method',
		'x'              => 492,
		'y'              => 434,
		'label_placement' => 'above',
		'label_width'    => 400,
		'label_align'    => 'center',
	),
	array(
		'number'         => '03',
		'text'           => 'Scheduled service with clear timelines',
		'x'              => 931,
		'y'              => 390,
		'label_placement' => 'below',
		'label_width'    => 320,
		'label_align'    => 'center',
	),
	array(
		'number'         => '04',
		'text'           => 'Thorough cleaning with safe techniques',
		'x'              => 1240,
		'y'              => 129,
		'label_placement' => 'above',
		'label_width'    => 360,
		'label_align'    => 'center',
	),
	array(
		'number'         => '05',
		'text'           => 'Final walkthrough to ensure everything looks right',
		'x'              => 1733.9,
		'y'              => 5.9,
		'label_placement' => 'below',
		'label_width'    => 320,
		'label_align'    => 'center',
	),
);
$vb_w       = 1742.85;
$vb_h       = 609.799;
$label_gap  = 26;
?>
<section class="bg-[#D9D9D933] py-10 md:py-12 lg:py-12">
	<div class="mx-auto w-full max-w-[1320px] px-5 sm:px-6 md:px-10 lg:px-12">
		<h2 class="font-display text-[clamp(1.875rem,3.6vw,2.75rem)] leading-[1.2] tracking-[-0.005em] text-navy lg:text-[44px]">
			HOW IT WORKS
			<span class="block">(Process = Trust)</span>
		</h2>

		<div class="relative mx-auto mt-4 hidden overflow-visible px-4 pb-8 pt-4 md:mt-6 md:block md:px-6 lg:mt-6 lg:px-8 lg:pb-8 lg:pt-6">
			<div
				class="relative mx-auto w-full max-w-[1200px]"
				style="aspect-ratio: <?php echo esc_attr( $vb_w . ' / ' . $vb_h ); ?>"
			>
				<img src="<?php echo esc_url( thruclean_asset( 'images/process-diagram.svg' ) ); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full pointer-events-none object-fill" />

				<?php foreach ( $steps as $step ) :
					$left = ( $step['x'] / $vb_w ) * 100;
					$top  = ( $step['y'] / $vb_h ) * 100;
					$align_class = 'left-1/2 -translate-x-1/2 text-center';
					?>
					<div
						class="absolute z-10"
						style="left: <?php echo esc_attr( $left ); ?>%; top: <?php echo esc_attr( $top ); ?>%;"
						aria-label="<?php echo esc_attr( 'Step ' . $step['number'] . ': ' . $step['text'] ); ?>"
					>
						<div class="relative -translate-x-1/2 -translate-y-1/2">
							<?php if ( 'above' === $step['label_placement'] ) : ?>
								<p
									class="font-body absolute <?php echo esc_attr( $align_class ); ?> text-base leading-[1.4] text-[#505050] lg:text-xl xl:text-2xl"
									style="bottom: calc(100% + <?php echo esc_attr( (string) $label_gap ); ?>px); width: <?php echo esc_attr( (string) $step['label_width'] ); ?>px; max-width: <?php echo esc_attr( (string) $step['label_width'] ); ?>px;"
								>
									<?php echo esc_html( $step['text'] ); ?>
								</p>
							<?php endif; ?>

							<div class="relative z-20 flex h-14 w-14 items-center justify-center rounded-[16px] bg-red-accent shadow-[0_4px_12px_rgba(196,38,19,0.25)] motion-icon lg:h-[68px] lg:w-[68px]">
								<span class="font-display text-2xl leading-none text-white lg:text-[28px]">
									<?php echo esc_html( $step['number'] ); ?>
								</span>
							</div>

							<?php if ( 'below' === $step['label_placement'] ) : ?>
								<p
									class="font-body absolute <?php echo esc_attr( $align_class ); ?> text-base leading-[1.4] text-[#505050] lg:text-xl xl:text-2xl"
									style="top: calc(100% + <?php echo esc_attr( (string) $label_gap ); ?>px); width: <?php echo esc_attr( (string) $step['label_width'] ); ?>px; max-width: <?php echo esc_attr( (string) $step['label_width'] ); ?>px;"
								>
									<?php echo esc_html( $step['text'] ); ?>
								</p>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>

				<ol class="sr-only">
					<?php foreach ( $steps as $step ) : ?>
						<li><?php echo esc_html( $step['number'] . ': ' . $step['text'] ); ?></li>
					<?php endforeach; ?>
				</ol>
			</div>
		</div>

		<ol class="mt-8 space-y-4 md:hidden">
			<?php foreach ( $steps as $step ) : ?>
				<li data-reveal-child class="motion-card flex gap-4 rounded-[10px] bg-white/90 p-4 shadow-card sm:p-5">
					<div class="relative z-20 flex h-14 w-14 items-center justify-center rounded-[16px] bg-red-accent shadow-[0_4px_12px_rgba(196,38,19,0.25)] motion-icon lg:h-[68px] lg:w-[68px]">
						<span class="font-display text-2xl leading-none text-white lg:text-[28px]">
							<?php echo esc_html( $step['number'] ); ?>
						</span>
					</div>
					<p class="font-body min-w-0 flex-1 self-center text-base leading-[1.5] text-[#505050] sm:text-lg">
						<?php echo esc_html( $step['text'] ); ?>
					</p>
				</li>
			<?php endforeach; ?>
		</ol>

		<div class="mt-8 flex justify-center md:mt-10 lg:mt-12">
			<?php
			echo thruclean_button(
				'GET A FREE QUOTE',
				thruclean_contact_url(),
				'primary-lg',
				'w-full max-w-[420px]'
			);
			?>
		</div>
	</div>
</section>
