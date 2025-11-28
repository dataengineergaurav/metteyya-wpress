<?php
/**
 * The template to display Admin notices
 *
 * @package WABI SABI
 * @since WABI SABI 1.0.64
 */

$wabi_sabi_skins_url  = get_admin_url( null, 'admin.php?page=trx_addons_theme_panel#trx_addons_theme_panel_section_skins' );
$wabi_sabi_skins_args = get_query_var( 'wabi_sabi_skins_notice_args' );
?>
<div class="wabi_sabi_admin_notice wabi_sabi_skins_notice notice notice-info is-dismissible" data-notice="skins">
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
		<?php esc_html_e( 'New skins are available', 'wabi-sabi' ); ?>
	</h3>
	<?php

	// Description
	$wabi_sabi_total      = $wabi_sabi_skins_args['update'];	// Store value to the separate variable to avoid warnings from ThemeCheck plugin!
	$wabi_sabi_skins_msg  = $wabi_sabi_total > 0
							// Translators: Add new skins number
							? '<strong>' . sprintf( _n( '%d new version', '%d new versions', $wabi_sabi_total, 'wabi-sabi' ), $wabi_sabi_total ) . '</strong>'
							: '';
	$wabi_sabi_total      = $wabi_sabi_skins_args['free'];
	$wabi_sabi_skins_msg .= $wabi_sabi_total > 0
							? ( ! empty( $wabi_sabi_skins_msg ) ? ' ' . esc_html__( 'and', 'wabi-sabi' ) . ' ' : '' )
								// Translators: Add new skins number
								. '<strong>' . sprintf( _n( '%d free skin', '%d free skins', $wabi_sabi_total, 'wabi-sabi' ), $wabi_sabi_total ) . '</strong>'
							: '';
	$wabi_sabi_total      = $wabi_sabi_skins_args['pay'];
	$wabi_sabi_skins_msg .= $wabi_sabi_skins_args['pay'] > 0
							? ( ! empty( $wabi_sabi_skins_msg ) ? ' ' . esc_html__( 'and', 'wabi-sabi' ) . ' ' : '' )
								// Translators: Add new skins number
								. '<strong>' . sprintf( _n( '%d paid skin', '%d paid skins', $wabi_sabi_total, 'wabi-sabi' ), $wabi_sabi_total ) . '</strong>'
							: '';
	?>
	<div class="wabi_sabi_notice_text">
		<p>
			<?php
			// Translators: Add new skins info
			echo wp_kses_data( sprintf( __( "We are pleased to announce that %s are available for your theme", 'wabi-sabi' ), $wabi_sabi_skins_msg ) );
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
			esc_html_e( 'Go to Skins manager', 'wabi-sabi' );
			?>
		</a>
		<?php
		// Dismiss notice for 7 days
		?>
		<a href="#" role="button" class="button button-secondary wabi_sabi_notice_button_dismiss" data-notice="skins"><i class="dashicons dashicons-no-alt"></i> 
			<?php
			esc_html_e( 'Dismiss', 'wabi-sabi' );
			?>
		</a>
		<?php
		// Hide notice forever
		?>
		<a href="#" role="button" class="button button-secondary wabi_sabi_notice_button_hide" data-notice="skins"><i class="dashicons dashicons-no-alt"></i> 
			<?php
			esc_html_e( 'Never show again', 'wabi-sabi' );
			?>
		</a>
	</div>
</div>
