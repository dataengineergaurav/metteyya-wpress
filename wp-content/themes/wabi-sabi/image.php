<?php
/**
 * The template to display the attachment
 *
 * @package WABI SABI
 * @since WABI SABI 1.0
 */


get_header();

while ( have_posts() ) {
	the_post();

	// Display post's content
	get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/content', 'single-' . wabi_sabi_get_theme_option( 'single_style' ) ), 'single-' . wabi_sabi_get_theme_option( 'single_style' ) );

	// Parent post navigation.
	$wabi_sabi_posts_navigation = wabi_sabi_get_theme_option( 'posts_navigation' );
	if ( 'links' == $wabi_sabi_posts_navigation ) {
		?>
		<div class="nav-links-single<?php
			if ( ! wabi_sabi_is_off( wabi_sabi_get_theme_option( 'posts_navigation_fixed', 0 ) ) ) {
				echo ' nav-links-fixed fixed';
			}
		?>">
			<?php
			the_post_navigation( apply_filters( 'wabi_sabi_filter_post_navigation_args', array(
					'prev_text' => '<span class="nav-arrow"></span>'
						. '<span class="meta-nav" aria-hidden="true">' . esc_html__( 'Published in', 'wabi-sabi' ) . '</span> '
						. '<span class="screen-reader-text">' . esc_html__( 'Previous post:', 'wabi-sabi' ) . '</span> '
						. '<h5 class="post-title">%title</h5>'
						. '<span class="post_date">%date</span>',
			), 'image' ) );
			?>
		</div>
		<?php
	}

	// Comments
	do_action( 'wabi_sabi_action_before_comments' );
	comments_template();
	do_action( 'wabi_sabi_action_after_comments' );
}

get_footer();
