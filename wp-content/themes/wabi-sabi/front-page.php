<?php
/**
 * The Front Page template file.
 *
 * @package WABI SABI
 * @since WABI SABI 1.0.31
 */

get_header();

// If front-page is a static page
if ( get_option( 'show_on_front' ) == 'page' ) {

	// If Front Page Builder is enabled - display sections
	if ( wabi_sabi_is_on( wabi_sabi_get_theme_option( 'front_page_enabled', false ) ) ) {

		if ( have_posts() ) {
			the_post();
		}

		$wabi_sabi_sections = wabi_sabi_array_get_keys_by_value( wabi_sabi_get_theme_option( 'front_page_sections' ) );
		if ( is_array( $wabi_sabi_sections ) ) {
			foreach ( $wabi_sabi_sections as $wabi_sabi_section ) {
				get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'front-page/section', $wabi_sabi_section ), $wabi_sabi_section );
			}
		}

		// Else if this page is a blog archive
	} elseif ( is_page_template( 'blog.php' ) ) {
		get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'blog' ) );

		// Else - display a native page content
	} else {
		get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'page' ) );
	}

	// Else get the template 'index.php' to show posts
} else {
	get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'index' ) );
}

get_footer();
