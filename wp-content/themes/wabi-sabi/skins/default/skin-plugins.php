<?php
/**
 * Required plugins
 *
 * @package WABI SABI
 * @since WABI SABI 1.76.0
 */

// THEME-SUPPORTED PLUGINS
// If plugin not need - remove its settings from next array
//----------------------------------------------------------
if ( ! function_exists( 'wabi_sabi_skin_required_plugins' ) ) {
	add_action( 'after_setup_theme', 'wabi_sabi_skin_required_plugins', -1 );
	/**
	 * Create the list of required plugins for the skin/theme.
	 * Priority -1 is used to create the list of plugins before the rest skin/theme actions.
	 * 
	 * @hooked 'after_setup_theme', -1
	 */
	function wabi_sabi_skin_required_plugins() {
		$wabi_sabi_theme_required_plugins_groups = array(
		'core'          => esc_html__( 'Core', 'wabi-sabi' ),
		'page_builders' => esc_html__( 'Page Builders', 'wabi-sabi' ),
		'ecommerce'     => esc_html__( 'E-Commerce & Donations', 'wabi-sabi' ),
		'socials'       => esc_html__( 'Socials and Communities', 'wabi-sabi' ),
		'events'        => esc_html__( 'Events and Appointments', 'wabi-sabi' ),
		'content'       => esc_html__( 'Content', 'wabi-sabi' ),
		'other'         => esc_html__( 'Other', 'wabi-sabi' ),
		);
		$wabi_sabi_theme_required_plugins = array(
			'trx_addons'                 => array(
				'title'       => esc_html__( 'ThemeREX Addons', 'wabi-sabi' ),
				'description' => esc_html__( "Will allow you to install recommended plugins, demo content, and improve the theme's functionality overall with multiple theme options", 'wabi-sabi' ),
				'required'    => true,
				'logo'        => 'trx_addons.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['core'],
			),
			'elementor'                  => array(
				'title'       => esc_html__( 'Elementor', 'wabi-sabi' ),
				'description' => esc_html__( "Is a beautiful PageBuilder, even the free version of which allows you to create great pages using a variety of modules.", 'wabi-sabi' ),
				'required'    => false,
				'logo'        => 'elementor.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['page_builders'],
			),
			'gutenberg'                  => array(
				'title'       => esc_html__( 'Gutenberg', 'wabi-sabi' ),
				'description' => esc_html__( "It's a posts editor coming in place of the classic TinyMCE. Can be installed and used in parallel with Elementor", 'wabi-sabi' ),
				'required'    => false,
				'install'     => false,          // Do not offer installation of the plugin in the Theme Dashboard and TGMPA
				'logo'        => 'gutenberg.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['page_builders'],
			),
			'js_composer'                => array(
				'title'       => esc_html__( 'WPBakery PageBuilder', 'wabi-sabi' ),
				'description' => esc_html__( "Popular PageBuilder which allows you to create excellent pages", 'wabi-sabi' ),
				'required'    => false,
				'install'     => false,          // Do not offer installation of the plugin in the Theme Dashboard and TGMPA
				'logo'        => 'js_composer.jpg',
				'group'       => $wabi_sabi_theme_required_plugins_groups['page_builders'],
			),
			'woocommerce'                => array(
				'title'       => esc_html__( 'WooCommerce', 'wabi-sabi' ),
				'description' => esc_html__( "Connect the store to your website and start selling now", 'wabi-sabi' ),
				'required'    => false,
				'logo'        => 'woocommerce.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['ecommerce'],
			),
			'elegro-payment'             => array(
				'title'       => esc_html__( 'Elegro Crypto Payment', 'wabi-sabi' ),
				'description' => esc_html__( "Extends WooCommerce Payment Gateways with an elegro Crypto Payment", 'wabi-sabi' ),
				'required'    => false,
				'install'     => false, // TRX_addons has marked the "Elegro Crypto Payment" plugin as obsolete and no longer recommends it for installation, even if it had been previously recommended by the theme
				'logo'        => 'elegro-payment.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['ecommerce'],
			),
			'instagram-feed'             => array(
				'title'       => esc_html__( 'Instagram Feed', 'wabi-sabi' ),
				'description' => esc_html__( "Displays the latest photos from your profile on Instagram", 'wabi-sabi' ),
				'required'    => false,
				'logo'        => 'instagram-feed.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['socials'],
			),
			'mailchimp-for-wp'           => array(
				'title'       => esc_html__( 'MailChimp for WP', 'wabi-sabi' ),
				'description' => esc_html__( "Allows visitors to subscribe to newsletters", 'wabi-sabi' ),
				'required'    => false,
				'logo'        => 'mailchimp-for-wp.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['socials'],
			),
			'booked'                     => array(
				'title'       => esc_html__( 'Booked Appointments', 'wabi-sabi' ),
				'description' => '',
				'required'    => false,
				'install'     => false,
				'logo'        => 'booked.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['events'],
			),
			'quickcal'                     => array(
				'title'       => esc_html__( 'QuickCal', 'wabi-sabi' ),
				'description' => '',
				'required'    => false,
				'logo'        => 'quickcal.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['events'],
			),
			'the-events-calendar'        => array(
				'title'       => esc_html__( 'The Events Calendar', 'wabi-sabi' ),
				'description' => '',
				'required'    => false,
				'logo'        => 'the-events-calendar.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['events'],
			),
			'contact-form-7'             => array(
				'title'       => esc_html__( 'Contact Form 7', 'wabi-sabi' ),
				'description' => esc_html__( "CF7 allows you to create an unlimited number of contact forms", 'wabi-sabi' ),
				'required'    => false,
				'logo'        => 'contact-form-7.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['content'],
			),

			'latepoint'                  => array(
				'title'       => esc_html__( 'LatePoint', 'wabi-sabi' ),
				'description' => '',
				'required'    => false,
				'logo'        => wabi_sabi_get_file_url( 'plugins/latepoint/latepoint.png' ),
				'group'       => $wabi_sabi_theme_required_plugins_groups['events'],
			),
			'advanced-popups'                  => array(
				'title'       => esc_html__( 'Advanced Popups', 'wabi-sabi' ),
				'description' => '',
				'required'    => false,
				'logo'        => wabi_sabi_get_file_url( 'plugins/advanced-popups/advanced-popups.jpg' ),
				'group'       => $wabi_sabi_theme_required_plugins_groups['content'],
			),
			'devvn-image-hotspot'                  => array(
				'title'       => esc_html__( 'Image Hotspot by DevVN', 'wabi-sabi' ),
				'description' => '',
				'required'    => false,
				'logo'        => wabi_sabi_get_file_url( 'plugins/devvn-image-hotspot/devvn-image-hotspot.png' ),
				'group'       => $wabi_sabi_theme_required_plugins_groups['content'],
			),
			'ti-woocommerce-wishlist'                  => array(
				'title'       => esc_html__( 'TI WooCommerce Wishlist', 'wabi-sabi' ),
				'description' => '',
				'required'    => false,
				'logo'        => wabi_sabi_get_file_url( 'plugins/ti-woocommerce-wishlist/ti-woocommerce-wishlist.png' ),
				'group'       => $wabi_sabi_theme_required_plugins_groups['ecommerce'],
			),
			'woo-smart-quick-view'                  => array(
				'title'       => esc_html__( 'WPC Smart Quick View for WooCommerce', 'wabi-sabi' ),
				'description' => '',
				'required'    => false,
				'logo'        => wabi_sabi_get_file_url( 'plugins/woo-smart-quick-view/woo-smart-quick-view.png' ),
				'group'       => $wabi_sabi_theme_required_plugins_groups['ecommerce'],
			),
			'twenty20'                  => array(
				'title'       => esc_html__( 'Twenty20 Image Before-After', 'wabi-sabi' ),
				'description' => '',
				'required'    => false,
				'install'     => false,
				'logo'        => wabi_sabi_get_file_url( 'plugins/twenty20/twenty20.png' ),
				'group'       => $wabi_sabi_theme_required_plugins_groups['content'],
			),
			'essential-grid'             => array(
				'title'       => esc_html__( 'Essential Grid', 'wabi-sabi' ),
				'description' => '',
				'required'    => false,
				'install'     => false,
				'logo'        => 'essential-grid.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['content'],
			),
			'revslider'                  => array(
				'title'       => esc_html__( 'Revolution Slider', 'wabi-sabi' ),
				'description' => '',
				'required'    => false,
				'logo'        => 'revslider.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['content'],
			),
			'sitepress-multilingual-cms' => array(
				'title'       => esc_html__( 'WPML - Sitepress Multilingual CMS', 'wabi-sabi' ),
				'description' => esc_html__( "Allows you to make your website multilingual", 'wabi-sabi' ),
				'required'    => false,
				'install'     => false,      // Do not offer installation of the plugin in the Theme Dashboard and TGMPA
				'logo'        => 'sitepress-multilingual-cms.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['content'],
			),
			'wp-gdpr-compliance'         => array(
				'title'       => esc_html__( 'Cookie Information', 'wabi-sabi' ),
				'description' => esc_html__( "Allow visitors to decide for themselves what personal data they want to store on your site", 'wabi-sabi' ),
				'required'    => false,
				'install'     => false,
				'logo'        => 'wp-gdpr-compliance.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['other'],
			),
			'gdpr-framework'         => array(
				'title'       => esc_html__( 'The GDPR Framework', 'wabi-sabi' ),
				'description' => esc_html__( "Tools to help make your website GDPR-compliant. Fully documented, extendable and developer-friendly.", 'wabi-sabi' ),
				'required'    => false,
				'install'     => false,
				'logo'        => 'gdpr-framework.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['other'],
			),
			'trx_updater'                => array(
				'title'       => esc_html__( 'ThemeREX Updater', 'wabi-sabi' ),
				'description' => esc_html__( "Update theme and theme-specific plugins from developer's upgrade server.", 'wabi-sabi' ),
				'required'    => false,
				'logo'        => 'trx_updater.png',
				'group'       => $wabi_sabi_theme_required_plugins_groups['other'],
			),
		);

		if ( WABI_SABI_THEME_FREE ) {
			unset( $wabi_sabi_theme_required_plugins['js_composer'] );
			unset( $wabi_sabi_theme_required_plugins['booked'] );
			unset( $wabi_sabi_theme_required_plugins['quickcal'] );
			unset( $wabi_sabi_theme_required_plugins['the-events-calendar'] );
			unset( $wabi_sabi_theme_required_plugins['calculated-fields-form'] );
			unset( $wabi_sabi_theme_required_plugins['essential-grid'] );
			unset( $wabi_sabi_theme_required_plugins['revslider'] );
			unset( $wabi_sabi_theme_required_plugins['sitepress-multilingual-cms'] );
			unset( $wabi_sabi_theme_required_plugins['trx_updater'] );
			unset( $wabi_sabi_theme_required_plugins['trx_popup'] );
		}

		// Add plugins list to the global storage
		wabi_sabi_storage_set( 'required_plugins', $wabi_sabi_theme_required_plugins );
	}
}