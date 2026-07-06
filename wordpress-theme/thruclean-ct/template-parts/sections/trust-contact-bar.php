<?php
$site = thruclean_get_site();
?>
<section class="bg-navy py-8 md:py-10 lg:py-12" aria-label="Contact information">
	<?php thruclean_container_open(); ?>
		<ul class="flex flex-col items-stretch gap-6 sm:gap-7 lg:flex-row lg:items-center lg:justify-between lg:gap-6">
			<li class="lg:flex-none">
				<a
					href="<?php echo esc_url( $site['phone_href'] ); ?>"
					class="font-body flex min-h-[44px] items-center gap-3 whitespace-nowrap text-base text-off-white transition-opacity hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-off-white sm:gap-4 sm:text-lg lg:text-xl xl:text-2xl"
				>
					<span class="relative flex h-11 w-11 shrink-0 items-center justify-center sm:h-12 sm:w-12 xl:h-14 xl:w-14">
						<img src="<?php echo esc_url( thruclean_asset( 'images/icon-trust-circle.svg' ) ); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-contain" />
						<img src="<?php echo esc_url( thruclean_asset( 'images/icon-trust-phone.svg' ) ); ?>" alt="" aria-hidden="true" width="32" height="32" class="relative z-10" />
					</span>
					<?php echo esc_html( $site['phone'] ); ?>
				</a>
			</li>
			<li class="lg:flex-none">
				<p class="font-body flex min-h-[44px] items-start gap-3 text-base leading-snug text-off-white sm:items-center sm:gap-4 sm:text-lg lg:whitespace-nowrap lg:text-xl xl:text-2xl">
					<span class="relative mt-0.5 flex h-11 w-11 shrink-0 items-center justify-center sm:mt-0 sm:h-12 sm:w-12 xl:h-14 xl:w-14">
						<img src="<?php echo esc_url( thruclean_asset( 'images/icon-trust-circle.svg' ) ); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-contain" />
						<img src="<?php echo esc_url( thruclean_asset( 'images/icon-location.svg' ) ); ?>" alt="" aria-hidden="true" width="24" height="34" class="relative z-10" />
					</span>
					<?php echo esc_html( $site['address'] ); ?>
				</p>
			</li>
			<li class="lg:flex-none">
				<a
					href="<?php echo esc_url( $site['email_href'] ); ?>"
					class="font-body flex min-h-[44px] items-center gap-3 break-all text-base text-off-white transition-opacity hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-off-white sm:gap-4 sm:text-lg sm:break-normal lg:whitespace-nowrap lg:text-xl xl:text-2xl"
				>
					<span class="relative flex h-11 w-11 shrink-0 items-center justify-center sm:h-12 sm:w-12 xl:h-14 xl:w-14">
						<img src="<?php echo esc_url( thruclean_asset( 'images/icon-trust-circle.svg' ) ); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-contain" />
						<img src="<?php echo esc_url( thruclean_asset( 'images/icon-email.svg' ) ); ?>" alt="" aria-hidden="true" width="34" height="27" class="relative z-10" />
					</span>
					<?php echo esc_html( $site['email'] ); ?>
				</a>
			</li>
		</ul>
	<?php thruclean_container_close(); ?>
</section>
