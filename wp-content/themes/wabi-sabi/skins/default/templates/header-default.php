<?php
/**
 * The template to display default site header
 *
 * @package WABI SABI
 * @since WABI SABI 1.0
 */

$wabi_sabi_header_css   = '';
$wabi_sabi_header_image = get_header_image();
$wabi_sabi_header_video = wabi_sabi_get_header_video();
if ( ! empty( $wabi_sabi_header_image ) && wabi_sabi_trx_addons_featured_image_override( is_singular() || wabi_sabi_storage_isset( 'blog_archive' ) || is_category() ) ) {
	$wabi_sabi_header_image = wabi_sabi_get_current_mode_image( $wabi_sabi_header_image );
}

?><header class="top_panel top_panel_default
	<?php
	echo ! empty( $wabi_sabi_header_image ) || ! empty( $wabi_sabi_header_video ) ? ' with_bg_image' : ' without_bg_image';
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

	// Main menu
	get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/header-navi' ) );

	// Mobile header
	if ( wabi_sabi_is_on( wabi_sabi_get_theme_option( 'header_mobile_enabled' ) ) ) {
		get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/header-mobile' ) );
	}

	// Page title and breadcrumbs area
	if ( ! is_single() ) {
		get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/header-title' ) );
	}

	// Header widgets area
	get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/header-widgets' ) );
	?>
</header>
