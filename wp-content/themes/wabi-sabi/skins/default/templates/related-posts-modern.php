<?php
/**
 * The template 'Style 1' to displaying related posts
 *
 * @package WABI SABI
 * @since WABI SABI 1.0
 */

$wabi_sabi_link        = get_permalink();
$wabi_sabi_post_format = get_post_format();
$wabi_sabi_post_format = empty( $wabi_sabi_post_format ) ? 'standard' : str_replace( 'post-format-', '', $wabi_sabi_post_format );
?><div id="post-<?php the_ID(); ?>" <?php post_class( 'related_item post_format_' . esc_attr( $wabi_sabi_post_format ) ); ?> data-post-id="<?php the_ID(); ?>">
	<?php
	wabi_sabi_show_post_featured(
		array(
			'thumb_size'    => apply_filters( 'wabi_sabi_filter_related_thumb_size', wabi_sabi_get_thumb_size( (int) wabi_sabi_get_theme_option( 'related_posts' ) == 1 ? 'huge' : 'big' ) ),
			'post_info'     => '<div class="post_header entry-header">'
									. '<div class="post_categories">' . wp_kses( wabi_sabi_get_post_categories( '' ), 'wabi_sabi_kses_content' ) . '</div>'
									. '<h6 class="post_title entry-title"><a href="' . esc_url( $wabi_sabi_link ) . '">'
										. wp_kses_data( '' == get_the_title() ? esc_html__( '- No title -', 'wabi-sabi' ) : get_the_title() )
									. '</a></h6>'
									. ( in_array( get_post_type(), array( 'post', 'attachment' ) )
											? '<div class="post_meta"><a href="' . esc_url( $wabi_sabi_link ) . '" class="post_meta_item post_date">' . wp_kses_data( wabi_sabi_get_date() ) . '</a></div>'
											: '' )
								. '</div>',
		)
	);
	?>
</div>
