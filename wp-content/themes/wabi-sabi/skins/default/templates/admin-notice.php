<?php
/**
 * The template to display Admin notices
 *
 * @package WABI SABI
 * @since WABI SABI 1.0.1
 */

$wabi_sabi_theme_slug = get_option( 'template' );
$wabi_sabi_theme_obj  = wp_get_theme( $wabi_sabi_theme_slug );
?>
<div class="wabi_sabi_admin_notice wabi_sabi_welcome_notice notice notice-info is-dismissible" data-notice="admin">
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
		<?php
		echo esc_html(
			sprintf(
				// Translators: Add theme name and version to the 'Welcome' message
				__( 'Welcome to %1$s v.%2$s', 'wabi-sabi' ),
				$wabi_sabi_theme_obj->get( 'Name' ) . ( WABI_SABI_THEME_FREE ? ' ' . __( 'Free', 'wabi-sabi' ) : '' ),
				$wabi_sabi_theme_obj->get( 'Version' )
			)
		);
		?>
	</h3>
	<?php

	// Description
	?>
	<div class="wabi_sabi_notice_text">
		<p class="wabi_sabi_notice_text_description">
			<?php
			echo str_replace( '. ', '.<br>', wp_kses_data( $wabi_sabi_theme_obj->description ) );
			?>
		</p>
		<p class="wabi_sabi_notice_text_info">
			<?php
			echo wp_kses_data( __( 'Attention! Plugin "ThemeREX Addons" is required! Please, install and activate it!', 'wabi-sabi' ) );
			?>
		</p>
	</div>
	<?php

	// Buttons
	?>
	<div class="wabi_sabi_notice_buttons">
		<?php
		// Link to the page 'About Theme'
		?>
		<a href="<?php echo esc_url( admin_url() . 'themes.php?page=wabi_sabi_about' ); ?>" class="button button-primary"><i class="dashicons dashicons-nametag"></i> 
			<?php
			echo esc_html__( 'Install plugin "ThemeREX Addons"', 'wabi-sabi' );
			?>
		</a>
	</div>
</div>
