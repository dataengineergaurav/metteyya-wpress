<?php
/**
 * The template to display the socials in the footer
 *
 * @package WABI SABI
 * @since WABI SABI 1.0.10
 */


// Socials
if ( wabi_sabi_is_on( wabi_sabi_get_theme_option( 'socials_in_footer' ) ) ) {
	$wabi_sabi_output = wabi_sabi_get_socials_links();
	if ( '' != $wabi_sabi_output ) {
		?>
		<div class="footer_socials_wrap socials_wrap">
			<div class="footer_socials_inner">
				<?php wabi_sabi_show_layout( $wabi_sabi_output ); ?>
			</div>
		</div>
		<?php
	}
}
