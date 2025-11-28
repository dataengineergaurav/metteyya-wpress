<?php
/**
 * The Sidebar containing the main widget areas.
 *
 * @package WABI SABI
 * @since WABI SABI 1.0
 */

if ( wabi_sabi_sidebar_present() ) {
	
	$wabi_sabi_sidebar_type = wabi_sabi_get_theme_option( 'sidebar_type' );
	if ( 'custom' == $wabi_sabi_sidebar_type && ! wabi_sabi_is_layouts_available() ) {
		$wabi_sabi_sidebar_type = 'default';
	}
	
	// Catch output to the buffer
	ob_start();
	if ( 'default' == $wabi_sabi_sidebar_type ) {
		// Default sidebar with widgets
		$wabi_sabi_sidebar_name = wabi_sabi_get_theme_option( 'sidebar_widgets' );
		wabi_sabi_storage_set( 'current_sidebar', 'sidebar' );
		if ( is_active_sidebar( $wabi_sabi_sidebar_name ) ) {
			dynamic_sidebar( $wabi_sabi_sidebar_name );
		}
	} else {
		// Custom sidebar from Layouts Builder
		$wabi_sabi_sidebar_id = wabi_sabi_get_custom_sidebar_id();
		do_action( 'wabi_sabi_action_show_layout', $wabi_sabi_sidebar_id );
	}
	$wabi_sabi_out = trim( ob_get_contents() );
	ob_end_clean();
	
	// If any html is present - display it
	if ( ! empty( $wabi_sabi_out ) ) {
		$wabi_sabi_sidebar_position    = wabi_sabi_get_theme_option( 'sidebar_position' );
		$wabi_sabi_sidebar_position_ss = wabi_sabi_get_theme_option( 'sidebar_position_ss', 'below' );
		?>
		<div class="sidebar widget_area
			<?php
			echo ' ' . esc_attr( $wabi_sabi_sidebar_position );
			echo ' sidebar_' . esc_attr( $wabi_sabi_sidebar_position_ss );
			echo ' sidebar_' . esc_attr( $wabi_sabi_sidebar_type );

			$wabi_sabi_sidebar_scheme = apply_filters( 'wabi_sabi_filter_sidebar_scheme', wabi_sabi_get_theme_option( 'sidebar_scheme', 'inherit' ) );
			if ( ! empty( $wabi_sabi_sidebar_scheme ) && ! wabi_sabi_is_inherit( $wabi_sabi_sidebar_scheme ) && 'custom' != $wabi_sabi_sidebar_type ) {
				echo ' scheme_' . esc_attr( $wabi_sabi_sidebar_scheme );
			}
			?>
		" role="complementary">
			<?php

			// Skip link anchor to fast access to the sidebar from keyboard
			?>
			<span id="sidebar_skip_link_anchor" class="wabi_sabi_skip_link_anchor"></span>
			<?php

			do_action( 'wabi_sabi_action_before_sidebar_wrap', 'sidebar' );

			// Button to show/hide sidebar on mobile
			if ( in_array( $wabi_sabi_sidebar_position_ss, array( 'above', 'float' ) ) ) {
				$wabi_sabi_title = apply_filters( 'wabi_sabi_filter_sidebar_control_title', 'float' == $wabi_sabi_sidebar_position_ss ? esc_html__( 'Show Sidebar', 'wabi-sabi' ) : '' );
				$wabi_sabi_text  = apply_filters( 'wabi_sabi_filter_sidebar_control_text', 'above' == $wabi_sabi_sidebar_position_ss ? esc_html__( 'Show Sidebar', 'wabi-sabi' ) : '' );
				?>
				<a href="#" role="button" class="sidebar_control" title="<?php echo esc_attr( $wabi_sabi_title ); ?>"><?php echo esc_html( $wabi_sabi_text ); ?></a>
				<?php
			}
			?>
			<div class="sidebar_inner">
				<?php
				do_action( 'wabi_sabi_action_before_sidebar', 'sidebar' );
				wabi_sabi_show_layout( preg_replace( "/<\/aside>[\r\n\s]*<aside/", '</aside><aside', $wabi_sabi_out ) );
				do_action( 'wabi_sabi_action_after_sidebar', 'sidebar' );
				?>
			</div>
			<?php

			do_action( 'wabi_sabi_action_after_sidebar_wrap', 'sidebar' );

			?>
		</div>
		<div class="clearfix"></div>
		<?php
	}
}
