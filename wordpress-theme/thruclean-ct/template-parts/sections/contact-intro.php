<?php
$site         = thruclean_get_site();
$contact_page = $site['contact_page'];
$paragraphs   = $contact_page['intro']['paragraphs'];
?>
<section class="bg-white py-10 sm:py-12 md:py-14 lg:py-16">
	<?php thruclean_container_open( 'lg:max-w-[1500px]' ); ?>
		<div class="lg:pl-5">
			<img src="<?php echo esc_url( thruclean_asset( 'images/contact/intro-chevron.webp' ) ); ?>" alt="" aria-hidden="true" width="30" height="18" class="mb-5 h-3.5 w-auto sm:mb-6 sm:h-4" />

			<div class="w-full font-body leading-[1.6] text-black/90">
				<?php foreach ( $paragraphs as $index => $paragraph ) : ?>
					<p class="<?php echo $index === count( $paragraphs ) - 1 ? 'mt-5 mb-6 font-semibold text-black text-sm leading-[1.5] sm:mt-6 sm:mb-7 sm:text-base md:text-lg lg:mt-8 lg:mb-8 lg:text-xl lg:leading-[1.45] 2xl:mt-10 2xl:mb-10 2xl:text-[1.75rem]' : 'text-base leading-[1.65] sm:text-lg md:text-xl lg:text-2xl 2xl:text-[1.75rem] 2xl:leading-[1.4]'; ?>">
						<?php echo esc_html( $paragraph ); ?>
					</p>
				<?php endforeach; ?>
			</div>
		</div>
	<?php thruclean_container_close(); ?>
</section>
