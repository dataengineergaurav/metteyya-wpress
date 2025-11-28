<?php
/**
 * The custom template to display the content
 *
 * Used for index/archive/search.
 *
 * @package WABI SABI
 * @since WABI SABI 1.0.50
 */

$wabi_sabi_template_args = get_query_var( 'wabi_sabi_template_args' );
if ( is_array( $wabi_sabi_template_args ) ) {
	$wabi_sabi_columns    = empty( $wabi_sabi_template_args['columns'] ) ? 2 : max( 1, $wabi_sabi_template_args['columns'] );
	$wabi_sabi_blog_style = array( $wabi_sabi_template_args['type'], $wabi_sabi_columns );
} else {
	$wabi_sabi_template_args = array();
	$wabi_sabi_blog_style = explode( '_', wabi_sabi_get_theme_option( 'blog_style' ) );
	$wabi_sabi_columns    = empty( $wabi_sabi_blog_style[1] ) ? 2 : max( 1, $wabi_sabi_blog_style[1] );
}
$wabi_sabi_blog_id       = wabi_sabi_get_custom_blog_id( join( '_', $wabi_sabi_blog_style ) );
$wabi_sabi_blog_style[0] = str_replace( 'blog-custom-', '', $wabi_sabi_blog_style[0] );
$wabi_sabi_expanded      = ! wabi_sabi_sidebar_present() && wabi_sabi_get_theme_option( 'expand_content' ) == 'expand';
$wabi_sabi_components    = ! empty( $wabi_sabi_template_args['meta_parts'] )
							? ( is_array( $wabi_sabi_template_args['meta_parts'] )
								? join( ',', $wabi_sabi_template_args['meta_parts'] )
								: $wabi_sabi_template_args['meta_parts']
								)
							: wabi_sabi_array_get_keys_by_value( wabi_sabi_get_theme_option( 'meta_parts' ) );
$wabi_sabi_post_format   = get_post_format();
$wabi_sabi_post_format   = empty( $wabi_sabi_post_format ) ? 'standard' : str_replace( 'post-format-', '', $wabi_sabi_post_format );

$wabi_sabi_blog_meta     = wabi_sabi_get_custom_layout_meta( $wabi_sabi_blog_id );
$wabi_sabi_custom_style  = ! empty( $wabi_sabi_blog_meta['scripts_required'] ) ? $wabi_sabi_blog_meta['scripts_required'] : 'none';

if ( ! empty( $wabi_sabi_template_args['slider'] ) || $wabi_sabi_columns > 1 || ! wabi_sabi_is_off( $wabi_sabi_custom_style ) ) {
	?><div class="
		<?php
		if ( ! empty( $wabi_sabi_template_args['slider'] ) ) {
			echo 'slider-slide swiper-slide';
		} else {
			echo esc_attr( ( wabi_sabi_is_off( $wabi_sabi_custom_style ) ? 'column' : sprintf( '%1$s_item %1$s_item', $wabi_sabi_custom_style ) ) . "-1_{$wabi_sabi_columns}" );
		}
		?>
	">
	<?php
}
?>
<article id="post-<?php the_ID(); ?>" data-post-id="<?php the_ID(); ?>"
	<?php
	post_class(
			'post_item post_item_container post_format_' . esc_attr( $wabi_sabi_post_format )
					. ' post_layout_custom post_layout_custom_' . esc_attr( $wabi_sabi_columns )
					. ' post_layout_' . esc_attr( $wabi_sabi_blog_style[0] )
					. ' post_layout_' . esc_attr( $wabi_sabi_blog_style[0] ) . '_' . esc_attr( $wabi_sabi_columns )
					. ( ! wabi_sabi_is_off( $wabi_sabi_custom_style )
						? ' post_layout_' . esc_attr( $wabi_sabi_custom_style )
							. ' post_layout_' . esc_attr( $wabi_sabi_custom_style ) . '_' . esc_attr( $wabi_sabi_columns )
						: ''
						)
		);
	wabi_sabi_add_blog_animation( $wabi_sabi_template_args );
	?>
>
	<?php
	// Sticky label
	if ( is_sticky() && ! is_paged() ) {
		?>
		<span class="post_label label_sticky"></span>
		<?php
	}
	// Custom layout
	do_action( 'wabi_sabi_action_show_layout', $wabi_sabi_blog_id, get_the_ID() );
	?>
</article><?php
if ( ! empty( $wabi_sabi_template_args['slider'] ) || $wabi_sabi_columns > 1 || ! wabi_sabi_is_off( $wabi_sabi_custom_style ) ) {
	?></div><?php
	// Need opening PHP-tag above just after </div>, because <div> is a inline-block element (used as column)!
}
