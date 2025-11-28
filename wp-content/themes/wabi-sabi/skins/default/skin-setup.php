<?php
/**
 * Skin Setup
 *
 * @package WABI SABI
 * @since WABI SABI 1.76.0
 */


//--------------------------------------------
// SKIN DEFAULTS
//--------------------------------------------

// Return theme's (skin's) default value for the specified parameter
if ( ! function_exists( 'wabi_sabi_theme_defaults' ) ) {
	function wabi_sabi_theme_defaults( $name='', $value='' ) {
		$defaults = array(
			'page_width'          => 1290,
			'page_boxed_extra'  => 60,
			'page_fullwide_max' => 1920,
			'page_fullwide_extra' => 60,
			'sidebar_width'       => 410,
			'sidebar_gap'       => 40,
			'grid_gap'          => 30,
			'rad'               => 0
		);
		if ( empty( $name ) ) {
			return $defaults;
		} else {
			if ( $value === '' && isset( $defaults[ $name ] ) ) {
				$value = $defaults[ $name ];
			}
			return $value;
		}
	}
}


// WOOCOMMERCE SETUP
//--------------------------------------------------

// Allow extended layouts for WooCommerce
if ( ! function_exists( 'wabi_sabi_skin_woocommerce_allow_extensions' ) ) {
	add_filter( 'wabi_sabi_filter_load_woocommerce_extensions', 'wabi_sabi_skin_woocommerce_allow_extensions' );
	function wabi_sabi_skin_woocommerce_allow_extensions( $allow ) {
		return false;
	}
}


// Theme init priorities:
// Action 'after_setup_theme'
// 1 - register filters to add/remove lists items in the Theme Options
// 2 - create Theme Options
// 3 - add/remove Theme Options elements
// 5 - load Theme Options. Attention! After this step you can use only basic options (not overriden)
// 9 - register other filters (for installer, etc.)
//10 - standard Theme init procedures (not ordered)
// Action 'wp_loaded'
// 1 - detect override mode. Attention! Only after this step you can use overriden options (separate values for the shop, courses, etc.)


//--------------------------------------------
// SKIN SETTINGS
//--------------------------------------------
if ( ! function_exists( 'wabi_sabi_skin_setup' ) ) {
	add_action( 'after_setup_theme', 'wabi_sabi_skin_setup', 1 );
	function wabi_sabi_skin_setup() {

		$GLOBALS['WABI_SABI_STORAGE'] = array_merge( $GLOBALS['WABI_SABI_STORAGE'], array(

			// Key validator: market[env|loc]-vendor[axiom|ancora|themerex]
			'theme_pro_key'       => 'env-ancora',

			'theme_doc_url'       => '//doc.themerex.net/wabi-sabi',

			'theme_demofiles_url' => '//demofiles.ancorathemes.com/wabi-sabi/',
			
			'theme_rate_url'      => '//themeforest.net/downloads',

			'theme_custom_url'    => '//themerex.net/offers/?utm_source=offers&utm_medium=click&utm_campaign=themeinstall',

			'theme_support_url'   => '//themerex.net/support/',

			'theme_download_url'  => '//themeforest.net/user/ancorathemes/portfolio',        // Ancora

			'theme_video_url'     => '//www.youtube.com/channel/UCdIjRh7-lPVHqTTKpaf8PLA',   // Ancora

			'theme_privacy_url'   => '//ancorathemes.com/privacy-policy/',                   // Ancora

			'portfolio_url'       => '//themeforest.net/user/ancorathemes/portfolio',        // Ancora

			// Comma separated slugs of theme-specific categories (for get relevant news in the dashboard widget)
			// (i.e. 'children,kindergarten')
			'theme_categories'    => '',
		) );
	}
}


// Add/remove/change Theme Settings
if ( ! function_exists( 'wabi_sabi_skin_setup_settings' ) ) {
	add_action( 'after_setup_theme', 'wabi_sabi_skin_setup_settings', 1 );
	function wabi_sabi_skin_setup_settings() {
		// Example: enable (true) / disable (false) thumbs in the prev/next navigation
		wabi_sabi_storage_set_array( 'settings', 'thumbs_in_navigation', false );

		wabi_sabi_storage_set_array2('required_plugins', 'the-events-calendar', 'install', false);
		wabi_sabi_storage_set_array2('required_plugins', 'booked', 'install', false);
		wabi_sabi_storage_set_array2('required_plugins', 'quickcal', 'install', false);
		wabi_sabi_storage_set_array2('required_plugins', 'latepoint', 'install', false);
		wabi_sabi_storage_set_array2('required_plugins', 'devvn-image-hotspot', 'install', false);
		wabi_sabi_storage_set_array2('required_plugins', 'twenty20', 'install', false);
		wabi_sabi_storage_set_array2('required_plugins', 'woo-smart-quick-view', 'install', false);
	}
}



