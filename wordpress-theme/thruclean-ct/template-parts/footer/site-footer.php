<?php
$site = thruclean_get_site();
?>
<footer class="bg-navy text-white">
	<?php thruclean_container_open( 'py-10 sm:py-12 md:py-14 lg:py-20' ); ?>
		<div class="flex flex-col gap-8 md:hidden">
			<div>
				<a
					href="<?php echo esc_url( thruclean_page_url( 'home' ) ); ?>"
					class="relative block h-[100px] w-[180px] transition-transform duration-200 ease-out hover:scale-[1.02]"
				>
					<img src="<?php echo esc_url( thruclean_asset( 'images/logo-white.webp' ) ); ?>" alt="<?php echo esc_attr( $site['name'] . ' logo' ); ?>" class="absolute inset-0 h-full w-full object-contain object-left-top" />
				</a>
				<p class="font-body mt-4 max-w-[340px] text-[0.9375rem] leading-[1.65] text-white/75">
					Clean today. Protected for tomorrow. Thru Clean CT provides house
					washing, window cleaning, solar panel cleaning, and exterior
					cleaning services across Connecticut.
				</p>
			</div>

			<div class="h-px bg-white/15" aria-hidden="true"></div>

			<div>
				<h2 class="font-display text-xl text-white">Quick Links</h2>
				<?php thruclean_render_footer_nav( 'mobile' ); ?>
			</div>

			<div class="h-px bg-white/15" aria-hidden="true"></div>

			<div class="grid grid-cols-1 gap-6">
				<div>
					<h2 class="font-display text-xl text-white">Phone</h2>
					<a
						href="<?php echo esc_url( $site['phone_href'] ); ?>"
						class="motion-footer-link font-body mt-3 inline-flex min-h-[44px] items-center text-[0.9375rem] text-white/75 hover:text-white"
					>
						<?php echo esc_html( $site['phone'] ); ?>
					</a>
				</div>
				<div>
					<h2 class="font-display text-xl text-white">Email</h2>
					<a
						href="<?php echo esc_url( $site['email_href'] ); ?>"
						class="motion-footer-link font-body mt-3 inline-flex min-h-[44px] items-center break-all text-[0.9375rem] text-white/75 hover:text-white"
					>
						<?php echo esc_html( $site['email'] ); ?>
					</a>
				</div>
			</div>
		</div>

		<div class="hidden flex-col gap-10 md:flex lg:hidden">
			<div>
				<a
					href="<?php echo esc_url( thruclean_page_url( 'home' ) ); ?>"
					class="relative block h-[130px] w-[240px] transition-transform duration-200 ease-out hover:scale-[1.02]"
				>
					<img src="<?php echo esc_url( thruclean_asset( 'images/logo-white.webp' ) ); ?>" alt="<?php echo esc_attr( $site['name'] . ' logo' ); ?>" class="absolute inset-0 h-full w-full object-contain object-left-top" />
				</a>
				<p class="font-body mt-5 max-w-[520px] text-base leading-[1.7] text-white/80">
					Clean today. Protected for tomorrow. Thru Clean CT provides house
					washing, window cleaning, solar panel cleaning, and exterior
					cleaning services across Connecticut, including Stamford,
					Greenwich, Norwalk, Bridgeport, New Haven, and surrounding areas.
				</p>
			</div>

			<div class="grid grid-cols-2 gap-x-12 gap-y-8 border-t border-white/15 pt-10">
				<div>
					<h2 class="font-display text-2xl text-white">Quick Links</h2>
					<?php thruclean_render_footer_nav( 'tablet' ); ?>
				</div>

				<div>
					<div>
						<h2 class="font-display text-2xl text-white">Phone</h2>
						<a
							href="<?php echo esc_url( $site['phone_href'] ); ?>"
							class="motion-footer-link font-body mt-3 inline-flex min-h-[44px] items-center text-base text-white/80 hover:text-white"
						>
							<?php echo esc_html( $site['phone'] ); ?>
						</a>
					</div>
					<div class="mt-8">
						<h2 class="font-display text-2xl text-white">Email</h2>
						<a
							href="<?php echo esc_url( $site['email_href'] ); ?>"
							class="motion-footer-link font-body mt-3 inline-flex min-h-[44px] items-center break-all text-base text-white/80 hover:text-white"
						>
							<?php echo esc_html( $site['email'] ); ?>
						</a>
					</div>
				</div>
			</div>
		</div>

		<div class="hidden gap-0 lg:grid lg:grid-cols-[1.5fr_1fr_1fr]">
			<div class="lg:pr-14">
				<a
					href="<?php echo esc_url( thruclean_page_url( 'home' ) ); ?>"
					class="relative block h-[164px] w-[304px] transition-transform duration-200 ease-out hover:scale-[1.02]"
				>
					<img src="<?php echo esc_url( thruclean_asset( 'images/logo-white.webp' ) ); ?>" alt="<?php echo esc_attr( $site['name'] . ' logo' ); ?>" class="absolute inset-0 h-full w-full object-contain object-left-top" />
				</a>
				<p class="font-body mt-6 max-w-[440px] text-lg leading-[1.75] text-white/80">
					Clean today. Protected for tomorrow. Thru Clean CT provides house
					washing, window cleaning, solar panel cleaning, and exterior
					cleaning services across Connecticut, including Stamford,
					Greenwich, Norwalk, Bridgeport, New Haven, and surrounding areas.
				</p>
			</div>

			<div class="border-l border-white/20 px-14">
				<h2 class="font-display whitespace-nowrap text-[1.875rem] text-white">
					Quick Links
				</h2>
				<?php thruclean_render_footer_nav( 'desktop' ); ?>
			</div>

			<div class="border-l border-white/20 pl-14">
				<div>
					<h2 class="font-display text-[1.875rem] text-white">Phone</h2>
					<a
						href="<?php echo esc_url( $site['phone_href'] ); ?>"
						class="motion-footer-link font-body mt-4 inline-flex min-h-[44px] items-center text-lg text-white/80 hover:text-white"
					>
						<?php echo esc_html( $site['phone'] ); ?>
					</a>
				</div>
				<div class="mt-10">
					<h2 class="font-display text-[1.875rem] text-white">Email</h2>
					<a
						href="<?php echo esc_url( $site['email_href'] ); ?>"
						class="motion-footer-link font-body mt-4 inline-flex min-h-[44px] items-center break-all text-lg text-white/80 hover:text-white"
					>
						<?php echo esc_html( $site['email'] ); ?>
					</a>
				</div>
			</div>
		</div>
	<?php thruclean_container_close(); ?>
</footer>
