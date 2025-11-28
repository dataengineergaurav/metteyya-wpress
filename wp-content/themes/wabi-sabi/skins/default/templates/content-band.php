<?php
/**
 * 'Band' template to display the content
 *
 * Used for index/archive/search.
 *
 * @package WABI SABI
 * @since WABI SABI 1.71.0
 */

$wabi_sabi_template_args = get_query_var( 'wabi_sabi_template_args' );
if ( ! is_array( $wabi_sabi_template_args ) ) {
	$wabi_sabi_template_args = array(
								'type'    => 'band',
								'columns' => 1
								);
}

$wabi_sabi_columns       = 1;

$wabi_sabi_expanded      = ! wabi_sabi_sidebar_present() && wabi_sabi_get_theme_option( 'expand_content' ) == 'expand';

$wabi_sabi_post_format   = get_post_format();
$wabi_sabi_post_format   = empty( $wabi_sabi_post_format ) ? 'standard' : str_replace( 'post-format-', '', $wabi_sabi_post_format );

if ( is_array( $wabi_sabi_template_args ) ) {
	$wabi_sabi_columns    = empty( $wabi_sabi_template_args['columns'] ) ? 1 : max( 1, $wabi_sabi_template_args['columns'] );
	$wabi_sabi_blog_style = array( $wabi_sabi_template_args['type'], $wabi_sabi_columns );
	if ( ! empty( $wabi_sabi_template_args['slider'] ) ) {
		?><div class="slider-slide swiper-slide">
		<?php
	} elseif ( $wabi_sabi_columns > 1 ) {
	    $wabi_sabi_columns_class = wabi_sabi_get_column_class( 1, $wabi_sabi_columns, ! empty( $wabi_sabi_template_args['columns_tablet']) ? $wabi_sabi_template_args['columns_tablet'] : '', ! empty($wabi_sabi_template_args['columns_mobile']) ? $wabi_sabi_template_args['columns_mobile'] : '' );
				?><div class="<?php echo esc_attr( $wabi_sabi_columns_class ); ?>"><?php
	}
}
?>
<article id="post-<?php the_ID(); ?>" data-post-id="<?php the_ID(); ?>"
	<?php
	post_class( 'post_item post_item_container post_layout_band post_format_' . esc_attr( $wabi_sabi_post_format ) );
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
								: array_map( 'trim', explode( ',', $wabi_sabi_template_args['meta_parts'] ) )
								)
							: wabi_sabi_array_get_keys_by_value( wabi_sabi_get_theme_option( 'meta_parts' ) );
	wabi_sabi_show_post_featured( apply_filters( 'wabi_sabi_filter_args_featured',
		array(
			'no_links'   => ! empty( $wabi_sabi_template_args['no_links'] ),
			'hover'      => $wabi_sabi_hover,
			'meta_parts' => $wabi_sabi_components,
			'thumb_bg'   => true,
			'thumb_ratio'   => '1:1',
			'thumb_size' => ! empty( $wabi_sabi_template_args['thumb_size'] )
								? $wabi_sabi_template_args['thumb_size']
								: wabi_sabi_get_thumb_size( 
								in_array( $wabi_sabi_post_format, array( 'gallery', 'audio', 'video' ) )
									? ( strpos( wabi_sabi_get_theme_option( 'body_style' ), 'full' ) !== false
										? 'full'
										: ( $wabi_sabi_expanded 
											? 'big' 
											: 'medium-square'
											)
										)
									: 'masonry-big'
								)
		),
		'content-band',
		$wabi_sabi_template_args
	) );

	?><div class="post_content_wrap"><?php

		// Title and post meta
		$wabi_sabi_show_title = get_the_title() != '';
		$wabi_sabi_show_meta  = count( $wabi_sabi_components ) > 0 && ! in_array( $wabi_sabi_hover, array( 'border', 'pull', 'slide', 'fade', 'info' ) );
		if ( $wabi_sabi_show_title ) {
			?>
			<div class="post_header entry-header">
				<?php
				// Categories
				if ( apply_filters( 'wabi_sabi_filter_show_blog_categories', $wabi_sabi_show_meta && in_array( 'categories', $wabi_sabi_components ), array( 'categories' ), 'band' ) ) {
					do_action( 'wabi_sabi_action_before_post_category' );
					?>
					<div class="post_category">
						<?php
						wabi_sabi_show_post_meta( apply_filters(
															'wabi_sabi_filter_post_meta_args',
															array(
																'components' => 'categories',
																'seo'        => false,
																'echo'       => true,
																'cat_sep'    => false,
																),
															'hover_' . $wabi_sabi_hover, 1
															)
											);
						?>
					</div>
					<?php
					$wabi_sabi_components = wabi_sabi_array_delete_by_value( $wabi_sabi_components, 'categories' );
					do_action( 'wabi_sabi_action_after_post_category' );
				}
				// Post title
				if ( apply_filters( 'wabi_sabi_filter_show_blog_title', true, 'band' ) ) {
					do_action( 'wabi_sabi_action_before_post_title' );
					if ( empty( $wabi_sabi_template_args['no_links'] ) ) {
						the_title( sprintf( '<h4 class="post_title entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h4>' );
					} else {
						the_title( '<h4 class="post_title entry-title">', '</h4>' );
					}
					do_action( 'wabi_sabi_action_after_post_title' );
				}
				?>
			</div><!-- .post_header -->
			<?php
		}

		// Post content
		if ( ! isset( $wabi_sabi_template_args['excerpt_length'] ) && ! in_array( $wabi_sabi_post_format, array( 'gallery', 'audio', 'video' ) ) ) {
			$wabi_sabi_template_args['excerpt_length'] = 13;
		}
		if ( apply_filters( 'wabi_sabi_filter_show_blog_excerpt', empty( $wabi_sabi_template_args['hide_excerpt'] ) && wabi_sabi_get_theme_option( 'excerpt_length' ) > 0, 'band' ) ) {
			?>
			<div class="post_content entry-content">
				<?php
				// Post content area
				wabi_sabi_show_post_content( $wabi_sabi_template_args, '<div class="post_content_inner">', '</div>' );
				?>
			</div><!-- .entry-content -->
			<?php
		}
		// Post meta
		if ( apply_filters( 'wabi_sabi_filter_show_blog_meta', $wabi_sabi_show_meta, $wabi_sabi_components, 'band' ) ) {
			if ( count( $wabi_sabi_components ) > 0 ) {
				do_action( 'wabi_sabi_action_before_post_meta' );
				wabi_sabi_show_post_meta(
					apply_filters(
						'wabi_sabi_filter_post_meta_args', array(
							'components' => join( ',', $wabi_sabi_components ),
							'seo'        => false,
							'echo'       => true,
						), 'band', 1
					)
				);
				do_action( 'wabi_sabi_action_after_post_meta' );
			}
		}
		// More button
		if ( apply_filters( 'wabi_sabi_filter_show_blog_readmore', ! $wabi_sabi_show_title || ! empty( $wabi_sabi_template_args['more_button'] ), 'band' ) ) {
			if ( empty( $wabi_sabi_template_args['no_links'] ) ) {
				do_action( 'wabi_sabi_action_before_post_readmore' );
				wabi_sabi_show_post_more_link( $wabi_sabi_template_args, '<div class="more-wrap">', '</div>' );
				do_action( 'wabi_sabi_action_after_post_readmore' );
			}
		}
		?>
	</div>
</article>
<?php

if ( is_array( $wabi_sabi_template_args ) ) {
	if ( ! empty( $wabi_sabi_template_args['slider'] ) || $wabi_sabi_columns > 1 ) {
		?>
		</div>
		<?php
	}
}