//--------------------------------------------
// SKIN FONTS
//--------------------------------------------
if ( ! function_exists( 'wabi_sabi_skin_setup_fonts' ) ) {
	add_action( 'after_setup_theme', 'wabi_sabi_skin_setup_fonts', 1 );
	function wabi_sabi_skin_setup_fonts() {
		// Fonts to load when theme start
		// It can be:
		// - Google fonts (specify name, family and styles)
		// - Adobe fonts (specify name, family and link URL)
		// - uploaded fonts (specify name, family), placed in the folder css/font-face/font-name inside the skin folder
		// Attention! Font's folder must have name equal to the font's name, with spaces replaced on the dash '-'
		// example: font name 'TeX Gyre Termes', folder 'TeX-Gyre-Termes'
		wabi_sabi_storage_set(
			'load_fonts', array(
				array(
					'name'   => 'europa',
					'family' => 'sans-serif',
					'link'   => 'https://use.typekit.net/lrz6aog.css',
					'styles' => ''
				),
				array(
					'name'   => 'sofia-pro',
					'family' => 'sans-serif',
					'link'   => 'https://use.typekit.net/lrz6aog.css',
					'styles' => ''
				),
				// Google font
				array(
					'name'   => 'Lora',
					'family' => 'sans-serif',
					'link'   => '',
					'styles' => 'ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700',     // Parameter 'style' used only for the Google fonts
				),
			)
		);

		// Characters subset for the Google fonts. Available values are: latin,latin-ext,cyrillic,cyrillic-ext,greek,greek-ext,vietnamese
		wabi_sabi_storage_set( 'load_fonts_subset', 'latin,latin-ext' );

		// Settings of the main tags.
		// Default value of 'font-family' may be specified as reference to the array $load_fonts (see above)
		// or as comma-separated string.
		// In the second case (if 'font-family' is specified manually as comma-separated string):
		//    1) Font name with spaces in the parameter 'font-family' will be enclosed in the quotes and no spaces after comma!
		//    2) If font-family inherit a value from the 'Main text' - specify 'inherit' as a value
		// example:
		// Correct:   'font-family' => wabi_sabi_get_load_fonts_family_string( $load_fonts[0] )
		// Correct:   'font-family' => 'Roboto,sans-serif'
		// Correct:   'font-family' => '"PT Serif",sans-serif'
		// Incorrect: 'font-family' => 'Roboto, sans-serif'
		// Incorrect: 'font-family' => 'PT Serif,sans-serif'

		$font_description = esc_html__( 'Font settings for the %s of the site. To ensure that the elements scale properly on mobile devices, please use only the following units: "rem", "em" or "ex"', 'wabi-sabi' );

		wabi_sabi_storage_set(
			'theme_fonts', array(
				'p'       => array(
					'title'           => esc_html__( 'Main text', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'main text', 'wabi-sabi' ) ),
					'font-family'     => 'europa,sans-serif',
					'font-size'       => '1rem',
					'font-weight'     => '300',
					'font-style'      => 'normal',
					'line-height'     => '1.62em',
					'text-decoration' => 'none',
					'text-transform'  => 'none',
					'letter-spacing'  => '0.1px',
					'margin-top'      => '0em',
					'margin-bottom'   => '1.57em',
				),
				'post'    => array(
					'title'           => esc_html__( 'Article text', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'article text', 'wabi-sabi' ) ),
					'font-family'     => '',			// Example: '"PR Serif",serif',
					'font-size'       => '',			// Example: '1.286rem',
					'font-weight'     => '',			// Example: '400',
					'font-style'      => '',			// Example: 'normal',
					'line-height'     => '',			// Example: '1.75em',
					'text-decoration' => '',			// Example: 'none',
					'text-transform'  => '',			// Example: 'none',
					'letter-spacing'  => '',			// Example: '',
					'margin-top'      => '',			// Example: '0em',
					'margin-bottom'   => '',			// Example: '1.4em',
				),
				'h1'      => array(
					'title'           => esc_html__( 'Heading 1', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'tag H1', 'wabi-sabi' ) ),
					'font-family'     => 'sofia-pro,sans-serif',
					'font-size'       => '3.167em',
					'font-weight'     => '500',
					'font-style'      => 'normal',
					'line-height'     => '1em',
					'text-decoration' => 'none',
					'text-transform'  => 'none',
					'letter-spacing'  => '-1.8px',
					'margin-top'      => '1.04em',
					'margin-bottom'   => '0.46em',
				),
				'h2'      => array(
					'title'           => esc_html__( 'Heading 2', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'tag H2', 'wabi-sabi' ) ),
					'font-family'     => 'sofia-pro,sans-serif',
					'font-size'       => '2.611em',
					'font-weight'     => '500',
					'font-style'      => 'normal',
					'line-height'     => '1.021em',
					'text-decoration' => 'none',
					'text-transform'  => 'none',
					'letter-spacing'  => '-0.1px',
					'margin-top'      => '0.67em',
					'margin-bottom'   => '0.56em',
				),
				'h3'      => array(
					'title'           => esc_html__( 'Heading 3', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'tag H3', 'wabi-sabi' ) ),
					'font-family'     => 'sofia-pro,sans-serif',
					'font-size'       => '1.944em',
					'font-weight'     => '500',
					'font-style'      => 'normal',
					'line-height'     => '1.086em',
					'text-decoration' => 'none',
					'text-transform'  => 'none',
					'letter-spacing'  => '0px',
					'margin-top'      => '0.94em',
					'margin-bottom'   => '0.72em',
				),
				'h4'      => array(
					'title'           => esc_html__( 'Heading 4', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'tag H4', 'wabi-sabi' ) ),
					'font-family'     => 'sofia-pro,sans-serif',
					'font-size'       => '1.556em',
					'font-weight'     => '500',
					'font-style'      => 'normal',
					'line-height'     => '1.214em',
					'text-decoration' => 'none',
					'text-transform'  => 'none',
					'letter-spacing'  => '0px',
					'margin-top'      => '1.15em',
					'margin-bottom'   => '0.83em',
				),
				'h5'      => array(
					'title'           => esc_html__( 'Heading 5', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'tag H5', 'wabi-sabi' ) ),
					'font-family'     => 'sofia-pro,sans-serif',
					'font-size'       => '1.333em',
					'font-weight'     => '500',
					'font-style'      => 'normal',
					'line-height'     => '1.417em',
					'text-decoration' => 'none',
					'text-transform'  => 'none',
					'letter-spacing'  => '0px',
					'margin-top'      => '1.3em',
					'margin-bottom'   => '0.84em',
				),
				'h6'      => array(
					'title'           => esc_html__( 'Heading 6', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'tag H6', 'wabi-sabi' ) ),
					'font-family'     => 'sofia-pro,sans-serif',
					'font-size'       => '1.056em',
					'font-weight'     => '500',
					'font-style'      => 'normal',
					'line-height'     => '1.474em',
					'text-decoration' => 'none',
					'text-transform'  => 'none',
					'letter-spacing'  => '0px',
					'margin-top'      => '1.75em',
					'margin-bottom'   => '1.1em',
				),
				'logo'    => array(
					'title'           => esc_html__( 'Logo text', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'text of the logo', 'wabi-sabi' ) ),
					'font-family'     => 'sofia-pro,sans-serif',
					'font-size'       => '1.7em',
					'font-weight'     => '500',
					'font-style'      => 'normal',
					'line-height'     => '1.25em',
					'text-decoration' => 'none',
					'text-transform'  => 'none',
					'letter-spacing'  => '0px',
				),
				'button'  => array(
					'title'           => esc_html__( 'Buttons', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'buttons', 'wabi-sabi' ) ),
					'font-family'     => 'sofia-pro,sans-serif',
					'font-size'       => '16px',
					'font-weight'     => '500',
					'font-style'      => 'normal',
					'line-height'     => '21px',
					'text-decoration' => 'none',
					'text-transform'  => 'none',
					'letter-spacing'  => '0px',
				),
				'input'   => array(
					'title'           => esc_html__( 'Input fields', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'input fields, dropdowns and textareas', 'wabi-sabi' ) ),
					'font-family'     => 'inherit',
					'font-size'       => '16px',
					'font-weight'     => '300',
					'font-style'      => 'normal',
					'line-height'     => '1.5em',     // Attention! Firefox don't allow line-height less then 1.5em in the select
					'text-decoration' => 'none',
					'text-transform'  => 'none',
					'letter-spacing'  => '0.1px',
				),
				'info'    => array(
					'title'           => esc_html__( 'Post meta', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'post meta (author, categories, publish date, counters, share, etc.)', 'wabi-sabi' ) ),
					'font-family'     => 'inherit',
					'font-size'       => '14px',  // Old value '13px' don't allow using 'font zoom' in the custom blog items
					'font-weight'     => '300',
					'font-style'      => 'normal',
					'line-height'     => '1.5em',
					'text-decoration' => 'none',
					'text-transform'  => 'none',
					'letter-spacing'  => '0px',
					'margin-top'      => '0.4em',
					'margin-bottom'   => '',
				),
				'menu'    => array(
					'title'           => esc_html__( 'Main menu', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'main menu items', 'wabi-sabi' ) ),
					'font-family'     => 'sofia-pro,sans-serif',
					'font-size'       => '17px',
					'font-weight'     => '500',
					'font-style'      => 'normal',
					'line-height'     => '1.5em',
					'text-decoration' => 'none',
					'text-transform'  => 'none',
					'letter-spacing'  => '0px',
				),
				'submenu' => array(
					'title'           => esc_html__( 'Dropdown menu', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'dropdown menu items', 'wabi-sabi' ) ),
					'font-family'     => 'europa,sans-serif',
					'font-size'       => '15px',
					'font-weight'     => '400',
					'font-style'      => 'normal',
					'line-height'     => '1.5em',
					'text-decoration' => 'none',
					'text-transform'  => 'none',
					'letter-spacing'  => '0px',
				),
				'other' => array(
					'title'           => esc_html__( 'Other', 'wabi-sabi' ),
					'description'     => sprintf( $font_description, esc_html__( 'specific elements', 'wabi-sabi' ) ),
					'font-family'     => 'Lora,sans-serif',
				),
			)
		);

		// Font presets
		wabi_sabi_storage_set(
			'font_presets', array(
				'karla' => array(
								'title'  => esc_html__( 'Karla', 'wabi-sabi' ),
								'load_fonts' => array(
													// Google font
													array(
														'name'   => 'Dancing Script',
														'family' => 'fantasy',
														'link'   => '',
														'styles' => '300,400,700',
													),
													// Google font
													array(
														'name'   => 'Sansita Swashed',
														'family' => 'fantasy',
														'link'   => '',
														'styles' => '300,400,700',
													),
												),
								'theme_fonts' => array(
													'p'       => array(
														'font-family'     => '"Dancing Script",fantasy',
														'font-size'       => '1.25rem',
													),
													'post'    => array(
														'font-family'     => '',
													),
													'h1'      => array(
														'font-family'     => '"Sansita Swashed",fantasy',
														'font-size'       => '4em',
													),
													'h2'      => array(
														'font-family'     => '"Sansita Swashed",fantasy',
													),
													'h3'      => array(
														'font-family'     => '"Sansita Swashed",fantasy',
													),
													'h4'      => array(
														'font-family'     => '"Sansita Swashed",fantasy',
													),
													'h5'      => array(
														'font-family'     => '"Sansita Swashed",fantasy',
													),
													'h6'      => array(
														'font-family'     => '"Sansita Swashed",fantasy',
													),
													'logo'    => array(
														'font-family'     => '"Sansita Swashed",fantasy',
													),
													'button'  => array(
														'font-family'     => '"Sansita Swashed",fantasy',
													),
													'input'   => array(
														'font-family'     => 'inherit',
													),
													'info'    => array(
														'font-family'     => 'inherit',
													),
													'menu'    => array(
														'font-family'     => '"Sansita Swashed",fantasy',
													),
													'submenu' => array(
														'font-family'     => '"Sansita Swashed",fantasy',
													),
												),
							),
				'roboto' => array(
								'title'  => esc_html__( 'Roboto', 'wabi-sabi' ),
								'load_fonts' => array(
													// Google font
													array(
														'name'   => 'Noto Sans JP',
														'family' => 'serif',
														'link'   => '',
														'styles' => '300,300italic,400,400italic,700,700italic',
													),
													// Google font
													array(
														'name'   => 'Merriweather',
														'family' => 'sans-serif',
														'link'   => '',
														'styles' => '300,300italic,400,400italic,700,700italic',
													),
												),
								'theme_fonts' => array(
													'p'       => array(
														'font-family'     => '"Noto Sans JP",serif',
													),
													'post'    => array(
														'font-family'     => '',
													),
													'h1'      => array(
														'font-family'     => 'Merriweather,sans-serif',
													),
													'h2'      => array(
														'font-family'     => 'Merriweather,sans-serif',
													),
													'h3'      => array(
														'font-family'     => 'Merriweather,sans-serif',
													),
													'h4'      => array(
														'font-family'     => 'Merriweather,sans-serif',
													),
													'h5'      => array(
														'font-family'     => 'Merriweather,sans-serif',
													),
													'h6'      => array(
														'font-family'     => 'Merriweather,sans-serif',
													),
													'logo'    => array(
														'font-family'     => 'Merriweather,sans-serif',
													),
													'button'  => array(
														'font-family'     => 'Merriweather,sans-serif',
													),
													'input'   => array(
														'font-family'     => 'inherit',
													),
													'info'    => array(
														'font-family'     => 'inherit',
													),
													'menu'    => array(
														'font-family'     => 'Merriweather,sans-serif',
													),
													'submenu' => array(
														'font-family'     => 'Merriweather,sans-serif',
													),
												),
							),
				'garamond' => array(
								'title'  => esc_html__( 'Garamond', 'wabi-sabi' ),
								'load_fonts' => array(
													// Adobe font
													array(
														'name'   => 'Europe',
														'family' => 'sans-serif',
														'link'   => 'https://use.typekit.net/qmj1tmx.css',
														'styles' => '',
													),
													// Adobe font
													array(
														'name'   => 'Sofia Pro',
														'family' => 'sans-serif',
														'link'   => 'https://use.typekit.net/qmj1tmx.css',
														'styles' => '',
													),
												),
								'theme_fonts' => array(
													'p'       => array(
														'font-family'     => '"Sofia Pro",sans-serif',
													),
													'post'    => array(
														'font-family'     => '',
													),
													'h1'      => array(
														'font-family'     => 'Europe,sans-serif',
													),
													'h2'      => array(
														'font-family'     => 'Europe,sans-serif',
													),
													'h3'      => array(
														'font-family'     => 'Europe,sans-serif',
													),
													'h4'      => array(
														'font-family'     => 'Europe,sans-serif',
													),
													'h5'      => array(
														'font-family'     => 'Europe,sans-serif',
													),
													'h6'      => array(
														'font-family'     => 'Europe,sans-serif',
													),
													'logo'    => array(
														'font-family'     => 'Europe,sans-serif',
													),
													'button'  => array(
														'font-family'     => 'Europe,sans-serif',
													),
													'input'   => array(
														'font-family'     => 'inherit',
													),
													'info'    => array(
														'font-family'     => 'inherit',
													),
													'menu'    => array(
														'font-family'     => 'Europe,sans-serif',
													),
													'submenu' => array(
														'font-family'     => 'Europe,sans-serif',
													),
												),
							),
			)
		);
	}
}


