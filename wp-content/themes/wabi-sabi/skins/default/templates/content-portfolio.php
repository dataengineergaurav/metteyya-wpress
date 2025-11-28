<?php
/**
 * The Portfolio template to display the content
 *
 * Used for index/archive/search.
 *
 * @package WABI SABI
 * @since WABI SABI 1.0
 */

$wabi_sabi_template_args = get_query_var( 'wabi_sabi_template_args' );
if ( is_array( $wabi_sabi_template_args ) ) {
	$wabi_sabi_columns    = empty( $wabi_sabi_template_args['columns'] ) ? 2 : max( 1, $wabi_sabi_template_args['columns'] );
	$wabi_sabi_blog_style = array( $wabi_sabi_template_args['type'], $wabi_sabi_columns );
    $wabi_sabi_columns_class = wabi_sabi_get_column_class( 1, $wabi_sabi_columns, ! empty( $wabi_sabi_template_args['columns_tablet']) ? $wabi_sabi_template_args['columns_tablet'] : '', ! empty($wabi_sabi_template_args['columns_mobile']) ? $wabi_sabi_template_args['columns_mobile'] : '' );
} else {
	$wabi_sabi_template_args = array();
	$wabi_sabi_blog_style = explode( '_', wabi_sabi_get_theme_option( 'blog_style' ) );
	$wabi_sabi_columns    = empty( $wabi_sabi_blog_style[1] ) ? 2 : max( 1, $wabi_sabi_blog_style[1] );
    $wabi_sabi_columns_class = wabi_sabi_get_column_class( 1, $wabi_sabi_columns );
}

$wabi_sabi_post_format = get_post_format();
$wabi_sabi_post_format = empty( $wabi_sabi_post_format ) ? 'standard' : str_replace( 'post-format-', '', $wabi_sabi_post_format );

?><div class="
<?php
if ( ! empty( $wabi_sabi_template_args['slider'] ) ) {
	echo ' slider-slide swiper-slide';
} else {
	echo ( wabi_sabi_is_blog_style_use_masonry( $wabi_sabi_blog_style[0] ) ? 'masonry_item masonry_item-1_' . esc_attr( $wabi_sabi_columns ) : esc_attr( $wabi_sabi_columns_class ));
}
?>
"><article id="post-<?php the_ID(); ?>" 
	<?php
	post_class(
		'post_item post_item_container post_format_' . esc_attr( $wabi_sabi_post_format )
		. ' post_layout_portfolio'
		. ' post_layout_portfolio_' . esc_attr( $wabi_sabi_columns )
		. ( 'portfolio' != $wabi_sabi_blog_style[0] ? ' ' . esc_attr( $wabi_sabi_blog_style[0] )  . '_' . esc_attr( $wabi_sabi_columns ) : '' )
	);
	wabi_sabi_add_blog_animation( $wabi_sabi_template_args );
	?>
>
<?php

	// Sticky label
	if ( is_sticky() && ! is_paged() ) {
		?><span class="post_label label_sticky"></span><?php
	}

	$wabi_sabi_hover   = ! empty( $wabi_sabi_template_args['hover'] ) && ! wabi_sabi_is_inherit( $wabi_sabi_template_args['hover'] )
								? $wabi_sabi_template_args['hover']
								: wabi_sabi_get_theme_option( 'image_hover' );

	if ( 'dots' == $wabi_sabi_hover ) {
		$wabi_sabi_post_link = empty( $wabi_sabi_template_args['no_links'] )
								? ( ! empty( $wabi_sabi_template_args['link'] )
									? $wabi_sabi_template_args['link']
									: get_permalink()
									)
								: '';
		$wabi_sabi_target    = ! empty( $wabi_sabi_post_link ) && wabi_sabi_is_external_url( $wabi_sabi_post_link ) && function_exists( 'wabi_sabi_external_links_target' )
								? wabi_sabi_external_links_target()
								: '';
	}
	
	// Meta parts
	$wabi_sabi_components = ! empty( $wabi_sabi_template_args['meta_parts'] )
							? ( is_array( $wabi_sabi_template_args['meta_parts'] )
								? $wabi_sabi_template_args['meta_parts']
								: explode( ',', $wabi_sabi_template_args['meta_parts'] )
								)
							: wabi_sabi_array_get_keys_by_value( wabi_sabi_get_theme_option( 'meta_parts' ) );

	// Featured image
	wabi_sabi_show_post_featured( apply_filters( 'wabi_sabi_filter_args_featured', 
        array(
			'hover'         => $wabi_sabi_hover,
			'no_links'      => ! empty( $wabi_sabi_template_args['no_links'] ),
			'thumb_size'    => ! empty( $wabi_sabi_template_args['thumb_size'] )
								? $wabi_sabi_template_args['thumb_size']
								: wabi_sabi_get_thumb_size(
									wabi_sabi_is_blog_style_use_masonry( $wabi_sabi_blog_style[0] )
										? (	strpos( wabi_sabi_get_theme_option( 'body_style' ), 'full' ) !== false || $wabi_sabi_columns < 3
											? 'masonry-big'
											: 'masonry'
											)
										: (	strpos( wabi_sabi_get_theme_option( 'body_style' ), 'full' ) !== false || $wabi_sabi_columns < 3
											? 'square'
											: 'square'
											)
								),
			'thumb_bg' => wabi_sabi_is_blog_style_use_masonry( $wabi_sabi_blog_style[0] ) ? false : true,
			'show_no_image' => true,
			'meta_parts'    => $wabi_sabi_components,
			'class'         => 'dots' == $wabi_sabi_hover ? 'hover_with_info' : '',
			'post_info'     => 'dots' == $wabi_sabi_hover
										? '<div class="post_info"><h5 class="post_title">'
											. ( ! empty( $wabi_sabi_post_link )
												? '<a href="' . esc_url( $wabi_sabi_post_link ) . '"' . ( ! empty( $target ) ? $target : '' ) . '>'
												: ''
												)
												. esc_html( get_the_title() ) 
											. ( ! empty( $wabi_sabi_post_link )
												? '</a>'
												: ''
												)
											. '</h5></div>'
										: '',
            'thumb_ratio'   => 'info' == $wabi_sabi_hover ?  '100:102' : '',
        ),
        'content-portfolio',
        $wabi_sabi_template_args
    ) );
	?>
</article></div><?php
// Need opening PHP-tag above, because <article> is a inline-block element (used as column)!