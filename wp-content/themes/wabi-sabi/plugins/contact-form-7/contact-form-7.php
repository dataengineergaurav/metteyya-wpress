<?php
/* Contact Form 7 support functions
------------------------------------------------------------------------------- */

// Theme init priorities:
// 9 - register other filters (for installer, etc.)
if ( ! function_exists( 'wabi_sabi_cf7_theme_setup9' ) ) {
	add_action( 'after_setup_theme', 'wabi_sabi_cf7_theme_setup9', 9 );
	function wabi_sabi_cf7_theme_setup9() {
		if ( wabi_sabi_exists_cf7() ) {
			add_action( 'wp_enqueue_scripts', 'wabi_sabi_cf7_frontend_scripts', 1100 );
			add_action( 'trx_addons_action_load_scripts_front_cf7', 'wabi_sabi_cf7_frontend_scripts', 10, 1 );
			add_filter( 'wabi_sabi_filter_merge_styles', 'wabi_sabi_cf7_merge_styles' );
			add_filter( 'wabi_sabi_filter_merge_scripts', 'wabi_sabi_cf7_merge_scripts' );
		}
		if ( is_admin() ) {
			add_filter( 'wabi_sabi_filter_tgmpa_required_plugins', 'wabi_sabi_cf7_tgmpa_required_plugins' );
			add_filter( 'wabi_sabi_filter_theme_plugins', 'wabi_sabi_cf7_theme_plugins' );
		}
	}
}

// Filter to add in the required plugins list
if ( ! function_exists( 'wabi_sabi_cf7_tgmpa_required_plugins' ) ) {
	//Handler of the add_filter('wabi_sabi_filter_tgmpa_required_plugins',	'wabi_sabi_cf7_tgmpa_required_plugins');
	function wabi_sabi_cf7_tgmpa_required_plugins( $list = array() ) {
		if ( wabi_sabi_storage_isset( 'required_plugins', 'contact-form-7' ) && wabi_sabi_storage_get_array( 'required_plugins', 'contact-form-7', 'install' ) !== false ) {
			// CF7 plugin
			$list[] = array(
				'name'     => wabi_sabi_storage_get_array( 'required_plugins', 'contact-form-7', 'title' ),
				'slug'     => 'contact-form-7',
				'required' => false,
			);
		}
		return $list;
	}
}

// Filter theme-supported plugins list
if ( ! function_exists( 'wabi_sabi_cf7_theme_plugins' ) ) {
	//Handler of the add_filter( 'wabi_sabi_filter_theme_plugins', 'wabi_sabi_cf7_theme_plugins' );
	function wabi_sabi_cf7_theme_plugins( $list = array() ) {
		return wabi_sabi_add_group_and_logo_to_slave( $list, 'contact-form-7', 'contact-form-7-' );
	}
}



// Check if cf7 installed and activated
if ( ! function_exists( 'wabi_sabi_exists_cf7' ) ) {
	function wabi_sabi_exists_cf7() {
		return class_exists( 'WPCF7' );
	}
}

// Enqueue custom scripts
if ( ! function_exists( 'wabi_sabi_cf7_frontend_scripts' ) ) {
	//Handler of the add_action( 'wp_enqueue_scripts', 'wabi_sabi_cf7_frontend_scripts', 1100 );
	//Handler of the add_action( 'trx_addons_action_load_scripts_front_cf7', 'wabi_sabi_cf7_frontend_scripts', 10, 1 );
	function wabi_sabi_cf7_frontend_scripts( $force = false ) {
		wabi_sabi_enqueue_optimized( 'cf7', $force, array(
			'css' => array(
				'wabi-sabi-contact-form-7' => array( 'src' => 'plugins/contact-form-7/contact-form-7.css' ),
			),
			'js' => array(
				'wabi-sabi-contact-form-7' => array( 'src' => 'plugins/contact-form-7/contact-form-7.js', 'deps' => array( 'jquery' ) ),
			)
		) );
	}
}

// Merge custom styles
if ( ! function_exists( 'wabi_sabi_cf7_merge_styles' ) ) {
	//Handler of the add_filter('wabi_sabi_filter_merge_styles', 'wabi_sabi_cf7_merge_styles');
	function wabi_sabi_cf7_merge_styles( $list ) {
		$list[ 'plugins/contact-form-7/contact-form-7.css' ] = false;
		return $list;
	}
}

// Merge custom scripts
if ( ! function_exists( 'wabi_sabi_cf7_merge_scripts' ) ) {
	//Handler of the add_filter('wabi_sabi_filter_merge_scripts', 'wabi_sabi_cf7_merge_scripts');
	function wabi_sabi_cf7_merge_scripts( $list ) {
		$list[ 'plugins/contact-form-7/contact-form-7.js' ] = false;
		return $list;
	}
}


// Add plugin-specific colors and fonts to the custom CSS
if ( wabi_sabi_exists_cf7() ) {
	$wabi_sabi_fdir = wabi_sabi_get_file_dir( 'plugins/contact-form-7/contact-form-7-style.php' );
	if ( ! empty( $wabi_sabi_fdir ) ) {
		require_once $wabi_sabi_fdir;
	}
}
