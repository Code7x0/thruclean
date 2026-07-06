<?php
$badges = array(
	array(
		'label'   => 'Locally Operated',
		'icon'    => 'images/icon-locally-operated.webp',
		'icon_w'  => 78,
		'icon_h'  => 97,
		'left'    => 77,
		'label_w' => 351,
	),
	array(
		'label'   => 'Fully Insured',
		'icon'    => 'images/icon-fully-insured.webp',
		'icon_w'  => 83,
		'icon_h'  => 104,
		'left'    => 549,
		'label_w' => 351,
	),
	array(
		'label'   => 'Streak-Free Guarantee',
		'icon'    => 'images/shared/icon-streak-free.webp',
		'icon_w'  => 88,
		'icon_h'  => 110,
		'left'    => 946,
		'label_w' => 477,
	),
	array(
		'label'   => 'Fast Response',
		'icon'    => 'images/icon-fast-response.webp',
		'icon_w'  => 100,
		'icon_h'  => 125,
		'left'    => 1496,
		'label_w' => 351,
	),
);
?>
<section
	class="overflow-x-clip bg-white pt-10 pb-12 sm:pt-12 sm:pb-16 lg:pt-16 lg:pb-20"
	aria-label="Trust indicators"
>
	<div class="relative mx-auto hidden h-[82px] max-w-[1920px] lg:block">
		<?php foreach ( $badges as $badge ) : ?>
			<div
				class="absolute top-0 flex items-center gap-[25px]"
				style="left: <?php echo esc_attr( (string) $badge['left'] ); ?>px"
			>
				<div class="relative flex h-[82px] w-[75px] shrink-0 items-center justify-center overflow-visible rounded-[15px] bg-pink motion-icon">
					<img
						src="<?php echo esc_url( thruclean_asset( $badge['icon'] ) ); ?>"
						alt=""
						aria-hidden="true"
						width="<?php echo esc_attr( (string) $badge['icon_w'] ); ?>"
						height="<?php echo esc_attr( (string) $badge['icon_h'] ); ?>"
						class="max-h-none w-auto object-contain"
					/>
				</div>
				<p
					class="font-body shrink-0 text-2xl leading-snug text-black"
					style="width: <?php echo esc_attr( (string) $badge['label_w'] ); ?>px"
				>
					<?php echo esc_html( $badge['label'] ); ?>
				</p>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="min-w-0 overflow-hidden lg:hidden">
		<ul class="flex w-full max-w-full snap-x snap-mandatory gap-3 overflow-x-auto scroll-smooth px-5 pb-1 [-ms-overflow-style:none] [scrollbar-width:none] sm:grid sm:w-auto sm:grid-cols-2 sm:gap-x-6 sm:gap-y-7 sm:overflow-visible sm:px-6 md:grid-cols-4 md:gap-x-5 md:px-10 [&::-webkit-scrollbar]:hidden">
			<?php foreach ( $badges as $badge ) : ?>
				<li class="flex w-[72%] shrink-0 snap-start items-center gap-2.5 sm:w-auto sm:shrink">
					<div class="relative flex h-14 w-12 shrink-0 items-center justify-center overflow-visible rounded-[12px] bg-pink motion-icon sm:h-16 sm:w-14">
						<img
							src="<?php echo esc_url( thruclean_asset( $badge['icon'] ) ); ?>"
							alt=""
							aria-hidden="true"
							width="<?php echo esc_attr( (string) $badge['icon_w'] ); ?>"
							height="<?php echo esc_attr( (string) $badge['icon_h'] ); ?>"
							class="max-h-[52px] w-auto object-contain sm:max-h-[60px]"
						/>
					</div>
					<p class="font-body min-w-0 text-sm leading-snug text-black sm:text-base md:text-lg">
						<?php echo esc_html( $badge['label'] ); ?>
					</p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
