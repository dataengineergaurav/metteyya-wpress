<?php
/**
 * The template to display the copyright info in the footer
 *
 * @package WABI SABI
 * @since WABI SABI 1.0.10
 */

// Copyright area
?> 
<div class="footer_copyright_wrap
<?php
$wabi_sabi_copyright_scheme = wabi_sabi_get_theme_option( 'copyright_scheme' );
if ( ! empty( $wabi_sabi_copyright_scheme ) && ! wabi_sabi_is_inherit( $wabi_sabi_copyright_scheme  ) ) {
	echo ' scheme_' . esc_attr( $wabi_sabi_copyright_scheme );
}
?>
				">
	<div class="footer_copyright_inner">
		<div class="content_wrap">
			<div class="copyright_text">
			<?php
				$wabi_sabi_copyright = wabi_sabi_get_theme_option( 'copyright' );
			if ( ! empty( $wabi_sabi_copyright ) ) {
				// Replace {{Y}} or {Y} with the current year
				$wabi_sabi_copyright = str_replace( array( '{{Y}}', '{Y}' ), date( 'Y' ), $wabi_sabi_copyright );
				// Replace {{...}} and ((...)) on the <i>...</i> and <b>...</b>
				$wabi_sabi_copyright = wabi_sabi_prepare_macros( $wabi_sabi_copyright );
				// Display copyright
				echo wp_kses( nl2br( $wabi_sabi_copyright ), 'wabi_sabi_kses_content' );
			}
			?>
			</div>
		</div>
	</div>
</div>
