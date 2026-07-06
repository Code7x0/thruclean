<?php
$site = thruclean_get_site();
?>
<section class="relative mx-auto w-full max-w-[1920px] overflow-hidden">
	<div class="relative h-[560px] sm:h-[620px] md:hidden">
		<div class="absolute inset-0 bg-cream" aria-hidden="true">
			<div class="absolute inset-0 overflow-hidden opacity-80">
				<img src="<?php echo esc_url( thruclean_asset( 'images/shared/service-area-bg.webp' ) ); ?>" alt="" class="absolute inset-0 h-full w-full object-cover object-center" />
			</div>
		</div>

		<div class="relative z-10 h-full">
			<div class="mx-5 mt-5 rounded-[20px] bg-white p-6 sm:mx-6 sm:mt-6 sm:rounded-[24px] sm:p-8">
				<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)] max-w-[926px] text-[clamp(1.375rem,4vw,2rem)]">
					Thru Clean CT provides professional exterior cleaning services throughout
				</h2>
				<ul class="font-body mt-5 space-y-0.5 text-base leading-[1.56] text-black sm:mt-6 sm:text-lg">
					<?php foreach ( $site['service_areas'] as $area ) : ?>
						<li><?php echo esc_html( $area ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>

	<div class="relative hidden h-[680px] md:block lg:hidden">
		<div class="absolute inset-0 bg-cream" aria-hidden="true">
			<img src="<?php echo esc_url( thruclean_asset( 'images/shared/service-area-bg.webp' ) ); ?>" alt="" class="absolute inset-0 h-full w-full object-cover object-[center_40%]" />
		</div>

		<div class="relative z-10 flex h-full items-end px-8 pb-10">
			<div class="w-full max-w-[480px] rounded-[24px] bg-white p-8 shadow-[0_8px_32px_rgba(0,0,0,0.08)]">
				<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)] text-[clamp(1.5rem,2.8vw,2rem)] leading-[1.22]">
					Thru Clean CT provides professional exterior cleaning services throughout
				</h2>
				<ul class="font-body mt-5 space-y-1 text-lg leading-[1.5] text-black/90">
					<?php foreach ( $site['service_areas'] as $area ) : ?>
						<li><?php echo esc_html( $area ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>

	<div class="relative hidden h-[720px] lg:block">
		<div class="absolute inset-0 bg-cream" aria-hidden="true">
			<div class="absolute inset-0 overflow-hidden opacity-80">
				<img src="<?php echo esc_url( thruclean_asset( 'images/shared/service-area-bg.webp' ) ); ?>" alt="" class="absolute inset-0 !left-[-8%] !top-[-16.8%] !h-[126%] !w-[121.46%] max-w-none object-cover" />
			</div>
		</div>

		<div class="absolute left-[72px] top-[80px] h-[580px] w-[940px] rounded-[24px] bg-white" aria-hidden="true"></div>

		<div class="relative z-10 h-full">
			<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)] absolute left-[124px] top-[124px] max-w-[800px] text-[44px] leading-[1.2]">
				Thru Clean CT provides professional exterior cleaning services throughout
			</h2>
			<ul class="font-body absolute left-[124px] top-[300px] max-w-[800px] space-y-1 text-[1.375rem] leading-[1.5] text-black/90">
				<?php foreach ( $site['service_areas'] as $area ) : ?>
					<li><?php echo esc_html( $area ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
