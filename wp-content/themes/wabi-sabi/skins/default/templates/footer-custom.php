<?php
/**
 * The template to display default site footer
 *
 * @package WABI SABI
 * @since WABI SABI 1.0.10
 */

$wabi_sabi_footer_id = wabi_sabi_get_custom_footer_id();
$wabi_sabi_footer_meta = get_post_meta( $wabi_sabi_footer_id, 'trx_addons_options', true );
if ( ! empty( $wabi_sabi_footer_meta['margin'] ) ) {
	wabi_sabi_add_inline_css( sprintf( '.page_content_wrap{padding-bottom:%s}', esc_attr( wabi_sabi_prepare_css_value( $wabi_sabi_footer_meta['margin'] ) ) ) );
}
?>
<footer class="footer_wrap footer_custom footer_custom_<?php echo esc_attr( $wabi_sabi_footer_id ); ?> footer_custom_<?php echo esc_attr( sanitize_title( get_the_title( $wabi_sabi_footer_id ) ) ); ?>
						<?php
						$wabi_sabi_footer_scheme = wabi_sabi_get_theme_option( 'footer_scheme' );
						if ( ! empty( $wabi_sabi_footer_scheme ) && ! wabi_sabi_is_inherit( $wabi_sabi_footer_scheme  ) ) {
							echo ' scheme_' . esc_attr( $wabi_sabi_footer_scheme );
						}
						?>
						">
	<?php
	// Custom footer's layout
	do_action( 'wabi_sabi_action_show_layout', $wabi_sabi_footer_id );
	?>
</footer><!-- /.footer_wrap -->
