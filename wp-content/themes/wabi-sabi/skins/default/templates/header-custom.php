<?php
/**
 * The template to display custom header from the ThemeREX Addons Layouts
 *
 * @package WABI SABI
 * @since WABI SABI 1.0.06
 */

$wabi_sabi_header_css   = '';
$wabi_sabi_header_image = get_header_image();
$wabi_sabi_header_video = wabi_sabi_get_header_video();
if ( ! empty( $wabi_sabi_header_image ) && wabi_sabi_trx_addons_featured_image_override( is_singular() || wabi_sabi_storage_isset( 'blog_archive' ) || is_category() ) ) {
	$wabi_sabi_header_image = wabi_sabi_get_current_mode_image( $wabi_sabi_header_image );
}

$wabi_sabi_header_id = wabi_sabi_get_custom_header_id();
$wabi_sabi_header_meta = get_post_meta( $wabi_sabi_header_id, 'trx_addons_options', true );
if ( ! empty( $wabi_sabi_header_meta['margin'] ) ) {
	wabi_sabi_add_inline_css( sprintf( '.page_content_wrap{padding-top:%s}', esc_attr( wabi_sabi_prepare_css_value( $wabi_sabi_header_meta['margin'] ) ) ) );
}

?><header class="top_panel top_panel_custom top_panel_custom_<?php echo esc_attr( $wabi_sabi_header_id ); ?> top_panel_custom_<?php echo esc_attr( sanitize_title( get_the_title( $wabi_sabi_header_id ) ) ); ?>
				<?php
				echo ! empty( $wabi_sabi_header_image ) || ! empty( $wabi_sabi_header_video )
					? ' with_bg_image'
					: ' without_bg_image';
				if ( '' != $wabi_sabi_header_video ) {
					echo ' with_bg_video';
				}
				if ( '' != $wabi_sabi_header_image ) {
					echo ' ' . esc_attr( wabi_sabi_add_inline_css_class( 'background-image: url(' . esc_url( $wabi_sabi_header_image ) . ');' ) );
				}
				if ( is_single() && has_post_thumbnail() ) {
					echo ' with_featured_image';
				}
				if ( wabi_sabi_is_on( wabi_sabi_get_theme_option( 'header_fullheight' ) ) ) {
					echo ' header_fullheight wabi-sabi-full-height';
				}
				$wabi_sabi_header_scheme = wabi_sabi_get_theme_option( 'header_scheme' );
				if ( ! empty( $wabi_sabi_header_scheme ) && ! wabi_sabi_is_inherit( $wabi_sabi_header_scheme  ) ) {
					echo ' scheme_' . esc_attr( $wabi_sabi_header_scheme );
				}
				?>
">
	<?php

	// Background video
	if ( ! empty( $wabi_sabi_header_video ) ) {
		get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/header-video' ) );
	}

	// Custom header's layout
	do_action( 'wabi_sabi_action_show_layout', $wabi_sabi_header_id );

	// Header widgets area
	get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/header-widgets' ) );

	?>
</header>
