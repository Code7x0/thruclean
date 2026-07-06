<?php
$about_page = thruclean_get_site()['about_page'];
$certified  = $about_page['certified'];
?>
<section class="bg-[rgba(217,217,217,0.2)] py-10 sm:py-11 md:py-12 lg:py-14">
	<?php thruclean_container_open( 'lg:max-w-[1320px]' ); ?>
		<div class="mx-auto max-w-[900px] text-center">
			<?php echo thruclean_section_heading( $certified['heading'], 'center', 'h2', 'mx-auto max-w-[720px] text-[clamp(2.125rem,4vw,3rem)]' ); ?>

			<div class="font-body mx-auto mt-4 max-w-[820px] space-y-4 text-base leading-[1.6] text-black/90 sm:mt-5 sm:text-lg md:text-xl lg:mt-6 lg:text-2xl xl:text-2xl">
				<?php foreach ( $certified['paragraphs'] as $paragraph ) : ?>
					<p><?php echo esc_html( $paragraph ); ?></p>
				<?php endforeach; ?>
			</div>

			<div class="mt-6 flex justify-center sm:mt-7 lg:mt-8">
				<?php
				echo thruclean_button(
					$certified['cta_label'],
					thruclean_contact_url(),
					'primary-lg',
					'w-full max-w-[380px]'
				);
				?>
			</div>
		</div>
	<?php thruclean_container_close(); ?>
</section>
