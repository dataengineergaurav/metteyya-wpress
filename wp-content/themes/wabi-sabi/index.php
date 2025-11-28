<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 * Learn more: //codex.wordpress.org/Template_Hierarchy
 *
 * @package WABI SABI
 * @since WABI SABI 1.0
 */

$wabi_sabi_template = apply_filters( 'wabi_sabi_filter_get_template_part', wabi_sabi_blog_archive_get_template() );

if ( ! empty( $wabi_sabi_template ) && 'index' != $wabi_sabi_template ) {

	get_template_part( $wabi_sabi_template );

} else {

	wabi_sabi_storage_set( 'blog_archive', true );

	get_header();

	if ( have_posts() ) {

		// Query params
		$wabi_sabi_stickies   = is_home()
								|| ( in_array( wabi_sabi_get_theme_option( 'post_type' ), array( '', 'post' ) )
									&& (int) wabi_sabi_get_theme_option( 'parent_cat' ) == 0
									)
										? get_option( 'sticky_posts' )
										: false;
		$wabi_sabi_post_type  = wabi_sabi_get_theme_option( 'post_type' );
		$wabi_sabi_args       = array(
								'blog_style'     => wabi_sabi_get_theme_option( 'blog_style' ),
								'post_type'      => $wabi_sabi_post_type,
								'taxonomy'       => wabi_sabi_get_post_type_taxonomy( $wabi_sabi_post_type ),
								'parent_cat'     => wabi_sabi_get_theme_option( 'parent_cat' ),
								'posts_per_page' => wabi_sabi_get_theme_option( 'posts_per_page' ),
								'sticky'         => wabi_sabi_get_theme_option( 'sticky_style', 'inherit' ) == 'columns'
															&& is_array( $wabi_sabi_stickies )
															&& count( $wabi_sabi_stickies ) > 0
															&& get_query_var( 'paged' ) < 1
								);

		wabi_sabi_blog_archive_start();

		do_action( 'wabi_sabi_action_blog_archive_start' );

		if ( is_author() ) {
			do_action( 'wabi_sabi_action_before_page_author' );
			get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/author-page' ) );
			do_action( 'wabi_sabi_action_after_page_author' );
		}

		if ( wabi_sabi_get_theme_option( 'show_filters', 0 ) ) {
			do_action( 'wabi_sabi_action_before_page_filters' );
			wabi_sabi_show_filters( $wabi_sabi_args );
			do_action( 'wabi_sabi_action_after_page_filters' );
		} else {
			do_action( 'wabi_sabi_action_before_page_posts' );
			wabi_sabi_show_posts( array_merge( $wabi_sabi_args, array( 'cat' => $wabi_sabi_args['parent_cat'] ) ) );
			do_action( 'wabi_sabi_action_after_page_posts' );
		}

		do_action( 'wabi_sabi_action_blog_archive_end' );

		wabi_sabi_blog_archive_end();

	} else {

		if ( is_search() ) {
			get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/content', 'none-search' ), 'none-search' );
		} else {
			get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/content', 'none-archive' ), 'none-archive' );
		}
	}

	get_footer();
}
