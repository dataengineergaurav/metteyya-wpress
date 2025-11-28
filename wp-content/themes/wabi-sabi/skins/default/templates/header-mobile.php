<?php
/**
 * The template to show mobile header (used only header_style == 'default')
 *
 * @package WABI SABI
 * @since WABI SABI 1.0.39
 */

// Additional info
if ( wabi_sabi_is_off( wabi_sabi_get_theme_option( 'header_mobile_hide_info' ) ) ) {
	$wabi_sabi_info = wabi_sabi_get_theme_option( 'header_mobile_additional_info' );
	if ( '' != $wabi_sabi_info ) {
		?><div class="top_panel_mobile_info sc_layouts_row sc_layouts_row_type_compact sc_layouts_row_delimiter sc_layouts_hide_on_large sc_layouts_hide_on_desktop sc_layouts_hide_on_notebook sc_layouts_hide_on_tablet">
			<div class="content_wrap">
				<div class="columns_wrap">
					<div class="sc_layouts_column sc_layouts_column_align_center sc_layouts_column_icons_position_left column-1_1"><div class="sc_layouts_item">
						<?php
						wabi_sabi_show_layout( $wabi_sabi_info );
						?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

// Logo, menu and buttons
?>
<div class="top_panel_mobile_navi sc_layouts_row sc_layouts_row_type_compact sc_layouts_row_delimiter sc_layouts_row_fixed sc_layouts_row_fixed_always sc_layouts_hide_on_large sc_layouts_hide_on_desktop sc_layouts_hide_on_notebook sc_layouts_hide_on_tablet">
	<div class="content_wrap">
		<div class="columns_wrap columns_fluid">
			<div class="sc_layouts_column sc_layouts_column_align_left sc_layouts_column_icons_position_left sc_layouts_column_fluid column-1_3">
				<?php
				// Logo
				if ( wabi_sabi_is_off( wabi_sabi_get_theme_option( 'header_mobile_hide_logo' ) ) ) {
					?>
					<div class="sc_layouts_item">
						<?php
						set_query_var( 'wabi_sabi_logo_args', array( 'type' => 'mobile_header' ) );
						get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/header-logo' ) );
						set_query_var( 'wabi_sabi_logo_args', array() );
						?>
					</div>
					<?php
				}
				?>
			</div><div class="sc_layouts_column sc_layouts_column_align_right sc_layouts_column_icons_position_left sc_layouts_column_fluid  column-2_3">
				<?php
				if ( wabi_sabi_exists_trx_addons() ) {
					// Display login/logout
					if ( wabi_sabi_is_off( wabi_sabi_get_theme_option( 'header_mobile_hide_login' ) ) ) {
						ob_start();
						do_action(
							'wabi_sabi_action_login', array(
								'text_login'  => false,
								'text_logout' => false,
							)
						);
						$wabi_sabi_action_output = ob_get_contents();
						ob_end_clean();
						if ( ! empty( $wabi_sabi_action_output ) ) {
							?>
								<div class="sc_layouts_item sc_layouts_menu sc_layouts_menu_default">
										<?php
										wabi_sabi_show_layout( $wabi_sabi_action_output );
										?>
								</div>
										<?php
						}
					}
					// Display cart button
					if ( wabi_sabi_is_off( wabi_sabi_get_theme_option( 'header_mobile_hide_cart' ) ) ) {
						ob_start();
						do_action( 'wabi_sabi_action_cart' );
						$wabi_sabi_action_output = ob_get_contents();
						ob_end_clean();
						if ( ! empty( $wabi_sabi_action_output ) ) {
							?>
								<div class="sc_layouts_item">
								<?php
								wabi_sabi_show_layout( $wabi_sabi_action_output );
								?>
								</div>
								<?php
						}
					}
					// Display search field
					if ( wabi_sabi_is_off( wabi_sabi_get_theme_option( 'header_mobile_hide_search' ) ) ) {
						ob_start();
						do_action(
							'wabi_sabi_action_search',
							array(
								'style' => 'fullscreen',
								'class' => 'header_mobile_search',
								'ajax'  => false
							)
						);
						$wabi_sabi_action_output = ob_get_contents();
						ob_end_clean();
						if ( ! empty( $wabi_sabi_action_output ) ) {
							?>
								<div class="sc_layouts_item">
								<?php
								wabi_sabi_show_layout( $wabi_sabi_action_output );
								?>
								</div>
								<?php
						}
					}
				}

				// Mobile menu button
				?>
				<div class="sc_layouts_item">
					<div class="sc_layouts_iconed_text sc_layouts_menu_mobile_button">
						<a class="sc_layouts_item_link sc_layouts_iconed_text_link" href="#" role="button">
							<span class="sc_layouts_item_icon sc_layouts_iconed_text_icon trx_addons_icon-menu"></span>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
