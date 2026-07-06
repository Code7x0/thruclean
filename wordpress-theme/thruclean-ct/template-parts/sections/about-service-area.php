<?php
$site       = thruclean_get_site();
$about_page = $site['about_page'];
$section    = $about_page['service_area'];
$heading_class = 'max-w-[680px] text-[clamp(2.125rem,4vw,3rem)]';
$body_class    = 'font-body mt-4 space-y-3.5 text-base leading-[1.6] text-black/90 sm:mt-5 sm:space-y-4 sm:text-lg md:text-xl lg:mt-6 lg:text-2xl xl:text-2xl';
$button_md     = 'motion-btn font-display inline-flex min-h-[48px] w-full items-center justify-center rounded-xl bg-navy px-6 py-3.5 text-center text-base leading-[1.4] text-white hover:brightness-110 sm:min-h-[50px] md:min-h-[52px]';
$button_lg     = 'motion-btn font-display inline-flex min-h-[52px] w-full items-center justify-center rounded-xl bg-navy px-7 py-4 text-center text-base leading-[1.4] text-white hover:brightness-110 sm:min-h-[56px] md:min-h-[60px] lg:min-h-[64px] lg:text-xl';
?>
<section class="relative mx-auto w-full max-w-[1920px] overflow-hidden">
	<!-- Mobile -->
	<div class="relative min-h-[560px] sm:min-h-[620px] md:hidden">
		<div class="absolute inset-0 overflow-hidden" aria-hidden="true">
			<img
				src="<?php echo esc_url( thruclean_asset( $section['map_image'] ) ); ?>"
				alt=""
				class="absolute inset-0 h-full w-full object-cover object-[center_46%]"
			/>
		</div>

		<div class="relative z-10 px-5 py-7 sm:px-6 sm:py-8">
			<div class="rounded-[20px] bg-white p-6 sm:rounded-[22px] sm:p-7">
				<?php echo thruclean_section_heading( $section['heading'], 'left', 'h2', $heading_class ); ?>
				<div class="<?php echo esc_attr( $body_class ); ?>">
					<?php foreach ( $section['paragraphs'] as $paragraph ) : ?>
						<p class="<?php echo ! empty( $paragraph['bold'] ) ? 'font-semibold text-black' : ''; ?>">
							<?php if ( ! empty( $paragraph['lead'] ) ) : ?>
								<strong><?php echo esc_html( $paragraph['lead'] ); ?></strong>
							<?php endif; ?>
							<?php echo esc_html( $paragraph['body'] ?? '' ); ?>
						</p>
					<?php endforeach; ?>
				</div>
				<div class="mt-6 flex w-full max-w-[400px] flex-col gap-3 sm:mt-7">
					<a href="<?php echo esc_url( $site['phone_href'] ); ?>" class="<?php echo esc_attr( $button_md ); ?>">
						<?php echo esc_html( $section['phone_prefix'] . ' ' . $site['phone'] ); ?>
					</a>
					<?php
					echo thruclean_button(
						$section['quote_label'],
						thruclean_contact_url(),
						'primary-md',
						'w-full'
					);
					?>
				</div>
			</div>
		</div>
	</div>

	<!-- Tablet -->
	<div class="relative hidden min-h-[680px] md:block lg:hidden">
		<div class="absolute inset-0 overflow-hidden" aria-hidden="true">
			<img
				src="<?php echo esc_url( thruclean_asset( $section['map_image'] ) ); ?>"
				alt=""
				class="absolute inset-0 h-full w-full object-cover object-[center_46%]"
			/>
		</div>

		<div class="relative z-10 flex h-full min-h-[680px] items-end px-8 pb-10">
			<div class="w-full max-w-[520px] rounded-[24px] bg-white p-8 shadow-[0_8px_32px_rgba(0,0,0,0.08)]">
				<?php echo thruclean_section_heading( $section['heading'], 'left', 'h2', $heading_class ); ?>
				<div class="<?php echo esc_attr( $body_class ); ?>">
					<?php foreach ( $section['paragraphs'] as $paragraph ) : ?>
						<p class="<?php echo ! empty( $paragraph['bold'] ) ? 'font-semibold text-black' : ''; ?>">
							<?php if ( ! empty( $paragraph['lead'] ) ) : ?>
								<strong><?php echo esc_html( $paragraph['lead'] ); ?></strong>
							<?php endif; ?>
							<?php echo esc_html( $paragraph['body'] ?? '' ); ?>
						</p>
					<?php endforeach; ?>
				</div>
				<div class="mt-6 flex w-full max-w-[400px] flex-col gap-3 sm:mt-7">
					<a href="<?php echo esc_url( $site['phone_href'] ); ?>" class="<?php echo esc_attr( $button_md ); ?>">
						<?php echo esc_html( $section['phone_prefix'] . ' ' . $site['phone'] ); ?>
					</a>
					<?php
					echo thruclean_button(
						$section['quote_label'],
						thruclean_contact_url(),
						'primary-md',
						'w-full'
					);
					?>
				</div>
			</div>
		</div>
	</div>

	<!-- Desktop -->
	<div class="relative hidden min-h-[680px] lg:block">
		<div class="absolute inset-0 overflow-hidden" aria-hidden="true">
			<img
				src="<?php echo esc_url( thruclean_asset( $section['map_image'] ) ); ?>"
				alt=""
				class="absolute inset-0 h-full w-full max-w-none object-cover object-[center_46%] lg:!left-[0%] lg:!top-[-3%] lg:!h-[105%] lg:!w-[130%] xl:!left-[-1%] xl:!top-[-2%] xl:!h-[104%] xl:!w-[132%]"
			/>
		</div>

		<div class="relative z-10 flex h-full min-h-[680px] items-start px-[68px] py-12">
			<div class="w-full max-w-[770px] rounded-[24px] bg-white p-9">
				<?php echo thruclean_section_heading( $section['heading'], 'left', 'h2', $heading_class ); ?>
				<div class="<?php echo esc_attr( $body_class ); ?>">
					<?php foreach ( $section['paragraphs'] as $paragraph ) : ?>
						<p class="<?php echo ! empty( $paragraph['bold'] ) ? 'font-semibold text-black' : ''; ?>">
							<?php if ( ! empty( $paragraph['lead'] ) ) : ?>
								<strong><?php echo esc_html( $paragraph['lead'] ); ?></strong>
							<?php endif; ?>
							<?php echo esc_html( $paragraph['body'] ?? '' ); ?>
						</p>
					<?php endforeach; ?>
				</div>
				<div class="mt-6 flex w-full max-w-[480px] flex-col gap-3.5 sm:mt-7 sm:flex-row sm:flex-wrap sm:items-stretch lg:mt-8">
					<a
						href="<?php echo esc_url( $site['phone_href'] ); ?>"
						class="<?php echo esc_attr( $button_lg ); ?> sm:flex-1 lg:min-w-[340px] lg:flex-none"
					>
						<?php echo esc_html( $section['phone_prefix'] . ' ' . $site['phone'] ); ?>
					</a>
					<?php
					echo thruclean_button(
						$section['quote_label'],
						thruclean_contact_url(),
						'primary-lg',
						'w-full sm:flex-1 lg:min-w-[340px] lg:flex-none'
					);
					?>
				</div>
			</div>
		</div>
	</div>
</section>
