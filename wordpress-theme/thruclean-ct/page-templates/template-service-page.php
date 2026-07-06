<?php
/**
 * Service page template (Window Cleaning, Solar Panel Cleaning, etc.).
 *
 * Template Name: Service Page
 */

get_header();

$slug = get_post_meta( get_the_ID(), '_thruclean_service_slug', true );

if ( empty( $slug ) ) {
	$slug = get_post_field( 'post_name', get_the_ID() );
}
?>

<main class="min-w-0 flex-1 overflow-x-clip">
	<?php thruclean_render_service_page( $slug ); ?>
</main>

<?php
get_footer();
