<?php
/**
 * The template 'Style 2' to displaying related posts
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
			'thumb_ratio'   => '300:223',
			'thumb_size'    => apply_filters( 'wabi_sabi_filter_related_thumb_size', wabi_sabi_get_thumb_size( (int) wabi_sabi_get_theme_option( 'related_posts' ) == 1 ? 'huge' : 'square' ) ),
		)
	);
	?>
	<div class="post_header entry-header">
		<?php
		if ( in_array( get_post_type(), array( 'post', 'attachment' ) ) ) {

			wabi_sabi_show_post_meta(
				array(
					'components' => 'categories',
					'class'      => 'post_meta_categories',
				)
			);

		}
		?>
		<h6 class="post_title entry-title"><a href="<?php echo esc_url( $wabi_sabi_link ); ?>"><?php
			if ( '' == get_the_title() ) {
				esc_html_e( '- No title -', 'wabi-sabi' );
			} else {
				the_title();
			}
		?></a></h6>
	</div>
</div>
