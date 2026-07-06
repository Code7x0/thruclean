<?php
$site           = thruclean_get_site();
$contact_page   = $site['contact_page'];
$form_shortcode = get_theme_mod( 'thruclean_contact_form_shortcode', '' );
?>
<section id="quote-form" class="bg-white pb-12 sm:pb-14 md:pb-16 lg:pb-20">
	<?php thruclean_container_open( 'lg:max-w-[1500px]' ); ?>
		<div class="relative mx-auto w-full overflow-hidden rounded-[24px] sm:rounded-[28px] lg:rounded-[32px] 2xl:rounded-[60px]">
			<img src="<?php echo esc_url( thruclean_asset( 'images/contact/form-card-bg.svg' ) ); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-fill" />

			<div class="relative px-5 py-10 sm:px-7 sm:py-11 md:px-8 md:py-12 lg:px-10 lg:py-14 xl:px-12 2xl:px-14 2xl:py-16">
				<h2 class="font-display mx-auto max-w-full text-center text-[clamp(1.25rem,2.2vw,1.75rem)] leading-[1.35] text-black sm:text-[1.375rem] lg:text-[1.625rem] xl:text-[1.75rem] 2xl:text-[2rem] 2xl:leading-[1.3]">
					<?php echo esc_html( $contact_page['form']['heading'] ); ?>
				</h2>

				<div class="mt-7 sm:mt-8 lg:mt-10 2xl:mt-12 thruclean-contact-form">
					<?php if ( $form_shortcode ) : ?>
						<?php echo do_shortcode( $form_shortcode ); ?>
					<?php else : ?>
						<p class="font-body rounded-[11px] bg-white px-4 py-4 text-base leading-relaxed text-navy sm:px-5 sm:text-lg">
							Contact form shortcode not configured. Add one in the Customizer under Contact Form, or call us at
							<a href="<?php echo esc_url( $site['phone_href'] ); ?>" class="font-semibold text-navy underline-offset-4 hover:underline"><?php echo esc_html( $site['phone'] ); ?></a>.
						</p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php thruclean_container_close(); ?>
</section>
