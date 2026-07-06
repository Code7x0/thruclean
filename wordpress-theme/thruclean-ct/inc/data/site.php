<?php
/**
 * Site-wide constants migrated from src/lib/constants/site.ts and contact-page.ts.
 *
 * @return array<string, mixed>
 */
return array(
	'name'             => 'Thru Clean CT',
	'phone'            => '860-707-7016',
	'phone_href'       => 'tel:8607077016',
	'email'            => 'thrucleanct@gmail.com',
	'email_href'       => 'mailto:thrucleanct@gmail.com',
	'address'          => '68 englewood av waterbury ct 06705',
	'address_map_query' => '68+Englewood+Ave,+Waterbury,+CT+06705',
	'map_embed_src'    => 'https://www.google.com/maps?q=68+Englewood+Ave,+Waterbury,+CT+06705&hl=en&z=15&output=embed',
	'maps_href'        => 'https://www.google.com/maps/search/?api=1&query=68+Englewood+Ave,+Waterbury,+CT+06705',
	'contact_path'     => '/contact',
	'nav_links'        => array(
		array(
			'label'        => 'Home',
			'href'         => '/',
			'has_dropdown' => false,
		),
		array(
			'label'        => 'About',
			'href'         => '/about',
			'has_dropdown' => false,
		),
		array(
			'label'        => 'Services',
			'href'         => '/#services',
			'has_dropdown' => true,
		),
		array(
			'label'        => 'Contact us',
			'href'         => '/contact',
			'has_dropdown' => false,
		),
	),
	'service_links'    => array(
		array(
			'label' => 'House Washing',
			'href'  => '/house-washing',
		),
		array(
			'label' => 'Window Cleaning',
			'href'  => '/window-cleaning',
		),
		array(
			'label' => 'Solar Panel Cleaning',
			'href'  => '/solar-panel-cleaning',
		),
	),
	'footer_links'     => array(
		array(
			'label' => 'Home',
			'href'  => '/',
		),
		array(
			'label' => 'About',
			'href'  => '/about',
		),
		array(
			'label' => 'House Washing',
			'href'  => '/house-washing',
		),
		array(
			'label' => 'Window Cleaning',
			'href'  => '/window-cleaning',
		),
		array(
			'label' => 'Solar Panel Cleaning',
			'href'  => '/solar-panel-cleaning',
		),
		array(
			'label' => 'Contact us',
			'href'  => '/contact',
		),
	),
	'service_areas'    => array(
		'Greater Waterbury',
		'Waterbury',
		'Cheshire',
		'Wolcott',
		'Naugatuck',
		'Prospect',
		'Middlebury',
		'Southington',
		'and surrounding Connecticut communities',
	),
	'about_page'       => require __DIR__ . '/about.php',
	'contact_page'     => array(
		'hero'  => array(
			'title' => 'Contact us',
		),
		'intro' => array(
			'paragraphs' => array(
				'Have questions or ready to schedule your service? We\'re here to help. Whether you need house washing, window cleaning, solar panel cleaning, or exterior maintenance, Thru Clean CT makes the process simple, professional, and stress-free.',
				'Reach out today for a free quote',
			),
		),
		'form'  => array(
			'heading'        => 'To learn more about our services across Connecticut',
			'submit_label'   => 'GET A FREE QUOTE',
			'success_message' => 'Thank you! We\'ve received your request and will be in touch shortly.',
		),
		'map'   => array(
			'cta_label'    => 'GET A FREE QUOTE',
			'iframe_title' => 'Thru Clean CT location on Google Maps',
		),
	),
);
