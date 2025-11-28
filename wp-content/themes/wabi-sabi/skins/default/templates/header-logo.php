<?php
/**
 * The template to display the logo or the site name and the slogan in the Header
 *
 * @package WABI SABI
 * @since WABI SABI 1.0
 */

$wabi_sabi_args = get_query_var( 'wabi_sabi_logo_args' );

// Site logo
$wabi_sabi_logo_type   = isset( $wabi_sabi_args['type'] ) ? $wabi_sabi_args['type'] : '';
$wabi_sabi_logo_image  = wabi_sabi_get_logo_image( $wabi_sabi_logo_type );
$wabi_sabi_logo_text   = wabi_sabi_is_on( wabi_sabi_get_theme_option( 'logo_text' ) ) ? get_bloginfo( 'name' ) : '';
$wabi_sabi_logo_slogan = get_bloginfo( 'description', 'display' );
if ( ! empty( $wabi_sabi_logo_image['logo'] ) || ! empty( $wabi_sabi_logo_text ) ) {
	?><a class="sc_layouts_logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php
		if ( ! empty( $wabi_sabi_logo_image['logo'] ) ) {
			if ( empty( $wabi_sabi_logo_type ) && function_exists( 'the_custom_logo' ) && is_numeric($wabi_sabi_logo_image['logo']) && (int) $wabi_sabi_logo_image['logo'] > 0 ) {
				the_custom_logo();
			} else {
				$wabi_sabi_attr = wabi_sabi_getimagesize( $wabi_sabi_logo_image['logo'] );
				echo '<img src="' . esc_url( $wabi_sabi_logo_image['logo'] ) . '"'
						. ( ! empty( $wabi_sabi_logo_image['logo_retina'] ) ? ' srcset="' . esc_url( $wabi_sabi_logo_image['logo_retina'] ) . ' 2x"' : '' )
						. ' alt="' . esc_attr( $wabi_sabi_logo_text ) . '"'
						. ( ! empty( $wabi_sabi_attr[3] ) ? ' ' . wp_kses_data( $wabi_sabi_attr[3] ) : '' )
						. '>';
			}
		} else {
			wabi_sabi_show_layout( wabi_sabi_prepare_macros( $wabi_sabi_logo_text ), '<span class="logo_text">', '</span>' );
			wabi_sabi_show_layout( wabi_sabi_prepare_macros( $wabi_sabi_logo_slogan ), '<span class="logo_slogan">', '</span>' );
		}
		?>
	</a>
	<?php
}
