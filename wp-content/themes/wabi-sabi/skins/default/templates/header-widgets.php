<?php
/**
 * The template to display the widgets area in the header
 *
 * @package WABI SABI
 * @since WABI SABI 1.0
 */

// Header sidebar
$wabi_sabi_header_name    = wabi_sabi_get_theme_option( 'header_widgets' );
$wabi_sabi_header_present = ! wabi_sabi_is_off( $wabi_sabi_header_name ) && is_active_sidebar( $wabi_sabi_header_name );
if ( $wabi_sabi_header_present ) {
	wabi_sabi_storage_set( 'current_sidebar', 'header' );
	$wabi_sabi_header_wide = wabi_sabi_get_theme_option( 'header_wide' );
	ob_start();
	if ( is_active_sidebar( $wabi_sabi_header_name ) ) {
		dynamic_sidebar( $wabi_sabi_header_name );
	}
	$wabi_sabi_widgets_output = ob_get_contents();
	ob_end_clean();
	if ( ! empty( $wabi_sabi_widgets_output ) ) {
		$wabi_sabi_widgets_output = preg_replace( "/<\/aside>[\r\n\s]*<aside/", '</aside><aside', $wabi_sabi_widgets_output );
		$wabi_sabi_need_columns   = strpos( $wabi_sabi_widgets_output, 'columns_wrap' ) === false;
		if ( $wabi_sabi_need_columns ) {
			$wabi_sabi_columns = max( 0, (int) wabi_sabi_get_theme_option( 'header_columns' ) );
			if ( 0 == $wabi_sabi_columns ) {
				$wabi_sabi_columns = min( 6, max( 1, wabi_sabi_tags_count( $wabi_sabi_widgets_output, 'aside' ) ) );
			}
			if ( $wabi_sabi_columns > 1 ) {
				$wabi_sabi_widgets_output = preg_replace( '/<aside([^>]*)class="widget/', '<aside$1class="column-1_' . esc_attr( $wabi_sabi_columns ) . ' widget', $wabi_sabi_widgets_output );
			} else {
				$wabi_sabi_need_columns = false;
			}
		}
		?>
		<div class="header_widgets_wrap widget_area<?php echo ! empty( $wabi_sabi_header_wide ) ? ' header_fullwidth' : ' header_boxed'; ?>">
			<?php do_action( 'wabi_sabi_action_before_sidebar_wrap', 'header' ); ?>
			<div class="header_widgets_inner widget_area_inner">
				<?php
				if ( ! $wabi_sabi_header_wide ) {
					?>
					<div class="content_wrap">
					<?php
				}
				if ( $wabi_sabi_need_columns ) {
					?>
					<div class="columns_wrap">
					<?php
				}
				do_action( 'wabi_sabi_action_before_sidebar', 'header' );
				wabi_sabi_show_layout( $wabi_sabi_widgets_output );
				do_action( 'wabi_sabi_action_after_sidebar', 'header' );
				if ( $wabi_sabi_need_columns ) {
					?>
					</div>	<!-- /.columns_wrap -->
					<?php
				}
				if ( ! $wabi_sabi_header_wide ) {
					?>
					</div>	<!-- /.content_wrap -->
					<?php
				}
				?>
			</div>	<!-- /.header_widgets_inner -->
			<?php do_action( 'wabi_sabi_action_after_sidebar_wrap', 'header' ); ?>
		</div>	<!-- /.header_widgets_wrap -->
		<?php
	}
}
