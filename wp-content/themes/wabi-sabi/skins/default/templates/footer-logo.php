<?php
/**
 * The template to display the site logo in the footer
 *
 * @package WABI SABI
 * @since WABI SABI 1.0.10
 */

// Logo
if ( wabi_sabi_is_on( wabi_sabi_get_theme_option( 'logo_in_footer' ) ) ) {
	$wabi_sabi_logo_image = wabi_sabi_get_logo_image( 'footer' );
	$wabi_sabi_logo_text  = get_bloginfo( 'name' );
	if ( ! empty( $wabi_sabi_logo_image['logo'] ) || ! empty( $wabi_sabi_logo_text ) ) {
		?>
		<div class="footer_logo_wrap">
			<div class="footer_logo_inner">
				<?php
				if ( ! empty( $wabi_sabi_logo_image['logo'] ) ) {
					$wabi_sabi_attr = wabi_sabi_getimagesize( $wabi_sabi_logo_image['logo'] );
					echo '<a href="' . esc_url( home_url( '/' ) ) . '">'
							. '<img src="' . esc_url( $wabi_sabi_logo_image['logo'] ) . '"'
								. ( ! empty( $wabi_sabi_logo_image['logo_retina'] ) ? ' srcset="' . esc_url( $wabi_sabi_logo_image['logo_retina'] ) . ' 2x"' : '' )
								. ' class="logo_footer_image"'
								. ' alt="' . esc_attr__( 'Site logo', 'wabi-sabi' ) . '"'
								. ( ! empty( $wabi_sabi_attr[3] ) ? ' ' . wp_kses_data( $wabi_sabi_attr[3] ) : '' )
							. '>'
						. '</a>';
				} elseif ( ! empty( $wabi_sabi_logo_text ) ) {
					echo '<h1 class="logo_footer_text">'
							. '<a href="' . esc_url( home_url( '/' ) ) . '">'
								. esc_html( $wabi_sabi_logo_text )
							. '</a>'
						. '</h1>';
				}
				?>
			</div>
		</div>
		<?php
	}
}