//--------------------------------------------
// COLOR SCHEMES
//--------------------------------------------
if ( ! function_exists( 'wabi_sabi_skin_setup_schemes' ) ) {
	add_action( 'after_setup_theme', 'wabi_sabi_skin_setup_schemes', 1 );
	function wabi_sabi_skin_setup_schemes() {

		// Theme colors for customizer
		// Attention! Inner scheme must be last in the array below
		wabi_sabi_storage_set(
			'scheme_color_groups', array(
				'main'    => array(
					'title'       => esc_html__( 'Main', 'wabi-sabi' ),
					'description' => esc_html__( 'Colors of the main content area', 'wabi-sabi' ),
				),
				'alter'   => array(
					'title'       => esc_html__( 'Alter', 'wabi-sabi' ),
					'description' => esc_html__( 'Colors of the alternative blocks (sidebars, etc.)', 'wabi-sabi' ),
				),
				'extra'   => array(
					'title'       => esc_html__( 'Extra', 'wabi-sabi' ),
					'description' => esc_html__( 'Colors of the extra blocks (dropdowns, price blocks, table headers, etc.)', 'wabi-sabi' ),
				),
				'inverse' => array(
					'title'       => esc_html__( 'Inverse', 'wabi-sabi' ),
					'description' => esc_html__( 'Colors of the inverse blocks - when link color used as background of the block (dropdowns, blockquotes, etc.)', 'wabi-sabi' ),
				),
				'input'   => array(
					'title'       => esc_html__( 'Input', 'wabi-sabi' ),
					'description' => esc_html__( 'Colors of the form fields (text field, textarea, select, etc.)', 'wabi-sabi' ),
				),
			)
		);

		wabi_sabi_storage_set(
			'scheme_color_names', array(
				'bg_color'    => array(
					'title'       => esc_html__( 'Background color', 'wabi-sabi' ),
					'description' => esc_html__( 'Background color of this block in the normal state', 'wabi-sabi' ),
				),
				'bg_hover'    => array(
					'title'       => esc_html__( 'Background hover', 'wabi-sabi' ),
					'description' => esc_html__( 'Background color of this block in the hovered state', 'wabi-sabi' ),
				),
				'bd_color'    => array(
					'title'       => esc_html__( 'Border color', 'wabi-sabi' ),
					'description' => esc_html__( 'Border color of this block in the normal state', 'wabi-sabi' ),
				),
				'bd_hover'    => array(
					'title'       => esc_html__( 'Border hover', 'wabi-sabi' ),
					'description' => esc_html__( 'Border color of this block in the hovered state', 'wabi-sabi' ),
				),
				'text'        => array(
					'title'       => esc_html__( 'Text', 'wabi-sabi' ),
					'description' => esc_html__( 'Color of the text inside this block', 'wabi-sabi' ),
				),
				'text_dark'   => array(
					'title'       => esc_html__( 'Text dark', 'wabi-sabi' ),
					'description' => esc_html__( 'Color of the dark text (bold, header, etc.) inside this block', 'wabi-sabi' ),
				),
				'text_light'  => array(
					'title'       => esc_html__( 'Text light', 'wabi-sabi' ),
					'description' => esc_html__( 'Color of the light text (post meta, etc.) inside this block', 'wabi-sabi' ),
				),
				'text_link'   => array(
					'title'       => esc_html__( 'Link', 'wabi-sabi' ),
					'description' => esc_html__( 'Color of the links inside this block', 'wabi-sabi' ),
				),
				'text_hover'  => array(
					'title'       => esc_html__( 'Link hover', 'wabi-sabi' ),
					'description' => esc_html__( 'Color of the hovered state of links inside this block', 'wabi-sabi' ),
				),
				'text_link2'  => array(
					'title'       => esc_html__( 'Accent 2', 'wabi-sabi' ),
					'description' => esc_html__( 'Color of the accented texts (areas) inside this block', 'wabi-sabi' ),
				),
				'text_hover2' => array(
					'title'       => esc_html__( 'Accent 2 hover', 'wabi-sabi' ),
					'description' => esc_html__( 'Color of the hovered state of accented texts (areas) inside this block', 'wabi-sabi' ),
				),
				'text_link3'  => array(
					'title'       => esc_html__( 'Accent 3', 'wabi-sabi' ),
					'description' => esc_html__( 'Color of the other accented texts (buttons) inside this block', 'wabi-sabi' ),
				),
				'text_hover3' => array(
					'title'       => esc_html__( 'Accent 3 hover', 'wabi-sabi' ),
					'description' => esc_html__( 'Color of the hovered state of other accented texts (buttons) inside this block', 'wabi-sabi' ),
				),
			)
		);

		// Default values for each color scheme
		$schemes = array(

			// Color scheme: 'default'
			'default' => array(
				'title'    => esc_html__( 'Default', 'wabi-sabi' ),
				'internal' => true,
				'colors'   => array(

					// Whole block border and background
					'bg_color'         => '#EBEBEB', //
					'bd_color'         => '#CFCFCF', //

					// Text and links colors
					'text'             => '#535353', //
					'text_light'       => '#ABABAB', //
					'text_dark'        => '#060606', //
					'text_link'        => '#FA3B1E', //
					'text_hover'       => '#D51D01', //
					'text_link2'       => '#4734F7', //
					'text_hover2'      => '#2C18E8', //
					'text_link3'       => '#F3BC0C', //
					'text_hover3'      => '#D9A601', //

					// Alternative blocks (sidebar, tabs, alternative blocks, etc.)
					'alter_bg_color'   => '#ffffff', //
					'alter_bg_hover'   => '#DFDFDF', //
					'alter_bd_color'   => '#CFCFCF', //
					'alter_bd_hover'   => '#CCCCCC', //
					'alter_text'       => '#535353', //
					'alter_light'      => '#ABABAB', //
					'alter_dark'       => '#060606', //
					'alter_link'       => '#FA3B1E', //
					'alter_hover'      => '#D51D01', //
					'alter_link2'      => '#4734F7', //
					'alter_hover2'     => '#2C18E8', //
					'alter_link3'      => '#F3BC0C', //
					'alter_hover3'     => '#D9A601', //

					// Extra blocks (submenu, tabs, color blocks, etc.)
					'extra_bg_color'   => '#0F0E0E', //
					'extra_bg_hover'   => '#1E1D1D',
					'extra_bd_color'   => '#353535',
					'extra_bd_hover'   => '#434343',
					'extra_text'       => '#A3A3A3', //
					'extra_light'      => '#757575',
					'extra_dark'       => '#FCFCFC', //
					'extra_link'       => '#FA3B1E', //
					'extra_hover'      => '#FCFCFC', //
					'extra_link2'      => '#80d572',
					'extra_hover2'     => '#8be77c',
					'extra_link3'      => '#ddb837',
					'extra_hover3'     => '#eec432',

					// Input fields (form's fields and textarea)
					'input_bg_color'   => 'transparent', //
					'input_bg_hover'   => 'transparent', //
					'input_bd_color'   => '#CFCFCF', //
					'input_bd_hover'   => '#060606', //
					'input_text'       => '#535353', //
					'input_light'      => '#ABABAB', //
					'input_dark'       => '#060606', //

					// Inverse blocks (text and links on the 'text_link' background)
					'inverse_bd_color' => '#67bcc1',
					'inverse_bd_hover' => '#5aa4a9',
					'inverse_text'     => '#1d1d1d',
					'inverse_light'    => '#333333',
					'inverse_dark'     => '#060606', //
					'inverse_link'     => '#ffffff', //
					'inverse_hover'    => '#ffffff', //

					// Additional (skin-specific) colors.
					// Attention! Set of colors must be equal in all color schemes.
					//---> For example:
					//---> 'new_color1'         => '#rrggbb',
					//---> 'alter_new_color1'   => '#rrggbb',
					//---> 'inverse_new_color1' => '#rrggbb',
				),
			),

			// Color scheme: 'dark'
			'dark'    => array(
				'title'    => esc_html__( 'Dark', 'wabi-sabi' ),
				'internal' => true,
				'colors'   => array(

					// Whole block border and background
					'bg_color'         => '#202020', //
					'bd_color'         => '#353535', //

					// Text and links colors
					'text'             => '#A3A3A3', //
					'text_light'       => '#757575', //
					'text_dark'        => '#FCFCFC', //
					'text_link'        => '#FA3B1E', //
					'text_hover'       => '#D51D01', //
					'text_link2'       => '#4734F7', //
					'text_hover2'      => '#2C18E8', //
					'text_link3'       => '#F3BC0C', //
					'text_hover3'      => '#D9A601', //

					// Alternative blocks (sidebar, tabs, alternative blocks, etc.)
					'alter_bg_color'   => '#151515', //
					'alter_bg_hover'   => '#202020', //
					'alter_bd_color'   => '#353535', //
					'alter_bd_hover'   => '#434343', //
					'alter_text'       => '#A3A3A3', //
					'alter_light'      => '#757575', //
					'alter_dark'       => '#FCFCFC', //
					'alter_link'       => '#FA3B1E', //
					'alter_hover'      => '#D51D01', //
					'alter_link2'      => '#4734F7', //
					'alter_hover2'     => '#2C18E8', //
					'alter_link3'      => '#F3BC0C', //
					'alter_hover3'     => '#D9A601', //

					// Extra blocks (submenu, tabs, color blocks, etc.)
					'extra_bg_color'   => '#0F0E0E',
					'extra_bg_hover'   => '#1E1D1D',
					'extra_bd_color'   => '#353535',
					'extra_bd_hover'   => '#434343',
					'extra_text'       => '#757575',
					'extra_light'      => '#afafaf',
					'extra_dark'       => '#FCFCFC',
					'extra_link'       => '#FA3B1E',
					'extra_hover'      => '#FCFCFC',
					'extra_link2'      => '#80d572',
					'extra_hover2'     => '#8be77c',
					'extra_link3'      => '#ddb837',
					'extra_hover3'     => '#eec432',

					// Input fields (form's fields and textarea)
					'input_bg_color'   => 'transparent', //
					'input_bg_hover'   => 'transparent', //
					'input_bd_color'   => '#353535', //
					'input_bd_hover'   => '#353535', //
					'input_text'       => '#A3A3A3', //
					'input_light'      => '#757575', //
					'input_dark'       => '#ffffff',

					// Inverse blocks (text and links on the 'text_link' background)
					'inverse_bd_color' => '#e36650',
					'inverse_bd_hover' => '#cb5b47',
					'inverse_text'     => '#FCFCFC', //
					'inverse_light'    => '#6f6f6f',
					'inverse_dark'     => '#222733', //
					'inverse_link'     => '#ffffff', //
					'inverse_hover'    => '#222733', //

					// Additional (skin-specific) colors.
					// Attention! Set of colors must be equal in all color schemes.
					//---> For example:
					//---> 'new_color1'         => '#rrggbb',
					//---> 'alter_new_color1'   => '#rrggbb',
					//---> 'inverse_new_color1' => '#rrggbb',
				),
			),

			// Color scheme: 'default'
			'light' => array(
				'title'    => esc_html__( 'Light', 'wabi-sabi' ),
				'internal' => true,
				'colors'   => array(

					// Whole block border and background
					'bg_color'         => '#ffffff', //
					'bd_color'         => '#CFCFCF', //

					// Text and links colors
					'text'             => '#535353', //
					'text_light'       => '#ABABAB', //
					'text_dark'        => '#060606', //
					'text_link'        => '#FA3B1E', //
					'text_hover'       => '#D51D01', //
					'text_link2'       => '#4734F7', //
					'text_hover2'      => '#2C18E8', //
					'text_link3'       => '#F3BC0C', //
					'text_hover3'      => '#D9A601', //

					// Alternative blocks (sidebar, tabs, alternative blocks, etc.)
					'alter_bg_color'   => '#EBEBEB', //
					'alter_bg_hover'   => '#DFDFDF', //
					'alter_bd_color'   => '#CFCFCF', //
					'alter_bd_hover'   => '#CCCCCC', //
					'alter_text'       => '#535353', //
					'alter_light'      => '#ABABAB', //
					'alter_dark'       => '#060606', //
					'alter_link'       => '#FA3B1E', //
					'alter_hover'      => '#D51D01', //
					'alter_link2'      => '#4734F7', //
					'alter_hover2'     => '#2C18E8', //
					'alter_link3'      => '#F3BC0C', //
					'alter_hover3'     => '#D9A601', //

					// Extra blocks (submenu, tabs, color blocks, etc.)
					'extra_bg_color'   => '#0F0E0E', //
					'extra_bg_hover'   => '#1E1D1D',
					'extra_bd_color'   => '#353535',
					'extra_bd_hover'   => '#434343',
					'extra_text'       => '#A3A3A3', //
					'extra_light'      => '#757575',
					'extra_dark'       => '#FCFCFC', //
					'extra_link'       => '#FA3B1E', //
					'extra_hover'      => '#FCFCFC', //
					'extra_link2'      => '#80d572',
					'extra_hover2'     => '#8be77c',
					'extra_link3'      => '#ddb837',
					'extra_hover3'     => '#eec432',

					// Input fields (form's fields and textarea)
					'input_bg_color'   => 'transparent', //
					'input_bg_hover'   => 'transparent', //
					'input_bd_color'   => '#CFCFCF', //
					'input_bd_hover'   => '#060606', //
					'input_text'       => '#535353', //
					'input_light'      => '#ABABAB', //
					'input_dark'       => '#060606', //

					// Inverse blocks (text and links on the 'text_link' background)
					'inverse_bd_color' => '#67bcc1',
					'inverse_bd_hover' => '#5aa4a9',
					'inverse_text'     => '#1d1d1d',
					'inverse_light'    => '#333333',
					'inverse_dark'     => '#060606', //
					'inverse_link'     => '#ffffff', //
					'inverse_hover'    => '#ffffff', //

					// Additional (skin-specific) colors.
					// Attention! Set of colors must be equal in all color schemes.
					//---> For example:
					//---> 'new_color1'         => '#rrggbb',
					//---> 'alter_new_color1'   => '#rrggbb',
					//---> 'inverse_new_color1' => '#rrggbb',
				),
			),
			// Color scheme: 'default_digital'
			'default_digital' => array(
				'title'    => esc_html__( 'Default Digital', 'wabi-sabi' ),
				'internal' => true,
				'colors'   => array(

					// Whole block border and background
					'bg_color'         => '#EBEBEB', //
					'bd_color'         => '#D3DBE9', //

					// Text and links colors
					'text'             => '#535353', //
					'text_light'       => '#ABABAB', //
					'text_dark'        => '#060606', //
					'text_link'        => '#4B72FE', //
					'text_hover'       => '#2550E9', //
					'text_link2'       => '#FE884B', //
					'text_hover2'      => '#EB6D2C', //
					'text_link3'       => '#B74BFE', //
					'text_hover3'      => '#9A22E9', //

					// Alternative blocks (sidebar, tabs, alternative blocks, etc.)
					'alter_bg_color'   => '#ffffff', //
					'alter_bg_hover'   => '#DFDFDF', //
					'alter_bd_color'   => '#D3DBE9', //
					'alter_bd_hover'   => '#B9C5D9', //
					'alter_text'       => '#535353', //
					'alter_light'      => '#ABABAB', //
					'alter_dark'       => '#060606', //
					'alter_link'       => '#4B72FE', //
					'alter_hover'      => '#2550E9', //
					'alter_link2'      => '#FE884B', //
					'alter_hover2'     => '#EB6D2C', //
					'alter_link3'      => '#B74BFE', //
					'alter_hover3'     => '#9A22E9', //

					// Extra blocks (submenu, tabs, color blocks, etc.)
					'extra_bg_color'   => '#0F0E0E', //
					'extra_bg_hover'   => '#1E1D1D',
					'extra_bd_color'   => '#353535',
					'extra_bd_hover'   => '#434343',
					'extra_text'       => '#A3A3A3', //
					'extra_light'      => '#757575',
					'extra_dark'       => '#FCFCFC', //
					'extra_link'       => '#4B72FE', //
					'extra_hover'      => '#FCFCFC', //
					'extra_link2'      => '#80d572',
					'extra_hover2'     => '#8be77c',
					'extra_link3'      => '#ddb837',
					'extra_hover3'     => '#eec432',

					// Input fields (form's fields and textarea)
					'input_bg_color'   => 'transparent', //
					'input_bg_hover'   => 'transparent', //
					'input_bd_color'   => '#D3DBE9', //
					'input_bd_hover'   => '#B9C5D9', //
					'input_text'       => '#535353', //
					'input_light'      => '#ABABAB', //
					'input_dark'       => '#060606', //

					// Inverse blocks (text and links on the 'text_link' background)
					'inverse_bd_color' => '#67bcc1',
					'inverse_bd_hover' => '#5aa4a9',
					'inverse_text'     => '#1d1d1d',
					'inverse_light'    => '#333333',
					'inverse_dark'     => '#060606', //
					'inverse_link'     => '#ffffff', //
					'inverse_hover'    => '#ffffff', //

					// Additional (skin-specific) colors.
					// Attention! Set of colors must be equal in all color schemes.
					//---> For example:
					//---> 'new_color1'         => '#rrggbb',
					//---> 'alter_new_color1'   => '#rrggbb',
					//---> 'inverse_new_color1' => '#rrggbb',
				),
			),

			// Color scheme: 'dark_digital'
			'dark_digital'    => array(
				'title'    => esc_html__( 'Dark Digital', 'wabi-sabi' ),
				'internal' => true,
				'colors'   => array(

					// Whole block border and background
					'bg_color'         => '#202020', //
					'bd_color'         => '#353535', //

					// Text and links colors
					'text'             => '#A3A3A3', //
					'text_light'       => '#757575', //
					'text_dark'        => '#FCFCFC', //
					'text_link'        => '#4B72FE', //
					'text_hover'       => '#2550E9', //
					'text_link2'       => '#FE884B', //
					'text_hover2'      => '#EB6D2C', //
					'text_link3'       => '#B74BFE', //
					'text_hover3'      => '#9A22E9', //

					// Alternative blocks (sidebar, tabs, alternative blocks, etc.)
					'alter_bg_color'   => '#151515', //
					'alter_bg_hover'   => '#2B2B2B', //
					'alter_bd_color'   => '#353535', //
					'alter_bd_hover'   => '#434343', //
					'alter_text'       => '#A3A3A3', //
					'alter_light'      => '#757575', //
					'alter_dark'       => '#FCFCFC', //
					'alter_link'       => '#4B72FE', //
					'alter_hover'      => '#2550E9', //
					'alter_link2'      => '#FE884B', //
					'alter_hover2'     => '#EB6D2C', //
					'alter_link3'      => '#B74BFE', //
					'alter_hover3'     => '#9A22E9', //

					// Extra blocks (submenu, tabs, color blocks, etc.)
					'extra_bg_color'   => '#0F0E0E',
					'extra_bg_hover'   => '#1E1D1D',
					'extra_bd_color'   => '#353535',
					'extra_bd_hover'   => '#434343',
					'extra_text'       => '#757575',
					'extra_light'      => '#afafaf',
					'extra_dark'       => '#FCFCFC',
					'extra_link'       => '#4B72FE',
					'extra_hover'      => '#FCFCFC',
					'extra_link2'      => '#80d572',
					'extra_hover2'     => '#8be77c',
					'extra_link3'      => '#ddb837',
					'extra_hover3'     => '#eec432',

					// Input fields (form's fields and textarea)
					'input_bg_color'   => 'transparent', //
					'input_bg_hover'   => 'transparent', //
					'input_bd_color'   => '#353535', //
					'input_bd_hover'   => '#353535', //
					'input_text'       => '#A3A3A3', //
					'input_light'      => '#757575', //
					'input_dark'       => '#ffffff',

					// Inverse blocks (text and links on the 'text_link' background)
					'inverse_bd_color' => '#e36650',
					'inverse_bd_hover' => '#cb5b47',
					'inverse_text'     => '#FCFCFC', //
					'inverse_light'    => '#6f6f6f',
					'inverse_dark'     => '#222733', //
					'inverse_link'     => '#ffffff', //
					'inverse_hover'    => '#222733', //

					// Additional (skin-specific) colors.
					// Attention! Set of colors must be equal in all color schemes.
					//---> For example:
					//---> 'new_color1'         => '#rrggbb',
					//---> 'alter_new_color1'   => '#rrggbb',
					//---> 'inverse_new_color1' => '#rrggbb',
				),
			),

			// Color scheme: 'default_digital'
			'light_digital' => array(
				'title'    => esc_html__( 'Light Digital', 'wabi-sabi' ),
				'internal' => true,
				'colors'   => array(

					// Whole block border and background
					'bg_color'         => '#ffffff', //
					'bd_color'         => '#D3DBE9', //

					// Text and links colors
					'text'             => '#535353', //
					'text_light'       => '#ABABAB', //
					'text_dark'        => '#060606', //
					'text_link'        => '#4B72FE', //
					'text_hover'       => '#2550E9', //
					'text_link2'       => '#FE884B', //
					'text_hover2'      => '#EB6D2C', //
					'text_link3'       => '#B74BFE', //
					'text_hover3'      => '#9A22E9', //

					// Alternative blocks (sidebar, tabs, alternative blocks, etc.)
					'alter_bg_color'   => '#EBEBEB', //
					'alter_bg_hover'   => '#DFDFDF', //
					'alter_bd_color'   => '#D3DBE9', //
					'alter_bd_hover'   => '#B9C5D9', //
					'alter_text'       => '#535353', //
					'alter_light'      => '#ABABAB', //
					'alter_dark'       => '#060606', //
					'alter_link'       => '#4B72FE', //
					'alter_hover'      => '#2550E9', //
					'alter_link2'      => '#FE884B', //
					'alter_hover2'     => '#EB6D2C', //
					'alter_link3'      => '#B74BFE', //
					'alter_hover3'     => '#9A22E9', //

					// Extra blocks (submenu, tabs, color blocks, etc.)
					'extra_bg_color'   => '#0F0E0E', //
					'extra_bg_hover'   => '#1E1D1D',
					'extra_bd_color'   => '#353535',
					'extra_bd_hover'   => '#434343',
					'extra_text'       => '#A3A3A3', //
					'extra_light'      => '#757575',
					'extra_dark'       => '#FCFCFC', //
					'extra_link'       => '#4B72FE', //
					'extra_hover'      => '#FCFCFC', //
					'extra_link2'      => '#80d572',
					'extra_hover2'     => '#8be77c',
					'extra_link3'      => '#ddb837',
					'extra_hover3'     => '#eec432',

					// Input fields (form's fields and textarea)
					'input_bg_color'   => 'transparent', //
					'input_bg_hover'   => 'transparent', //
					'input_bd_color'   => '#D3DBE9', //
					'input_bd_hover'   => '#B9C5D9', //
					'input_text'       => '#535353', //
					'input_light'      => '#ABABAB', //
					'input_dark'       => '#060606', //

					// Inverse blocks (text and links on the 'text_link' background)
					'inverse_bd_color' => '#67bcc1',
					'inverse_bd_hover' => '#5aa4a9',
					'inverse_text'     => '#1d1d1d',
					'inverse_light'    => '#333333',
					'inverse_dark'     => '#060606', //
					'inverse_link'     => '#ffffff', //
					'inverse_hover'    => '#ffffff', //

					// Additional (skin-specific) colors.
					// Attention! Set of colors must be equal in all color schemes.
					//---> For example:
					//---> 'new_color1'         => '#rrggbb',
					//---> 'alter_new_color1'   => '#rrggbb',
					//---> 'inverse_new_color1' => '#rrggbb',
				),
			),
			// Color scheme: 'default_gentle'
			'default_gentle' => array(
				'title'    => esc_html__( 'Default Gentle', 'wabi-sabi' ),
				'internal' => true,
				'colors'   => array(

					// Whole block border and background
					'bg_color'         => '#ECE5D8', //
					'bd_color'         => '#DBD1BF', //

					// Text and links colors
					'text'             => '#747271', //
					'text_light'       => '#BBB7B1', //
					'text_dark'        => '#332C26', //
					'text_link'        => '#B58C67', //
					'text_hover'       => '#A87A51', //
					'text_link2'       => '#9A3A18', //
					'text_hover2'      => '#802403', //
					'text_link3'       => '#576E54', //
					'text_hover3'      => '#415E3D', //

					// Alternative blocks (sidebar, tabs, alternative blocks, etc.)
					'alter_bg_color'   => '#F4F0EA', //
					'alter_bg_hover'   => '#E6DECF', //
					'alter_bd_color'   => '#DBD1BF', //
					'alter_bd_hover'   => '#D1C3AA', //
					'alter_text'       => '#747271', //
					'alter_light'      => '#BBB7B1', //
					'alter_dark'       => '#332C26', //
					'alter_link'       => '#B58C67', //
					'alter_hover'      => '#A87A51', //
					'alter_link2'      => '#9A3A18', //
					'alter_hover2'     => '#802403', //
					'alter_link3'      => '#576E54', //
					'alter_hover3'     => '#415E3D', //

					// Extra blocks (submenu, tabs, color blocks, etc.)
					'extra_bg_color'   => '#0F0E0E', //
					'extra_bg_hover'   => '#1E1D1D',
					'extra_bd_color'   => '#2D2D2D',
					'extra_bd_hover'   => '#3E3E3E',
					'extra_text'       => '#ABABAB', //
					'extra_light'      => '#777777',
					'extra_dark'       => '#F1EDE7', //
					'extra_link'       => '#B58C67', //
					'extra_hover'      => '#F1EDE7', //
					'extra_link2'      => '#80d572',
					'extra_hover2'     => '#8be77c',
					'extra_link3'      => '#ddb837',
					'extra_hover3'     => '#eec432',

					// Input fields (form's fields and textarea)
					'input_bg_color'   => 'transparent', //
					'input_bg_hover'   => 'transparent', //
					'input_bd_color'   => '#DBD1BF', //
					'input_bd_hover'   => '#D1C3AA', //
					'input_text'       => '#747271', //
					'input_light'      => '#BBB7B1', //
					'input_dark'       => '#332C26', //

					// Inverse blocks (text and links on the 'text_link' background)
					'inverse_bd_color' => '#67bcc1',
					'inverse_bd_hover' => '#5aa4a9',
					'inverse_text'     => '#1d1d1d',
					'inverse_light'    => '#333333',
					'inverse_dark'     => '#332C26', //
					'inverse_link'     => '#ffffff', //
					'inverse_hover'    => '#ffffff', //

					// Additional (skin-specific) colors.
					// Attention! Set of colors must be equal in all color schemes.
					//---> For example:
					//---> 'new_color1'         => '#rrggbb',
					//---> 'alter_new_color1'   => '#rrggbb',
					//---> 'inverse_new_color1' => '#rrggbb',
				),
			),

			// Color scheme: 'dark_gentle'
			'dark_gentle'    => array(
				'title'    => esc_html__( 'Dark Gentle', 'wabi-sabi' ),
				'internal' => true,
				'colors'   => array(

					// Whole block border and background
					'bg_color'         => '#202020', //
					'bd_color'         => '#2D2D2D', //

					// Text and links colors
					'text'             => '#A3A3A3', //
					'text_light'       => '#777777', //
					'text_dark'        => '#F1EDE7', //
					'text_link'        => '#B58C67', //
					'text_hover'       => '#A87A51', //
					'text_link2'       => '#9A3A18', //
					'text_hover2'      => '#802403', //
					'text_link3'       => '#576E54', //
					'text_hover3'      => '#415E3D', //

					// Alternative blocks (sidebar, tabs, alternative blocks, etc.)
					'alter_bg_color'   => '#151515', //
					'alter_bg_hover'   => '#202020', //
					'alter_bd_color'   => '#2D2D2D', //
					'alter_bd_hover'   => '#3E3E3E', //
					'alter_text'       => '#A3A3A3', //
					'alter_light'      => '#777777', //
					'alter_dark'       => '#F1EDE7', //
					'alter_link'       => '#B58C67', //
					'alter_hover'      => '#A87A51', //
					'alter_link2'      => '#9A3A18', //
					'alter_hover2'     => '#802403', //
					'alter_link3'      => '#576E54', //
					'alter_hover3'     => '#415E3D', //

					// Extra blocks (submenu, tabs, color blocks, etc.)
					'extra_bg_color'   => '#0F0E0E',
					'extra_bg_hover'   => '#1E1D1D',
					'extra_bd_color'   => '#2D2D2D',
					'extra_bd_hover'   => '#3E3E3E',
					'extra_text'       => '#777777',
					'extra_light'      => '#afafaf',
					'extra_dark'       => '#F1EDE7',
					'extra_link'       => '#B58C67',
					'extra_hover'      => '#F1EDE7',
					'extra_link2'      => '#80d572',
					'extra_hover2'     => '#8be77c',
					'extra_link3'      => '#ddb837',
					'extra_hover3'     => '#eec432',

					// Input fields (form's fields and textarea)
					'input_bg_color'   => 'transparent', //
					'input_bg_hover'   => 'transparent', //
					'input_bd_color'   => '#2D2D2D', //
					'input_bd_hover'   => '#3E3E3E', //
					'input_text'       => '#A3A3A3', //
					'input_light'      => '#777777', //
					'input_dark'       => '#ffffff',

					// Inverse blocks (text and links on the 'text_link' background)
					'inverse_bd_color' => '#e36650',
					'inverse_bd_hover' => '#cb5b47',
					'inverse_text'     => '#F1EDE7', //
					'inverse_light'    => '#6f6f6f',
					'inverse_dark'     => '#222733', //
					'inverse_link'     => '#ffffff', //
					'inverse_hover'    => '#222733', //

					// Additional (skin-specific) colors.
					// Attention! Set of colors must be equal in all color schemes.
					//---> For example:
					//---> 'new_color1'         => '#rrggbb',
					//---> 'alter_new_color1'   => '#rrggbb',
					//---> 'inverse_new_color1' => '#rrggbb',
				),
			),

			// Color scheme: 'default_gentle'
			'light_gentle' => array(
				'title'    => esc_html__( 'Light Gentle', 'wabi-sabi' ),
				'internal' => true,
				'colors'   => array(

					// Whole block border and background
					'bg_color'         => '#F4F0EA', //
					'bd_color'         => '#DBD1BF', //

					// Text and links colors
					'text'             => '#747271', //
					'text_light'       => '#BBB7B1', //
					'text_dark'        => '#332C26', //
					'text_link'        => '#B58C67', //
					'text_hover'       => '#A87A51', //
					'text_link2'       => '#9A3A18', //
					'text_hover2'      => '#802403', //
					'text_link3'       => '#576E54', //
					'text_hover3'      => '#415E3D', //

					// Alternative blocks (sidebar, tabs, alternative blocks, etc.)
					'alter_bg_color'   => '#ECE5D8', //
					'alter_bg_hover'   => '#E6DECF', //
					'alter_bd_color'   => '#DBD1BF', //
					'alter_bd_hover'   => '#D1C3AA', //
					'alter_text'       => '#747271', //
					'alter_light'      => '#BBB7B1', //
					'alter_dark'       => '#332C26', //
					'alter_link'       => '#B58C67', //
					'alter_hover'      => '#A87A51', //
					'alter_link2'      => '#9A3A18', //
					'alter_hover2'     => '#802403', //
					'alter_link3'      => '#576E54', //
					'alter_hover3'     => '#415E3D', //

					// Extra blocks (submenu, tabs, color blocks, etc.)
					'extra_bg_color'   => '#0F0E0E', //
					'extra_bg_hover'   => '#1E1D1D',
					'extra_bd_color'   => '#2D2D2D',
					'extra_bd_hover'   => '#3E3E3E',
					'extra_text'       => '#ABABAB', //
					'extra_light'      => '#777777',
					'extra_dark'       => '#F1EDE7', //
					'extra_link'       => '#B58C67', //
					'extra_hover'      => '#F1EDE7', //
					'extra_link2'      => '#80d572',
					'extra_hover2'     => '#8be77c',
					'extra_link3'      => '#ddb837',
					'extra_hover3'     => '#eec432',

					// Input fields (form's fields and textarea)
					'input_bg_color'   => 'transparent', //
					'input_bg_hover'   => 'transparent', //
					'input_bd_color'   => '#DBD1BF', //
					'input_bd_hover'   => '#D1C3AA', //
					'input_text'       => '#747271', //
					'input_light'      => '#BBB7B1', //
					'input_dark'       => '#332C26', //

					// Inverse blocks (text and links on the 'text_link' background)
					'inverse_bd_color' => '#67bcc1',
					'inverse_bd_hover' => '#5aa4a9',
					'inverse_text'     => '#1d1d1d',
					'inverse_light'    => '#333333',
					'inverse_dark'     => '#332C26', //
					'inverse_link'     => '#ffffff', //
					'inverse_hover'    => '#ffffff', //

					// Additional (skin-specific) colors.
					// Attention! Set of colors must be equal in all color schemes.
					//---> For example:
					//---> 'new_color1'         => '#rrggbb',
					//---> 'alter_new_color1'   => '#rrggbb',
					//---> 'inverse_new_color1' => '#rrggbb',
				),
			),
			// Color scheme: 'default_bright'
			'default_bright' => array(
				'title'    => esc_html__( 'Default Bright', 'wabi-sabi' ),
				'internal' => true,
				'colors'   => array(

					// Whole block border and background
					'bg_color'         => '#ECE5D8', //
					'bd_color'         => '#D5CDC3', //

					// Text and links colors
					'text'             => '#80786E', //
					'text_light'       => '#BFB9B1', //
					'text_dark'        => '#0B0500', //
					'text_link'        => '#FE330A', //
					'text_hover'       => '#DE2500', //
					'text_link2'       => '#FF9831', //
					'text_hover2'      => '#F18213', //
					'text_link3'       => '#D84CA0', //
					'text_hover3'      => '#BF207F', //

					// Alternative blocks (sidebar, tabs, alternative blocks, etc.)
					'alter_bg_color'   => '#EFEAE3', //
					'alter_bg_hover'   => '#D1C9BF', //
					'alter_bd_color'   => '#D5CDC3', //
					'alter_bd_hover'   => '#BEB4A8', //
					'alter_text'       => '#80786E', //
					'alter_light'      => '#BFB9B1', //
					'alter_dark'       => '#0B0500', //
					'alter_link'       => '#FE330A', //
					'alter_hover'      => '#DE2500', //
					'alter_link2'      => '#FF9831', //
					'alter_hover2'     => '#F18213', //
					'alter_link3'      => '#D84CA0', //
					'alter_hover3'     => '#BF207F', //

					// Extra blocks (submenu, tabs, color blocks, etc.)
					'extra_bg_color'   => '#0F0E0E', //
					'extra_bg_hover'   => '#1E1D1D',
					'extra_bd_color'   => '#333131',
					'extra_bd_hover'   => '#4B4A4A',
					'extra_text'       => '#A3A3A3', //
					'extra_light'      => '#757575',
					'extra_dark'       => '#FCFCFC', //
					'extra_link'       => '#FE330A', //
					'extra_hover'      => '#FCFCFC', //
					'extra_link2'      => '#80d572',
					'extra_hover2'     => '#8be77c',
					'extra_link3'      => '#ddb837',
					'extra_hover3'     => '#eec432',

					// Input fields (form's fields and textarea)
					'input_bg_color'   => 'transparent', //
					'input_bg_hover'   => 'transparent', //
					'input_bd_color'   => '#D5CDC3', //
					'input_bd_hover'   => '#BEB4A8', //
					'input_text'       => '#80786E', //
					'input_light'      => '#BFB9B1', //
					'input_dark'       => '#0B0500', //

					// Inverse blocks (text and links on the 'text_link' background)
					'inverse_bd_color' => '#67bcc1',
					'inverse_bd_hover' => '#5aa4a9',
					'inverse_text'     => '#1d1d1d',
					'inverse_light'    => '#333333',
					'inverse_dark'     => '#0B0500', //
					'inverse_link'     => '#ffffff', //
					'inverse_hover'    => '#ffffff', //

					// Additional (skin-specific) colors.
					// Attention! Set of colors must be equal in all color schemes.
					//---> For example:
					//---> 'new_color1'         => '#rrggbb',
					//---> 'alter_new_color1'   => '#rrggbb',
					//---> 'inverse_new_color1' => '#rrggbb',
				),
			),

			// Color scheme: 'dark_bright'
			'dark_bright'    => array(
				'title'    => esc_html__( 'Dark Bright', 'wabi-sabi' ),
				'internal' => true,
				'colors'   => array(

					// Whole block border and background
					'bg_color'         => '#100E0E', //
					'bd_color'         => '#333131', //

					// Text and links colors
					'text'             => '#A3A3A3', //
					'text_light'       => '#757575', //
					'text_dark'        => '#FCFCFC', //
					'text_link'        => '#FE330A', //
					'text_hover'       => '#DE2500', //
					'text_link2'       => '#FF9831', //
					'text_hover2'      => '#F18213', //
					'text_link3'       => '#D84CA0', //
					'text_hover3'      => '#BF207F', //

					// Alternative blocks (sidebar, tabs, alternative blocks, etc.)
					'alter_bg_color'   => '#1C1A19', //
					'alter_bg_hover'   => '#2A2726', //
					'alter_bd_color'   => '#333131', //
					'alter_bd_hover'   => '#4B4A4A', //
					'alter_text'       => '#A3A3A3', //
					'alter_light'      => '#757575', //
					'alter_dark'       => '#FCFCFC', //
					'alter_link'       => '#FE330A', //
					'alter_hover'      => '#DE2500', //
					'alter_link2'      => '#FF9831', //
					'alter_hover2'     => '#F18213', //
					'alter_link3'      => '#D84CA0', //
					'alter_hover3'     => '#BF207F', //

					// Extra blocks (submenu, tabs, color blocks, etc.)
					'extra_bg_color'   => '#0F0E0E',
					'extra_bg_hover'   => '#1E1D1D',
					'extra_bd_color'   => '#333131',
					'extra_bd_hover'   => '#4B4A4A',
					'extra_text'       => '#A3A3A3',
					'extra_light'      => '#757575',
					'extra_dark'       => '#FCFCFC',
					'extra_link'       => '#FE330A',
					'extra_hover'      => '#FCFCFC',
					'extra_link2'      => '#80d572',
					'extra_hover2'     => '#8be77c',
					'extra_link3'      => '#ddb837',
					'extra_hover3'     => '#eec432',

					// Input fields (form's fields and textarea)
					'input_bg_color'   => 'transparent', //
					'input_bg_hover'   => 'transparent', //
					'input_bd_color'   => '#333131', //
					'input_bd_hover'   => '#4B4A4A', //
					'input_text'       => '#A3A3A3', //
					'input_light'      => '#757575', //
					'input_dark'       => '#ffffff',

					// Inverse blocks (text and links on the 'text_link' background)
					'inverse_bd_color' => '#e36650',
					'inverse_bd_hover' => '#cb5b47',
					'inverse_text'     => '#FCFCFC', //
					'inverse_light'    => '#6f6f6f',
					'inverse_dark'     => '#222733', //
					'inverse_link'     => '#ffffff', //
					'inverse_hover'    => '#222733', //

					// Additional (skin-specific) colors.
					// Attention! Set of colors must be equal in all color schemes.
					//---> For example:
					//---> 'new_color1'         => '#rrggbb',
					//---> 'alter_new_color1'   => '#rrggbb',
					//---> 'inverse_new_color1' => '#rrggbb',
				),
			),

			// Color scheme: 'default_bright'
			'light_bright' => array(
				'title'    => esc_html__( 'Light Bright', 'wabi-sabi' ),
				'internal' => true,
				'colors'   => array(

					// Whole block border and background
					'bg_color'         => '#EFEAE3', //
					'bd_color'         => '#D5CDC3', //

					// Text and links colors
					'text'             => '#80786E', //
					'text_light'       => '#BFB9B1', //
					'text_dark'        => '#0B0500', //
					'text_link'        => '#FE330A', //
					'text_hover'       => '#DE2500', //
					'text_link2'       => '#FF9831', //
					'text_hover2'      => '#F18213', //
					'text_link3'       => '#D84CA0', //
					'text_hover3'      => '#BF207F', //

					// Alternative blocks (sidebar, tabs, alternative blocks, etc.)
					'alter_bg_color'   => '#ECE5D8', //
					'alter_bg_hover'   => '#D1C9BF', //
					'alter_bd_color'   => '#D5CDC3', //
					'alter_bd_hover'   => '#BEB4A8', //
					'alter_text'       => '#80786E', //
					'alter_light'      => '#BFB9B1', //
					'alter_dark'       => '#0B0500', //
					'alter_link'       => '#FE330A', //
					'alter_hover'      => '#DE2500', //
					'alter_link2'      => '#FF9831', //
					'alter_hover2'     => '#F18213', //
					'alter_link3'      => '#D84CA0', //
					'alter_hover3'     => '#BF207F', //

					// Extra blocks (submenu, tabs, color blocks, etc.)
					'extra_bg_color'   => '#0F0E0E', //
					'extra_bg_hover'   => '#1E1D1D',
					'extra_bd_color'   => '#333131',
					'extra_bd_hover'   => '#4B4A4A',
					'extra_text'       => '#A3A3A3', //
					'extra_light'      => '#757575',
					'extra_dark'       => '#FCFCFC', //
					'extra_link'       => '#FE330A', //
					'extra_hover'      => '#FCFCFC', //
					'extra_link2'      => '#80d572',
					'extra_hover2'     => '#8be77c',
					'extra_link3'      => '#ddb837',
					'extra_hover3'     => '#eec432',

					// Input fields (form's fields and textarea)
					'input_bg_color'   => 'transparent', //
					'input_bg_hover'   => 'transparent', //
					'input_bd_color'   => '#D5CDC3', //
					'input_bd_hover'   => '#BEB4A8', //
					'input_text'       => '#80786E', //
					'input_light'      => '#BFB9B1', //
					'input_dark'       => '#0B0500', //

					// Inverse blocks (text and links on the 'text_link' background)
					'inverse_bd_color' => '#67bcc1',
					'inverse_bd_hover' => '#5aa4a9',
					'inverse_text'     => '#1d1d1d',
					'inverse_light'    => '#333333',
					'inverse_dark'     => '#0B0500', //
					'inverse_link'     => '#ffffff', //
					'inverse_hover'    => '#ffffff', //

					// Additional (skin-specific) colors.
					// Attention! Set of colors must be equal in all color schemes.
					//---> For example:
					//---> 'new_color1'         => '#rrggbb',
					//---> 'alter_new_color1'   => '#rrggbb',
					//---> 'inverse_new_color1' => '#rrggbb',
				),
			),
		);
		wabi_sabi_storage_set( 'schemes', $schemes );
		wabi_sabi_storage_set( 'schemes_original', $schemes );

		// Add names of additional colors
		//---> For example:
		//---> wabi_sabi_storage_set_array( 'scheme_color_names', 'new_color1', array(
		//---> 	'title'       => __( 'New color 1', 'wabi-sabi' ),
		//---> 	'description' => __( 'Description of the new color 1', 'wabi-sabi' ),
		//---> ) );


		// Additional colors for each scheme
		// Parameters:	'color' - name of the color from the scheme that should be used as source for the transformation
		//				'alpha' - to make color transparent (0.0 - 1.0)
		//				'hue', 'saturation', 'brightness' - inc/dec value for each color's component
		wabi_sabi_storage_set(
			'scheme_colors_add', array(
				'bg_color_0'        => array(
					'color' => 'bg_color',
					'alpha' => 0,
				),
				'bg_color_02'       => array(
					'color' => 'bg_color',
					'alpha' => 0.2,
				),
				'bg_color_07'       => array(
					'color' => 'bg_color',
					'alpha' => 0.7,
				),
				'bg_color_08'       => array(
					'color' => 'bg_color',
					'alpha' => 0.8,
				),
				'bg_color_09'       => array(
					'color' => 'bg_color',
					'alpha' => 0.9,
				),
				'alter_bg_color_07' => array(
					'color' => 'alter_bg_color',
					'alpha' => 0.7,
				),
				'alter_bg_color_08' => array(
					'color' => 'alter_bg_color',
					'alpha' => 0.7,
				),
				'alter_bg_color_04' => array(
					'color' => 'alter_bg_color',
					'alpha' => 0.4,
				),
				'alter_bg_color_00' => array(
					'color' => 'alter_bg_color',
					'alpha' => 0,
				),
				'alter_bg_color_02' => array(
					'color' => 'alter_bg_color',
					'alpha' => 0.2,
				),
				'alter_bd_color_02' => array(
					'color' => 'alter_bd_color',
					'alpha' => 0.2,
				),
                'alter_dark_015'     => array(
                    'color' => 'alter_dark',
                    'alpha' => 0.15,
                ),
                'alter_dark_02'     => array(
                    'color' => 'alter_dark',
                    'alpha' => 0.2,
                ),
                'alter_dark_05'     => array(
                    'color' => 'alter_dark',
                    'alpha' => 0.5,
                ),
                'alter_dark_08'     => array(
                    'color' => 'alter_dark',
                    'alpha' => 0.8,
                ),
				'alter_link_02'     => array(
					'color' => 'alter_link',
					'alpha' => 0.2,
				),
				'alter_link_07'     => array(
					'color' => 'alter_link',
					'alpha' => 0.7,
				),
				'extra_bg_color_05' => array(
					'color' => 'extra_bg_color',
					'alpha' => 0.5,
				),
				'extra_bg_color_07' => array(
					'color' => 'extra_bg_color',
					'alpha' => 0.7,
				),
				'extra_link_02'     => array(
					'color' => 'extra_link',
					'alpha' => 0.2,
				),
				'extra_link_07'     => array(
					'color' => 'extra_link',
					'alpha' => 0.7,
				),
                'text_dark_003'      => array(
                    'color' => 'text_dark',
                    'alpha' => 0.03,
                ),
                'text_dark_005'      => array(
                    'color' => 'text_dark',
                    'alpha' => 0.05,
                ),
                'text_dark_008'      => array(
                    'color' => 'text_dark',
                    'alpha' => 0.08,
                ),
				'text_dark_015'      => array(
					'color' => 'text_dark',
					'alpha' => 0.15,
				),
				'text_dark_02'      => array(
					'color' => 'text_dark',
					'alpha' => 0.2,
				),
                'text_dark_03'      => array(
                    'color' => 'text_dark',
                    'alpha' => 0.3,
                ),
                'text_dark_05'      => array(
                    'color' => 'text_dark',
                    'alpha' => 0.5,
                ),
				'text_dark_07'      => array(
					'color' => 'text_dark',
					'alpha' => 0.7,
				),
                'text_dark_08'      => array(
                    'color' => 'text_dark',
                    'alpha' => 0.8,
                ),
                'text_link_007'      => array(
                    'color' => 'text_link',
                    'alpha' => 0.07,
                ),
				'text_link_02'      => array(
					'color' => 'text_link',
					'alpha' => 0.2,
				),
                'text_link_03'      => array(
                    'color' => 'text_link',
                    'alpha' => 0.3,
                ),
				'text_link_04'      => array(
					'color' => 'text_link',
					'alpha' => 0.4,
				),
				'text_link_07'      => array(
					'color' => 'text_link',
					'alpha' => 0.7,
				),
				'text_link2_08'      => array(
                    'color' => 'text_link2',
                    'alpha' => 0.8,
                ),
                'text_link2_007'      => array(
                    'color' => 'text_link2',
                    'alpha' => 0.07,
                ),
				'text_link2_02'      => array(
					'color' => 'text_link2',
					'alpha' => 0.2,
				),
                'text_link2_03'      => array(
                    'color' => 'text_link2',
                    'alpha' => 0.3,
                ),
				'text_link2_05'      => array(
					'color' => 'text_link2',
					'alpha' => 0.5,
				),
                'text_link3_007'      => array(
                    'color' => 'text_link3',
                    'alpha' => 0.07,
                ),
				'text_link3_02'      => array(
					'color' => 'text_link3',
					'alpha' => 0.2,
				),
                'text_link3_03'      => array(
                    'color' => 'text_link3',
                    'alpha' => 0.3,
                ),
                'inverse_text_03'      => array(
                    'color' => 'inverse_text',
                    'alpha' => 0.3,
                ),
                'inverse_link_08'      => array(
                    'color' => 'inverse_link',
                    'alpha' => 0.8,
                ),
                'inverse_hover_08'      => array(
                    'color' => 'inverse_hover',
                    'alpha' => 0.8,
                ),
				'text_dark_blend'   => array(
					'color'      => 'text_dark',
					'hue'        => 2,
					'saturation' => -5,
					'brightness' => 5,
				),
				'text_link_blend'   => array(
					'color'      => 'text_link',
					'hue'        => 2,
					'saturation' => -5,
					'brightness' => 5,
				),
				'alter_link_blend'  => array(
					'color'      => 'alter_link',
					'hue'        => 2,
					'saturation' => -5,
					'brightness' => 5,
				),
			)
		);

		// Simple scheme editor: lists the colors to edit in the "Simple" mode.
		// For each color you can set the array of 'slave' colors and brightness factors that are used to generate new values,
		// when 'main' color is changed
		// Leave 'slave' arrays empty if your scheme does not have a color dependency
		wabi_sabi_storage_set(
			'schemes_simple', array(
				'text_link'        => array(),
				'text_hover'       => array(),
				'text_link2'       => array(),
				'text_hover2'      => array(),
				'text_link3'       => array(),
				'text_hover3'      => array(),
				'alter_link'       => array(),
				'alter_hover'      => array(),
				'alter_link2'      => array(),
				'alter_hover2'     => array(),
				'alter_link3'      => array(),
				'alter_hover3'     => array(),
				'extra_link'       => array(),
				'extra_hover'      => array(),
				'extra_link2'      => array(),
				'extra_hover2'     => array(),
				'extra_link3'      => array(),
				'extra_hover3'     => array(),
			)
		);

		// Parameters to set order of schemes in the css
		wabi_sabi_storage_set(
			'schemes_sorted', array(
				'color_scheme',
				'header_scheme',
				'menu_scheme',
				'sidebar_scheme',
				'footer_scheme',
			)
		);

		// Color presets
		wabi_sabi_storage_set(
			'color_presets', array(
				'autumn' => array(
								'title'  => esc_html__( 'Autumn', 'wabi-sabi' ),
								'colors' => array(
												'default' => array(
																	'text_link'  => '#d83938',
																	'text_hover' => '#f2b232',
																	),
												'dark' => array(
																	'text_link'  => '#d83938',
																	'text_hover' => '#f2b232',
																	)
												)
							),
				'green' => array(
								'title'  => esc_html__( 'Natural Green', 'wabi-sabi' ),
								'colors' => array(
												'default' => array(
																	'text_link'  => '#75ac78',
																	'text_hover' => '#378e6d',
																	),
												'dark' => array(
																	'text_link'  => '#75ac78',
																	'text_hover' => '#378e6d',
																	)
												)
							),
			)
		);
	}
}

