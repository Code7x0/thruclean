<?php
$faq_items = array(
	array( 'question' => 'What is house washing, and how is it different from pressure washing?', 'answer' => 'House washing is the professional exterior cleaning of a home\'s siding, trim, and outer surfaces. When done using soft-wash technology, it uses low pressure and biodegradable cleaning solutions. The cleaning agents penetrate the surface and address buildup at the source, delivering a deeper result that lasts longer. Pressure washing, in contrast, uses high-force water and is better suited to hard surfaces like driveways and concrete.' ),
	array( 'question' => 'How often should I have my house washed in Connecticut?', 'answer' => 'Most Connecticut homeowners find that annual house washing keeps their exterior looking consistently excellent. Homes with heavy surrounding tree cover, or with north-facing or shaded siding, often benefit from washing twice a year.' ),
	array( 'question' => 'Is soft washing safe for vinyl siding?', 'answer' => 'Yes. Soft washing is specifically well-suited to vinyl siding. The low-pressure delivery and biodegradable solutions clean thoroughly without stressing seams, weep holes, or the panel surface itself.' ),
	array( 'question' => 'How long does a professional house wash last?', 'answer' => 'A professional soft wash typically keeps homes clean for 12 months or more by treating mold and algae at the source because the cleaning agents treat the source of organic buildup rather than just its visible layer.' ),
	array( 'question' => 'Will house washing harm my plants, garden, or lawn?', 'answer' => 'No. Our process begins and ends with care for your landscaping. We pre-saturate surrounding plant beds and lawn with fresh water before beginning, and follow up with a thorough post-rinse after the job is complete. Our cleaning solutions are biodegradable and are selected with your property\'s full environment in mind.' ),
	array( 'question' => 'Is house washing eco-friendly?', 'answer' => 'Yes. The biodegradable cleaning solutions we use are designed to break down safely after application, and our low-pressure delivery uses less water than high-pressure alternatives — making soft washing a more environmentally responsible approach to exterior home cleaning.' ),
);
?>
<section class="bg-white pb-14 pt-0 sm:pb-16 md:pb-20 md:pt-0 lg:pb-28 lg:pt-0" data-faq>
	<?php thruclean_container_open(); ?>
		<h2 class="font-display text-navy leading-[1.22] tracking-[-0.005em] text-[clamp(1.875rem,3.6vw,2.75rem)] text-center mx-auto max-w-[760px]">House Washing Questions, Answered</h2>

		<div class="mx-auto mt-10 max-w-[1100px] space-y-3 sm:mt-12 sm:space-y-4 lg:mt-12">
			<?php foreach ( $faq_items as $index => $item ) : ?>
				<div class="overflow-hidden rounded-[20px] bg-[#D9D9D933]">
					<button type="button" id="faq-trigger-<?php echo esc_attr( (string) $index ); ?>" aria-expanded="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-controls="faq-panel-<?php echo esc_attr( (string) $index ); ?>" data-faq-trigger class="flex w-full items-start justify-between gap-3 px-5 py-5 text-left sm:gap-4 sm:px-6 sm:py-6 md:px-10 md:py-7 lg:px-12">
						<span class="font-display flex min-w-0 gap-3 text-base leading-snug text-navy sm:gap-4 sm:text-lg sm:leading-7 md:text-xl lg:text-[1.75rem] lg:leading-[1.3]">
							<span class="shrink-0"><?php echo esc_html( (string) ( $index + 1 ) ); ?>.</span>
							<span><?php echo esc_html( $item['question'] ); ?></span>
						</span>
						<span aria-hidden="true" class="relative mt-2 flex h-6 w-6 shrink-0 items-center justify-center md:h-7 md:w-7 lg:h-8 lg:w-8">
							<span class="absolute h-[3px] w-full rounded-full bg-navy"></span>
							<span class="absolute h-full w-[3px] rounded-full bg-navy transition-transform duration-300 ease-out<?php echo 0 === $index ? ' scale-y-0' : ''; ?>" data-faq-icon></span>
						</span>
					</button>
					<div id="faq-panel-<?php echo esc_attr( (string) $index ); ?>" role="region" aria-labelledby="faq-trigger-<?php echo esc_attr( (string) $index ); ?>" class="motion-accordion-panel<?php echo 0 === $index ? ' is-open' : ''; ?>" data-faq-panel>
						<div>
							<div class="px-5 pb-5 sm:px-6 sm:pb-6 md:px-10 md:pb-7 lg:px-12 lg:pb-8">
								<p class="font-body text-[0.9375rem] leading-relaxed text-[#515152] sm:text-base sm:leading-[1.7] md:text-lg lg:text-xl lg:leading-[1.65]"><?php echo esc_html( $item['answer'] ); ?></p>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php thruclean_container_close(); ?>
</section>
