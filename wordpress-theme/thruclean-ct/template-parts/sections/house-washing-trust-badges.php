<?php
$badges = array(
	array( 'label' => array( 'Soft-Wash', 'Technology' ), 'icon' => 'images/shared/icon-soft-wash.webp', 'size' => 242 ),
	array( 'label' => array( 'Biodegradable Solutions' ), 'icon' => 'images/shared/icon-biodegradable.webp', 'size' => 311 ),
	array( 'label' => array( 'All Siding', 'Types' ), 'icon' => 'images/shared/icon-siding-types.webp', 'size' => 278 ),
	array( 'label' => array( 'Fully', 'Insured' ), 'icon' => 'images/shared/icon-insured.webp', 'size' => 304 ),
	array( 'label' => array( 'Connecticut-Based' ), 'icon' => 'images/shared/icon-connecticut.webp', 'size' => 395 ),
);
?>
<section class="overflow-x-clip bg-pink-tint pt-11 pb-9 md:pt-14 md:pb-14 lg:pt-20 lg:pb-12" aria-label="House washing trust indicators">
	<div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-10 lg:px-[95px]">
		<div class="min-w-0 overflow-hidden lg:hidden">
			<ul class="flex w-full max-w-full snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth pb-1 [-ms-overflow-style:none] [scrollbar-width:none] sm:grid sm:w-auto sm:grid-cols-5 sm:gap-x-3 sm:gap-y-0 sm:overflow-visible [&::-webkit-scrollbar]:hidden">
				<?php foreach ( $badges as $badge ) :
					$icon_size = (int) round( $badge['size'] * 0.62 );
					?>
					<li class="flex w-[38%] shrink-0 snap-start flex-col items-center text-center sm:w-auto sm:shrink">
						<div class="relative mx-auto flex shrink-0 items-center justify-center overflow-hidden bg-pink" style="width: 92px; height: 80px;">
							<img src="<?php echo esc_url( thruclean_asset( $badge['icon'] ) ); ?>" alt="" aria-hidden="true" width="<?php echo esc_attr( (string) $badge['size'] ); ?>" height="<?php echo esc_attr( (string) $badge['size'] ); ?>" class="max-w-none object-contain" style="width: <?php echo esc_attr( (string) $icon_size ); ?>px; height: <?php echo esc_attr( (string) $icon_size ); ?>px;" />
						</div>
						<div class="font-body mt-3 flex max-w-[120px] flex-col items-center text-xs leading-[1.25] text-navy sm:mt-4 sm:max-w-[140px] sm:text-sm">
							<?php foreach ( $badge['label'] as $line ) : ?><span><?php echo esc_html( $line ); ?></span><?php endforeach; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<ul class="hidden grid-cols-5 gap-6 lg:grid">
			<?php foreach ( $badges as $badge ) :
				$icon_size = (int) round( $badge['size'] * 0.92 );
				?>
				<li class="flex flex-col items-center text-center">
					<div class="relative mx-auto flex items-center justify-center overflow-hidden bg-pink" style="width: 168px; height: 127px;">
						<img src="<?php echo esc_url( thruclean_asset( $badge['icon'] ) ); ?>" alt="" aria-hidden="true" width="<?php echo esc_attr( (string) $badge['size'] ); ?>" height="<?php echo esc_attr( (string) $badge['size'] ); ?>" class="max-w-none object-contain" style="width: <?php echo esc_attr( (string) $icon_size ); ?>px; height: <?php echo esc_attr( (string) $icon_size ); ?>px;" />
					</div>
					<div class="font-body mt-4 flex max-w-[300px] flex-col items-center text-[clamp(1rem,1.5vw,1.75rem)] leading-[1.3] text-navy">
						<?php foreach ( $badge['label'] as $line ) : ?><span><?php echo esc_html( $line ); ?></span><?php endforeach; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
