<?php
/* Twenty20 Image Before-After support functions
------------------------------------------------------------------------------- */

// Theme init priorities:
// 9 - register other filters (for installer, etc.)
if (!function_exists('wabi_sabi_twenty20_theme_setup9')) {
	add_action( 'after_setup_theme', 'wabi_sabi_twenty20_theme_setup9', 9 );
	function wabi_sabi_twenty20_theme_setup9() {
		if (is_admin()) {
			add_filter( 'wabi_sabi_filter_tgmpa_required_plugins',		'wabi_sabi_twenty20_tgmpa_required_plugins' );
		}
	}
}

// Filter to add in the required plugins list
if ( !function_exists( 'wabi_sabi_twenty20_tgmpa_required_plugins' ) ) {
	function wabi_sabi_twenty20_tgmpa_required_plugins($list=array()) {
		if (wabi_sabi_storage_isset('required_plugins', 'twenty20') && wabi_sabi_storage_get_array( 'required_plugins', 'twenty20', 'install' ) !== false) {
			$list[] = array(
				'name' 		=> wabi_sabi_storage_get_array('required_plugins', 'twenty20', 'title'),
				'slug' 		=> 'twenty20',
				'required' 	=> false
			);
		}
		return $list;
	}
}

// Check if plugin installed and activated
if ( !function_exists( 'wabi_sabi_exists_twenty20' ) ) {
	function wabi_sabi_exists_twenty20() {
		return function_exists('twenty20_dir_init');
	}
}

?>