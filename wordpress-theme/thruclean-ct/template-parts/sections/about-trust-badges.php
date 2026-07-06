<?php
$about_page  = thruclean_get_site()['about_page'];
$badges      = $about_page['trust_badges'];
$box_class   = 'relative mx-auto flex shrink-0 items-center justify-center overflow-hidden bg-pink h-[70px] w-[76px] sm:h-[81px] sm:w-[88px] md:h-[88px] md:w-[95px] lg:h-[95px] lg:w-[103px]';
$icon_class  = 'h-[51px] w-[52px] object-contain sm:h-[56px] sm:w-[57px] md:h-[61px] md:w-[62px] lg:h-[70px] lg:w-[71px]';
$label_class = 'font-body mt-2.5 flex max-w-[130px] flex-col items-center text-sm font-medium leading-[1.3] text-navy sm:mt-3 sm:max-w-[140px] sm:text-base md:max-w-[155px] md:text-lg lg:mt-3.5 lg:max-w-[170px] lg:text-xl';

/**
 * @param array<string, mixed> $badge Badge config.
 */
function thruclean_about_trust_badge_item( $badge ) {
	global $box_class, $icon_class, $label_class;

	$scale      = isset( $badge['icon_scale'] ) ? (float) $badge['icon_scale'] : 1;
	$icon_extra = false !== strpos( $badge['icon'], 'trust-osha' ) ? ' mix-blend-multiply' : '';
	?>
	<li class="flex w-[42%] shrink-0 snap-start flex-col items-center text-center md:w-auto md:shrink">
		<div class="<?php echo esc_attr( $box_class ); ?>">
			<img
				src="<?php echo esc_url( thruclean_asset( $badge['icon'] ) ); ?>"
				alt=""
				aria-hidden="true"
				width="71"
				height="70"
				class="<?php echo esc_attr( $icon_class . $icon_extra ); ?>"
				style="transform: scale(<?php echo esc_attr( (string) $scale ); ?>);"
			/>
		</div>
		<div class="<?php echo esc_attr( $label_class ); ?>">
			<?php foreach ( $badge['label'] as $line ) : ?>
				<span><?php echo esc_html( $line ); ?></span>
			<?php endforeach; ?>
		</div>
	</li>
	<?php
}
?>
<section class="overflow-x-clip bg-pink-tint pt-8 pb-7 md:pt-10 md:pb-10 lg:pt-12 lg:pb-10" aria-label="About page trust indicators">
	<div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-10 lg:px-[95px]">
		<div class="min-w-0 overflow-hidden md:hidden">
			<ul class="flex w-full max-w-full snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth pb-1 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
				<?php foreach ( $badges as $badge ) : ?>
					<?php thruclean_about_trust_badge_item( $badge ); ?>
				<?php endforeach; ?>
			</ul>
		</div>

		<ul class="hidden grid-cols-5 gap-x-4 gap-y-4 md:grid lg:gap-x-6">
			<?php foreach ( $badges as $badge ) : ?>
				<?php thruclean_about_trust_badge_item( $badge ); ?>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
