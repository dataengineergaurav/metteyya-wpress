<?php
/**
 * The template to display Admin notices
 *
 * @package WABI SABI
 * @since WABI SABI 1.98.0
 */

$wabi_sabi_skins_url   = get_admin_url( null, 'admin.php?page=trx_addons_theme_panel#trx_addons_theme_panel_section_skins' );
$wabi_sabi_active_skin = wabi_sabi_skins_get_active_skin_name();
?>
<div class="wabi_sabi_admin_notice wabi_sabi_skins_notice notice notice-error">
	<?php
	// Theme image
	$wabi_sabi_theme_img = wabi_sabi_get_file_url( 'screenshot.jpg' );
	if ( '' != $wabi_sabi_theme_img ) {
		?>
		<div class="wabi_sabi_notice_image"><img src="<?php echo esc_url( $wabi_sabi_theme_img ); ?>" alt="<?php esc_attr_e( 'Theme screenshot', 'wabi-sabi' ); ?>"></div>
		<?php
	}

	// Title
	?>
	<h3 class="wabi_sabi_notice_title">
		<?php esc_html_e( 'Active skin is missing!', 'wabi-sabi' ); ?>
	</h3>
	<div class="wabi_sabi_notice_text">
		<p>
			<?php
			// Translators: Add a current skin name to the message
			echo wp_kses_data( sprintf( __( "Your active skin <b>'%s'</b> is missing. Usually this happens when the theme is updated directly through the server or FTP.", 'wabi-sabi' ), ucfirst( $wabi_sabi_active_skin ) ) );
			?>
		</p>
		<p>
			<?php
			echo wp_kses_data( __( "Please use only <b>'ThemeREX Updater v.1.6.0+'</b> plugin for your future updates.", 'wabi-sabi' ) );
			?>
		</p>
		<p>
			<?php
			echo wp_kses_data( __( "But no worries! You can re-download the skin via 'Skins Manager' ( Theme Panel - Theme Dashboard - Skins ).", 'wabi-sabi' ) );
			?>
		</p>
	</div>
	<?php

	// Buttons
	?>
	<div class="wabi_sabi_notice_buttons">
		<?php
		// Link to the theme dashboard page
		?>
		<a href="<?php echo esc_url( $wabi_sabi_skins_url ); ?>" class="button button-primary"><i class="dashicons dashicons-update"></i> 
			<?php
			// Translators: Add theme name
			esc_html_e( 'Go to Skins manager', 'wabi-sabi' );
			?>
		</a>
	</div>
</div>