// Enqueue clone specific style
if ( ! function_exists( 'wabi_sabi_clone_frontend_scripts' ) ) {
	add_action( 'wp_enqueue_scripts', 'wabi_sabi_clone_frontend_scripts', 2150 );
	function wabi_sabi_clone_frontend_scripts() {
		$wabi_sabi_url = wabi_sabi_get_file_url( wabi_sabi_skins_get_current_skin_dir() . 'extra-styles.css' );
		if ( '' != $wabi_sabi_url ) {
			wp_enqueue_style( 'wabi_sabi-extra-styles-' . esc_attr( wabi_sabi_skins_get_current_skin_name() ), $wabi_sabi_url, array(), null );
		}
	}
}

// Activation methods
if ( ! function_exists( 'wabi_sabi_clone_filter_activation_methods' ) ) {
    add_filter( 'trx_addons_filter_activation_methods', 'wabi_sabi_clone_filter_activation_methods', 10, 1 );
    function wabi_sabi_clone_filter_activation_methods( $args ) {
        $args['elements_key'] = true;
        return $args;
    }
}

// Theme init priorities:
// 3 - add/remove Theme Options elements
if ( ! function_exists( 'wabi_sabi_clone_skin_theme_setup3' ) ) {
	add_action( 'after_setup_theme', 'wabi_sabi_clone_skin_theme_setup3', 3 );
	function wabi_sabi_clone_skin_theme_setup3() {
		wabi_sabi_storage_set_array_after( 'options', 'remove_margins', array(
			'fixed_bg_image' => array(
				'title' => esc_html__('Fixed background image', 'wabi-sabi'),
				'desc' => wp_kses_data( __('Select or upload background-image to display it in the page. Does not work for boxed body style.', 'wabi-sabi') ),
				'override' => array(
					'mode' => 'page',
					'section' => esc_html__('Content', 'wabi-sabi')
				),
				'dependency' => array(
					'body_style' => array( 'wide', 'fullwide', 'fullscreen' ),
				),
				'std' => '',
				'pro_only'   => WABI_SABI_THEME_FREE,
				'type' => 'image'
			)
			)
		);	
			
	}
}

