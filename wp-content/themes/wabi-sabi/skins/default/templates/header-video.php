<?php
/**
 * The template to display the background video in the header
 *
 * @package WABI SABI
 * @since WABI SABI 1.0.14
 */
$wabi_sabi_header_video = wabi_sabi_get_header_video();
$wabi_sabi_embed_video  = '';
if ( ! empty( $wabi_sabi_header_video ) && ! wabi_sabi_is_from_uploads( $wabi_sabi_header_video ) ) {
	if ( wabi_sabi_is_youtube_url( $wabi_sabi_header_video ) && preg_match( '/[=\/]([^=\/]*)$/', $wabi_sabi_header_video, $matches ) && ! empty( $matches[1] ) ) {
		?><div id="background_video" data-youtube-code="<?php echo esc_attr( $matches[1] ); ?>"></div>
		<?php
	} else {
		?>
		<div id="background_video"><?php wabi_sabi_show_layout( wabi_sabi_get_embed_video( $wabi_sabi_header_video ) ); ?></div>
		<?php
	}
}
