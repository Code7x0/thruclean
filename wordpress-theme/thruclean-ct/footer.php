<?php get_template_part( 'template-parts/footer/site-footer' ); ?>
</div><!-- .motion-route-view -->

<button
	type="button"
	aria-label="<?php esc_attr_e( 'Back to top', 'thruclean-ct' ); ?>"
	class="motion-back-top fixed bottom-6 right-5 z-[60] flex h-11 w-11 items-center justify-center rounded-full bg-navy text-white shadow-lg sm:bottom-8 sm:right-8 sm:h-12 sm:w-12"
	data-back-to-top
>
	<svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
		<path d="M9 15V3M9 3L4 8M9 3l5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	</svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