// Add div with fixed background
if ( ! function_exists( 'wabi_sabi_clone_action_before_page_wrap' ) ) {
    add_action('wabi_sabi_action_before_page_wrap', 'wabi_sabi_clone_action_before_page_wrap');
    function wabi_sabi_clone_action_before_page_wrap()  {
		$fixed_bg_image = wabi_sabi_get_theme_option('fixed_bg_image');
        $body_boxed_style = wabi_sabi_get_theme_option( 'body_style' ) == 'boxed';	
        $fixed_bg_image_wrap = '<div class="fixed_bg_image ' . wabi_sabi_add_inline_css_class('background-image: url(' . esc_url($fixed_bg_image) . ');') . ' " >' .'</div>';
		
        if (!empty( $fixed_bg_image ) && !$body_boxed_style ) {
            wabi_sabi_show_layout($fixed_bg_image_wrap );
		}

    }
}

if ( ! function_exists( 'wabi_sabi_clone_filter_page_wrap_class' ) ) {
    add_action('wabi_sabi_filter_page_wrap_class', 'wabi_sabi_clone_filter_page_wrap_class');
    function wabi_sabi_clone_filter_page_wrap_class($class) {
        $fixed_bg_image = wabi_sabi_get_theme_option('fixed_bg_image');
        $body_boxed_style = wabi_sabi_get_theme_option( 'body_style' ) == 'boxed';
        if (!empty( $fixed_bg_image ) && !$body_boxed_style ) {
            $custom_bg = ' ' . 'with_extra_bg' . ' ';
            $class = $class . $custom_bg;
        }
        return $class;
    }
}

// Activation methods
if ( ! function_exists( 'wabi_sabi_clone_filter_activation_methods2' ) ) {
    add_filter( 'trx_addons_filter_activation_methods', 'wabi_sabi_clone_filter_activation_methods2', 11, 1 );
    function wabi_sabi_clone_filter_activation_methods2( $args ) {
        $args['elements_key'] = true;
        return $args;
    }
}