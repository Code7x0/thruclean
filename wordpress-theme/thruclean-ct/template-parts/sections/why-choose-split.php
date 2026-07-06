<?php
global $thruclean_service_config;

$thruclean_service_config = array(
	'whyChoose' => array(
		'heading'    => array( 'Why Homeowners Choose', 'Thru Clean CT' ),
		'paragraphs' => array(
			'A cleaner home should never come at the cost of damaged siding or rushed work. At Thru Clean CT, we combine safe soft washing methods, professional-grade equipment, and reliable service to deliver results that look better and last longer.',
			'From clear communication and on-time scheduling to detail-focused cleaning, every part of our process is built to make exterior cleaning simple, safe, and stress-free for Connecticut homeowners.',
		),
		'imageAlts'  => array(
			'Thru Clean CT technician soft-washing a home exterior',
			'Freshly cleaned Connecticut home siding',
		),
	),
	'images'    => array(
		'why1' => thruclean_asset( 'images/house-washing/why-1.webp' ),
		'why2' => thruclean_asset( 'images/house-washing/why-2.webp' ),
	),
);

get_template_part( 'template-parts/sections/service', 'why-choose' );
