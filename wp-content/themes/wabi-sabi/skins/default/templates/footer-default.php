<?php
/**
 * The template to display default site footer
 *
 * @package WABI SABI
 * @since WABI SABI 1.0.10
 */

?>
<footer class="footer_wrap footer_default
<?php
$wabi_sabi_footer_scheme = wabi_sabi_get_theme_option( 'footer_scheme' );
if ( ! empty( $wabi_sabi_footer_scheme ) && ! wabi_sabi_is_inherit( $wabi_sabi_footer_scheme  ) ) {
	echo ' scheme_' . esc_attr( $wabi_sabi_footer_scheme );
}
?>
				">
	<?php

	// Footer widgets area
	get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/footer-widgets' ) );

	// Logo
	get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/footer-logo' ) );

	// Socials
	get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/footer-socials' ) );

	// Copyright area
	get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/footer-copyright' ) );

	?>
</footer><!-- /.footer_wrap -->
