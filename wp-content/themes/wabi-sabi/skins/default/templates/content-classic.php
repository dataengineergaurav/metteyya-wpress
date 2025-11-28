<?php
/**
 * The Classic template to display the content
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
$wabi_sabi_expanded   = ! wabi_sabi_sidebar_present() && wabi_sabi_get_theme_option( 'expand_content' ) == 'expand';

$wabi_sabi_post_format = get_post_format();
$wabi_sabi_post_format = empty( $wabi_sabi_post_format ) ? 'standard' : str_replace( 'post-format-', '', $wabi_sabi_post_format );

?><div class="<?php
	if ( ! empty( $wabi_sabi_template_args['slider'] ) ) {
		echo ' slider-slide swiper-slide';
	} else {
		echo ( wabi_sabi_is_blog_style_use_masonry( $wabi_sabi_blog_style[0] ) ? 'masonry_item masonry_item-1_' . esc_attr( $wabi_sabi_columns ) : esc_attr( $wabi_sabi_columns_class ) );
	}
?>"><article id="post-<?php the_ID(); ?>" data-post-id="<?php the_ID(); ?>"
	<?php
	post_class(
		'post_item post_item_container post_format_' . esc_attr( $wabi_sabi_post_format )
				. ' post_layout_classic post_layout_classic_' . esc_attr( $wabi_sabi_columns )
				. ' post_layout_' . esc_attr( $wabi_sabi_blog_style[0] )
				. ' post_layout_' . esc_attr( $wabi_sabi_blog_style[0] ) . '_' . esc_attr( $wabi_sabi_columns )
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

	// Featured image
	$wabi_sabi_hover      = ! empty( $wabi_sabi_template_args['hover'] ) && ! wabi_sabi_is_inherit( $wabi_sabi_template_args['hover'] )
							? $wabi_sabi_template_args['hover']
							: wabi_sabi_get_theme_option( 'image_hover' );

	$wabi_sabi_components = ! empty( $wabi_sabi_template_args['meta_parts'] )
							? ( is_array( $wabi_sabi_template_args['meta_parts'] )
								? $wabi_sabi_template_args['meta_parts']
								: explode( ',', $wabi_sabi_template_args['meta_parts'] )
								)
							: wabi_sabi_array_get_keys_by_value( wabi_sabi_get_theme_option( 'meta_parts' ) );

	wabi_sabi_show_post_featured( apply_filters( 'wabi_sabi_filter_args_featured',
		array(
			'thumb_size' => ! empty( $wabi_sabi_template_args['thumb_size'] )
				? $wabi_sabi_template_args['thumb_size']
				: wabi_sabi_get_thumb_size(
					'classic' == $wabi_sabi_blog_style[0]
						? ( strpos( wabi_sabi_get_theme_option( 'body_style' ), 'full' ) !== false
								? ( $wabi_sabi_columns > 2 ? 'big' : 'huge' )
								: ( $wabi_sabi_columns > 2
									? ( $wabi_sabi_expanded ? 'square' : 'square' )
									: ($wabi_sabi_columns > 1 ? 'square' : ( $wabi_sabi_expanded ? 'huge' : 'big' ))
									)
							)
						: ( strpos( wabi_sabi_get_theme_option( 'body_style' ), 'full' ) !== false
								? ( $wabi_sabi_columns > 2 ? 'masonry-big' : 'full' )
								: ($wabi_sabi_columns === 1 ? ( $wabi_sabi_expanded ? 'huge' : 'big' ) : ( $wabi_sabi_columns <= 2 && $wabi_sabi_expanded ? 'masonry-big' : 'masonry' ))
							)
			),
			'hover'      => $wabi_sabi_hover,
			'meta_parts' => $wabi_sabi_components,
			'no_links'   => ! empty( $wabi_sabi_template_args['no_links'] ),
        ),
        'content-classic',
        $wabi_sabi_template_args
    ) );

	// Title and post meta
	$wabi_sabi_show_title = get_the_title() != '';
	$wabi_sabi_show_meta  = count( $wabi_sabi_components ) > 0 && ! in_array( $wabi_sabi_hover, array( 'border', 'pull', 'slide', 'fade', 'info' ) );

	if ( $wabi_sabi_show_title ) {
		?>
		<div class="post_header entry-header">
			<?php

			// Post meta
			if ( apply_filters( 'wabi_sabi_filter_show_blog_meta', $wabi_sabi_show_meta, $wabi_sabi_components, 'classic' ) ) {
				if ( count( $wabi_sabi_components ) > 0 ) {
					do_action( 'wabi_sabi_action_before_post_meta' );
					wabi_sabi_show_post_meta(
						apply_filters(
							'wabi_sabi_filter_post_meta_args', array(
							'components' => join( ',', $wabi_sabi_components ),
							'seo'        => false,
							'echo'       => true,
						), $wabi_sabi_blog_style[0], $wabi_sabi_columns
						)
					);
					do_action( 'wabi_sabi_action_after_post_meta' );
				}
			}

			// Post title
			if ( apply_filters( 'wabi_sabi_filter_show_blog_title', true, 'classic' ) ) {
				do_action( 'wabi_sabi_action_before_post_title' );
				if ( empty( $wabi_sabi_template_args['no_links'] ) ) {
					the_title( sprintf( '<h4 class="post_title entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h4>' );
				} else {
					the_title( '<h4 class="post_title entry-title">', '</h4>' );
				}
				do_action( 'wabi_sabi_action_after_post_title' );
			}

			if( !in_array( $wabi_sabi_post_format, array( 'quote', 'aside', 'link', 'status' ) ) ) {
				// More button
				if ( apply_filters( 'wabi_sabi_filter_show_blog_readmore', ! $wabi_sabi_show_title || ! empty( $wabi_sabi_template_args['more_button'] ), 'classic' ) ) {
					if ( empty( $wabi_sabi_template_args['no_links'] ) ) {
						do_action( 'wabi_sabi_action_before_post_readmore' );
						wabi_sabi_show_post_more_link( $wabi_sabi_template_args, '<div class="more-wrap">', '</div>' );
						do_action( 'wabi_sabi_action_after_post_readmore' );
					}
				}
			}
			?>
		</div><!-- .entry-header -->
		<?php
	}

	// Post content
	if( in_array( $wabi_sabi_post_format, array( 'quote', 'aside', 'link', 'status' ) ) ) {
		ob_start();
		if (apply_filters('wabi_sabi_filter_show_blog_excerpt', empty($wabi_sabi_template_args['hide_excerpt']) && wabi_sabi_get_theme_option('excerpt_length') > 0, 'classic')) {
			wabi_sabi_show_post_content($wabi_sabi_template_args, '<div class="post_content_inner">', '</div>');
		}
		// More button
		if(! empty( $wabi_sabi_template_args['more_button'] )) {
			if ( empty( $wabi_sabi_template_args['no_links'] ) ) {
				do_action( 'wabi_sabi_action_before_post_readmore' );
				wabi_sabi_show_post_more_link( $wabi_sabi_template_args, '<div class="more-wrap">', '</div>' );
				do_action( 'wabi_sabi_action_after_post_readmore' );
			}
		}
		$wabi_sabi_content = ob_get_contents();
		ob_end_clean();
		wabi_sabi_show_layout($wabi_sabi_content, '<div class="post_content entry-content">', '</div><!-- .entry-content -->');
	}
	?>

</article></div><?php
// Need opening PHP-tag above, because <div> is a inline-block element (used as column)!
