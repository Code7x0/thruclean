<?php
$site = thruclean_get_site();
?>
<div class="bg-navy text-off-white">
	<div class="mx-auto flex h-[52px] max-w-[1920px] items-center justify-between gap-3 px-5 sm:h-[60px] sm:gap-4 sm:px-6 md:px-10 lg:h-[64px] lg:px-[63px]">
		<a
			href="<?php echo esc_url( $site['phone_href'] ); ?>"
			class="font-body flex min-w-0 shrink items-center gap-2 text-sm transition-opacity hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-off-white sm:text-base md:text-lg lg:text-[1.375rem] xl:text-2xl"
		>
			<span class="relative flex h-8 w-8 shrink-0 items-center justify-center sm:h-[36px] sm:w-[37px]">
				<img src="<?php echo esc_url( thruclean_asset( 'images/icon-phone-circle.svg' ) ); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-contain" />
				<img src="<?php echo esc_url( thruclean_asset( 'images/icon-phone.svg' ) ); ?>" alt="" aria-hidden="true" width="20" height="20" class="relative z-10" />
			</span>
			<span><?php echo esc_html( $site['phone'] ); ?></span>
		</a>
		<p class="font-body hidden text-right leading-snug lg:block lg:text-lg xl:text-2xl">
			<?php echo esc_html( $site['address'] ); ?> | <?php echo esc_html( $site['email'] ); ?>
		</p>
		<a
			href="<?php echo esc_url( $site['email_href'] ); ?>"
			class="font-body min-w-0 max-w-[48%] truncate text-right text-sm transition-opacity hover:opacity-80 sm:max-w-none sm:text-base md:text-lg lg:hidden"
		>
			<?php echo esc_html( $site['email'] ); ?>
		</a>
	</div>
</div>
