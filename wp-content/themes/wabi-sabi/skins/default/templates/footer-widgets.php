<?php
/**
 * The template to display the widgets area in the footer
 *
 * @package WABI SABI
 * @since WABI SABI 1.0.10
 */

// Footer sidebar
$wabi_sabi_footer_name    = wabi_sabi_get_theme_option( 'footer_widgets' );
$wabi_sabi_footer_present = ! wabi_sabi_is_off( $wabi_sabi_footer_name ) && is_active_sidebar( $wabi_sabi_footer_name );
if ( $wabi_sabi_footer_present ) {
	wabi_sabi_storage_set( 'current_sidebar', 'footer' );
	$wabi_sabi_footer_wide = wabi_sabi_get_theme_option( 'footer_wide' );
	ob_start();
	if ( is_active_sidebar( $wabi_sabi_footer_name ) ) {
		dynamic_sidebar( $wabi_sabi_footer_name );
	}
	$wabi_sabi_out = trim( ob_get_contents() );
	ob_end_clean();
	if ( ! empty( $wabi_sabi_out ) ) {
		$wabi_sabi_out          = preg_replace( "/<\\/aside>[\r\n\s]*<aside/", '</aside><aside', $wabi_sabi_out );
		$wabi_sabi_need_columns = true;   //or check: strpos($wabi_sabi_out, 'columns_wrap')===false;
		if ( $wabi_sabi_need_columns ) {
			$wabi_sabi_columns = max( 0, (int) wabi_sabi_get_theme_option( 'footer_columns' ) );			
			if ( 0 == $wabi_sabi_columns ) {
				$wabi_sabi_columns = min( 4, max( 1, wabi_sabi_tags_count( $wabi_sabi_out, 'aside' ) ) );
			}
			if ( $wabi_sabi_columns > 1 ) {
				$wabi_sabi_out = preg_replace( '/<aside([^>]*)class="widget/', '<aside$1class="column-1_' . esc_attr( $wabi_sabi_columns ) . ' widget', $wabi_sabi_out );
			} else {
				$wabi_sabi_need_columns = false;
			}
		}
		?>
		<div class="footer_widgets_wrap widget_area<?php echo ! empty( $wabi_sabi_footer_wide ) ? ' footer_fullwidth' : ''; ?> sc_layouts_row sc_layouts_row_type_normal">
			<?php do_action( 'wabi_sabi_action_before_sidebar_wrap', 'footer' ); ?>
			<div class="footer_widgets_inner widget_area_inner">
				<?php
				if ( ! $wabi_sabi_footer_wide ) {
					?>
					<div class="content_wrap">
					<?php
				}
				if ( $wabi_sabi_need_columns ) {
					?>
					<div class="columns_wrap">
					<?php
				}
				do_action( 'wabi_sabi_action_before_sidebar', 'footer' );
				wabi_sabi_show_layout( $wabi_sabi_out );
				do_action( 'wabi_sabi_action_after_sidebar', 'footer' );
				if ( $wabi_sabi_need_columns ) {
					?>
					</div><!-- /.columns_wrap -->
					<?php
				}
				if ( ! $wabi_sabi_footer_wide ) {
					?>
					</div><!-- /.content_wrap -->
					<?php
				}
				?>
			</div><!-- /.footer_widgets_inner -->
			<?php do_action( 'wabi_sabi_action_after_sidebar_wrap', 'footer' ); ?>
		</div><!-- /.footer_widgets_wrap -->
		<?php
	}
}
