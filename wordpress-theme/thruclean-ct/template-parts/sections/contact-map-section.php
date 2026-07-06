<?php
$site           = thruclean_get_site();
$contact_page   = $site['contact_page'];
$map_embed_src  = get_theme_mod( 'thruclean_map_embed_src', $site['map_embed_src'] );
$maps_href      = get_theme_mod( 'thruclean_maps_link', $maps_href );
$iframe_title   = $contact_page['map']['iframe_title'];
$cta_label      = $contact_page['map']['cta_label'];
?>
<section class="relative overflow-hidden bg-white pb-0">
	<div class="relative md:hidden">
		<div class="relative h-[480px] sm:h-[520px]">
			<iframe
				title="<?php echo esc_attr( $iframe_title ); ?>"
				src="<?php echo esc_url( $map_embed_src ); ?>"
				class="absolute inset-0 h-full w-full border-0"
				loading="lazy"
				referrerpolicy="no-referrer-when-downgrade"
				allowfullscreen
			></iframe>
			<?php thruclean_container_open( 'relative z-10 flex h-full items-end pb-5 sm:pb-6' ); ?>
				<div class="relative overflow-hidden w-full rounded-[24px] sm:rounded-[28px]">
					<img src="<?php echo esc_url( thruclean_asset( 'images/contact/contact-card-bg.svg' ) ); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-fill" />
					<div class="relative px-6 py-8 sm:px-8 sm:py-10 lg:px-10 lg:py-11 xl:px-12 xl:py-12">
						<ul class="flex flex-col gap-5 sm:gap-6 lg:gap-7">
							<li>
								<a href="<?php echo esc_url( $site['phone_href'] ); ?>" class="font-body group flex items-center gap-4 transition-opacity hover:opacity-80 sm:gap-5 lg:gap-6">
									<span class="relative inline-flex h-12 w-12 shrink-0 items-center justify-center sm:h-14 sm:w-14 lg:h-[64px] lg:w-[64px]" aria-hidden="true">
										<img src="<?php echo esc_url( thruclean_asset( 'images/contact/icon-circle.svg' ) ); ?>" alt="" class="absolute inset-0 h-full w-full object-contain" />
										<svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg" class="relative z-[1] h-7 w-7 sm:h-8 sm:w-8" aria-hidden="true"><path d="M39.2557 31.8543L30.3333 33.5833C24.3057 30.5587 20.5833 27.0833 18.4167 21.6667L20.085 12.7183L16.9325 4.33333H8.80533C6.36133 4.33333 4.43733 6.35267 4.8035 8.7685C5.7135 14.7983 8.40017 25.7335 16.25 33.5833C24.4942 41.8275 36.3697 45.4047 42.9043 46.8282C45.4285 47.3763 47.6667 45.409 47.6667 42.8242V35.0588L39.2557 31.8543Z" stroke="#0C2D6A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" /></svg>
									</span>
									<span class="text-base font-bold leading-tight text-navy sm:text-lg lg:text-xl"><?php echo esc_html( $site['phone'] ); ?></span>
								</a>
							</li>
							<li>
								<a href="<?php echo esc_url( $maps_href ); ?>" target="_blank" rel="noopener noreferrer" class="font-body group flex items-center gap-4 transition-opacity hover:opacity-80 sm:gap-5 lg:gap-6">
									<span class="relative inline-flex h-12 w-12 shrink-0 items-center justify-center sm:h-14 sm:w-14 lg:h-[64px] lg:w-[64px]" aria-hidden="true">
										<img src="<?php echo esc_url( thruclean_asset( 'images/contact/icon-circle.svg' ) ); ?>" alt="" class="absolute inset-0 h-full w-full object-contain" />
										<svg viewBox="0 0 32 43" fill="none" xmlns="http://www.w3.org/2000/svg" class="relative z-[1] h-8 w-6 sm:h-9 sm:w-7" aria-hidden="true"><path d="M15.7507 22.2259C18.5122 22.2259 20.7507 19.6036 20.7507 16.3688C20.7507 13.134 18.5122 10.5116 15.7507 10.5116C12.9893 10.5116 10.7507 13.134 10.7507 16.3688C10.7507 19.6036 12.9893 22.2259 15.7507 22.2259Z" stroke="#0C2D6A" stroke-width="2" /><path d="M1.17304 12.845C4.60003 -3.29409 26.9189 -3.27545 30.3285 12.8636C32.329 22.3309 26.8319 30.3446 22.0133 35.3018C20.2648 37.1097 16.7427 41.7501 15.7479 41.75C14.753 41.7499 11.2277 37.1094 9.47087 35.3018C4.66961 30.3446 -0.827482 22.3123 1.17304 12.845Z" stroke="#0C2D6A" stroke-width="2" /></svg>
									</span>
									<span class="max-w-[18rem] text-base font-bold leading-[1.35] text-navy capitalize sm:max-w-none sm:text-lg lg:text-xl lg:leading-[1.3]"><?php echo esc_html( $site['address'] ); ?></span>
								</a>
							</li>
							<li>
								<a href="<?php echo esc_url( $site['email_href'] ); ?>" class="font-body group flex items-center gap-4 transition-opacity hover:opacity-80 sm:gap-5 lg:gap-6">
									<span class="relative inline-flex h-12 w-12 shrink-0 items-center justify-center sm:h-14 sm:w-14 lg:h-[64px] lg:w-[64px]" aria-hidden="true">
										<img src="<?php echo esc_url( thruclean_asset( 'images/contact/icon-circle.svg' ) ); ?>" alt="" class="absolute inset-0 h-full w-full object-contain" />
										<svg viewBox="0 0 52 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="relative z-[1] h-6 w-8 sm:h-7 sm:w-9" aria-hidden="true"><rect x="2" y="2" width="48" height="36" stroke="#0C2D6A" stroke-width="3" /><path d="M2 4L26 24L50 4" stroke="#0C2D6A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" /></svg>
									</span>
									<span class="break-all text-base font-bold leading-tight text-navy sm:break-normal sm:text-lg lg:text-xl"><?php echo esc_html( $site['email'] ); ?></span>
								</a>
							</li>
						</ul>
						<div class="mt-8 sm:mt-9 lg:mt-10">
							<?php echo thruclean_button( $cta_label, '#quote-form', 'primary-lg', 'w-full max-w-[405px]' ); ?>
						</div>
					</div>
				</div>
			<?php thruclean_container_close(); ?>
		</div>
	</div>

	<div class="relative hidden h-[560px] md:block lg:hidden">
		<iframe title="<?php echo esc_attr( $iframe_title ); ?>" src="<?php echo esc_url( $map_embed_src ); ?>" class="absolute inset-0 h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		<?php thruclean_container_open( 'relative flex h-full items-end justify-end pb-8 lg:pr-0' ); ?>
			<div class="relative overflow-hidden w-full max-w-[480px] translate-x-4 rounded-[28px] sm:translate-x-6">
				<img src="<?php echo esc_url( thruclean_asset( 'images/contact/contact-card-bg.svg' ) ); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-fill" />
				<div class="relative px-6 py-8 sm:px-8 sm:py-10 lg:px-10 lg:py-11 xl:px-12 xl:py-12">
					<ul class="flex flex-col gap-5 sm:gap-6 lg:gap-7">
						<li><a href="<?php echo esc_url( $site['phone_href'] ); ?>" class="font-body group flex items-center gap-4 transition-opacity hover:opacity-80 sm:gap-5 lg:gap-6"><span class="relative inline-flex h-12 w-12 shrink-0 items-center justify-center sm:h-14 sm:w-14 lg:h-[64px] lg:w-[64px]" aria-hidden="true"><img src="<?php echo esc_url( thruclean_asset( 'images/contact/icon-circle.svg' ) ); ?>" alt="" class="absolute inset-0 h-full w-full object-contain" /><svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg" class="relative z-[1] h-7 w-7 sm:h-8 sm:w-8" aria-hidden="true"><path d="M39.2557 31.8543L30.3333 33.5833C24.3057 30.5587 20.5833 27.0833 18.4167 21.6667L20.085 12.7183L16.9325 4.33333H8.80533C6.36133 4.33333 4.43733 6.35267 4.8035 8.7685C5.7135 14.7983 8.40017 25.7335 16.25 33.5833C24.4942 41.8275 36.3697 45.4047 42.9043 46.8282C45.4285 47.3763 47.6667 45.409 47.6667 42.8242V35.0588L39.2557 31.8543Z" stroke="#0C2D6A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" /></svg></span><span class="text-base font-bold leading-tight text-navy sm:text-lg lg:text-xl"><?php echo esc_html( $site['phone'] ); ?></span></a></li>
						<li><a href="<?php echo esc_url( $maps_href ); ?>" target="_blank" rel="noopener noreferrer" class="font-body group flex items-center gap-4 transition-opacity hover:opacity-80 sm:gap-5 lg:gap-6"><span class="relative inline-flex h-12 w-12 shrink-0 items-center justify-center sm:h-14 sm:w-14 lg:h-[64px] lg:w-[64px]" aria-hidden="true"><img src="<?php echo esc_url( thruclean_asset( 'images/contact/icon-circle.svg' ) ); ?>" alt="" class="absolute inset-0 h-full w-full object-contain" /><svg viewBox="0 0 32 43" fill="none" xmlns="http://www.w3.org/2000/svg" class="relative z-[1] h-8 w-6 sm:h-9 sm:w-7" aria-hidden="true"><path d="M15.7507 22.2259C18.5122 22.2259 20.7507 19.6036 20.7507 16.3688C20.7507 13.134 18.5122 10.5116 15.7507 10.5116C12.9893 10.5116 10.7507 13.134 10.7507 16.3688C10.7507 19.6036 12.9893 22.2259 15.7507 22.2259Z" stroke="#0C2D6A" stroke-width="2" /><path d="M1.17304 12.845C4.60003 -3.29409 26.9189 -3.27545 30.3285 12.8636C32.329 22.3309 26.8319 30.3446 22.0133 35.3018C20.2648 37.1097 16.7427 41.7501 15.7479 41.75C14.753 41.7499 11.2277 37.1094 9.47087 35.3018C4.66961 30.3446 -0.827482 22.3123 1.17304 12.845Z" stroke="#0C2D6A" stroke-width="2" /></svg></span><span class="max-w-[18rem] text-base font-bold leading-[1.35] text-navy capitalize sm:max-w-none sm:text-lg lg:text-xl lg:leading-[1.3]"><?php echo esc_html( $site['address'] ); ?></span></a></li>
						<li><a href="<?php echo esc_url( $site['email_href'] ); ?>" class="font-body group flex items-center gap-4 transition-opacity hover:opacity-80 sm:gap-5 lg:gap-6"><span class="relative inline-flex h-12 w-12 shrink-0 items-center justify-center sm:h-14 sm:w-14 lg:h-[64px] lg:w-[64px]" aria-hidden="true"><img src="<?php echo esc_url( thruclean_asset( 'images/contact/icon-circle.svg' ) ); ?>" alt="" class="absolute inset-0 h-full w-full object-contain" /><svg viewBox="0 0 52 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="relative z-[1] h-6 w-8 sm:h-7 sm:w-9" aria-hidden="true"><rect x="2" y="2" width="48" height="36" stroke="#0C2D6A" stroke-width="3" /><path d="M2 4L26 24L50 4" stroke="#0C2D6A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" /></svg></span><span class="break-all text-base font-bold leading-tight text-navy sm:break-normal sm:text-lg lg:text-xl"><?php echo esc_html( $site['email'] ); ?></span></a></li>
					</ul>
					<div class="mt-8 sm:mt-9 lg:mt-10"><?php echo thruclean_button( $cta_label, '#quote-form', 'primary-lg', 'w-full max-w-[405px]' ); ?></div>
				</div>
			</div>
		<?php thruclean_container_close(); ?>
	</div>

	<div class="relative hidden h-[580px] lg:block xl:h-[620px]">
		<iframe title="<?php echo esc_attr( $iframe_title ); ?>" src="<?php echo esc_url( $map_embed_src ); ?>" class="absolute inset-0 h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		<?php thruclean_container_open( 'relative flex h-full items-center justify-end lg:pr-0' ); ?>
			<div class="relative overflow-hidden w-full max-w-[650px] translate-x-6 rounded-[40px] lg:translate-x-10 xl:translate-x-16 xl:rounded-[60px]">
				<img src="<?php echo esc_url( thruclean_asset( 'images/contact/contact-card-bg.svg' ) ); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-fill" />
				<div class="relative px-6 py-8 sm:px-8 sm:py-10 lg:px-10 lg:py-11 xl:px-12 xl:py-12">
					<ul class="flex flex-col gap-5 sm:gap-6 lg:gap-7">
						<li><a href="<?php echo esc_url( $site['phone_href'] ); ?>" class="font-body group flex items-center gap-4 transition-opacity hover:opacity-80 sm:gap-5 lg:gap-6"><span class="relative inline-flex h-12 w-12 shrink-0 items-center justify-center sm:h-14 sm:w-14 lg:h-[64px] lg:w-[64px]" aria-hidden="true"><img src="<?php echo esc_url( thruclean_asset( 'images/contact/icon-circle.svg' ) ); ?>" alt="" class="absolute inset-0 h-full w-full object-contain" /><svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg" class="relative z-[1] h-7 w-7 sm:h-8 sm:w-8" aria-hidden="true"><path d="M39.2557 31.8543L30.3333 33.5833C24.3057 30.5587 20.5833 27.0833 18.4167 21.6667L20.085 12.7183L16.9325 4.33333H8.80533C6.36133 4.33333 4.43733 6.35267 4.8035 8.7685C5.7135 14.7983 8.40017 25.7335 16.25 33.5833C24.4942 41.8275 36.3697 45.4047 42.9043 46.8282C45.4285 47.3763 47.6667 45.409 47.6667 42.8242V35.0588L39.2557 31.8543Z" stroke="#0C2D6A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" /></svg></span><span class="text-base font-bold leading-tight text-navy sm:text-lg lg:text-xl"><?php echo esc_html( $site['phone'] ); ?></span></a></li>
						<li><a href="<?php echo esc_url( $maps_href ); ?>" target="_blank" rel="noopener noreferrer" class="font-body group flex items-center gap-4 transition-opacity hover:opacity-80 sm:gap-5 lg:gap-6"><span class="relative inline-flex h-12 w-12 shrink-0 items-center justify-center sm:h-14 sm:w-14 lg:h-[64px] lg:w-[64px]" aria-hidden="true"><img src="<?php echo esc_url( thruclean_asset( 'images/contact/icon-circle.svg' ) ); ?>" alt="" class="absolute inset-0 h-full w-full object-contain" /><svg viewBox="0 0 32 43" fill="none" xmlns="http://www.w3.org/2000/svg" class="relative z-[1] h-8 w-6 sm:h-9 sm:w-7" aria-hidden="true"><path d="M15.7507 22.2259C18.5122 22.2259 20.7507 19.6036 20.7507 16.3688C20.7507 13.134 18.5122 10.5116 15.7507 10.5116C12.9893 10.5116 10.7507 13.134 10.7507 16.3688C10.7507 19.6036 12.9893 22.2259 15.7507 22.2259Z" stroke="#0C2D6A" stroke-width="2" /><path d="M1.17304 12.845C4.60003 -3.29409 26.9189 -3.27545 30.3285 12.8636C32.329 22.3309 26.8319 30.3446 22.0133 35.3018C20.2648 37.1097 16.7427 41.7501 15.7479 41.75C14.753 41.7499 11.2277 37.1094 9.47087 35.3018C4.66961 30.3446 -0.827482 22.3123 1.17304 12.845Z" stroke="#0C2D6A" stroke-width="2" /></svg></span><span class="max-w-[18rem] text-base font-bold leading-[1.35] text-navy capitalize sm:max-w-none sm:text-lg lg:text-xl lg:leading-[1.3]"><?php echo esc_html( $site['address'] ); ?></span></a></li>
						<li><a href="<?php echo esc_url( $site['email_href'] ); ?>" class="font-body group flex items-center gap-4 transition-opacity hover:opacity-80 sm:gap-5 lg:gap-6"><span class="relative inline-flex h-12 w-12 shrink-0 items-center justify-center sm:h-14 sm:w-14 lg:h-[64px] lg:w-[64px]" aria-hidden="true"><img src="<?php echo esc_url( thruclean_asset( 'images/contact/icon-circle.svg' ) ); ?>" alt="" class="absolute inset-0 h-full w-full object-contain" /><svg viewBox="0 0 52 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="relative z-[1] h-6 w-8 sm:h-7 sm:w-9" aria-hidden="true"><rect x="2" y="2" width="48" height="36" stroke="#0C2D6A" stroke-width="3" /><path d="M2 4L26 24L50 4" stroke="#0C2D6A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" /></svg></span><span class="break-all text-base font-bold leading-tight text-navy sm:break-normal sm:text-lg lg:text-xl"><?php echo esc_html( $site['email'] ); ?></span></a></li>
					</ul>
					<div class="mt-8 sm:mt-9 lg:mt-10"><?php echo thruclean_button( $cta_label, '#quote-form', 'primary-lg', 'w-full max-w-[405px]' ); ?></div>
				</div>
			</div>
		<?php thruclean_container_close(); ?>
	</div>
</section>
