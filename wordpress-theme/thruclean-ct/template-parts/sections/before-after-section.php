<section class="bg-red-tint py-12 md:py-16 lg:py-20">
	<?php thruclean_container_open(); ?>
		<div class="grid items-center gap-8 sm:gap-10 lg:grid-cols-2 lg:gap-16">
			<div>
				<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)]">Before &amp; After Transformations</h2>
				<p class="font-body mt-5 max-w-[520px] text-[0.9375rem] leading-[1.6] text-black/90 sm:mt-6 sm:text-base sm:leading-[1.6] md:text-lg lg:text-2xl lg:leading-[1.5]">
					Because exterior cleaning isn&apos;t about effort, it&apos;s about
					results you can actually see.
				</p>
				<?php
				echo thruclean_button(
					'GET A FREE QUOTE',
					thruclean_contact_url(),
					'primary-lg',
					'mt-8 w-full max-w-sm sm:w-auto'
				);
				?>
			</div>

			<?php get_template_part( 'template-parts/sections/before-after', 'carousel' ); ?>
		</div>
	<?php thruclean_container_close(); ?>
</section>
