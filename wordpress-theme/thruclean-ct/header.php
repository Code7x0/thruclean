<!DOCTYPE html>
<html <?php language_attributes(); ?> class="h-full">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'min-h-full flex flex-col antialiased' ); ?>>
<?php wp_body_open(); ?>

<div class="motion-route-view" data-route-view>
	<?php get_template_part( 'template-parts/header/top-bar' ); ?>
	<?php get_template_part( 'template-parts/header/site-header' ); ?>
