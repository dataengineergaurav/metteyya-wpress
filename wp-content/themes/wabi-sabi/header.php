<?php
/**
 * The Header: Logo and main menu
 *
 * @package WABI SABI
 * @since WABI SABI 1.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js<?php
	// Class scheme_xxx need in the <html> as context for the <body>!
	echo ' scheme_' . esc_attr( wabi_sabi_get_theme_option( 'color_scheme' ) );
?>">

<head>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

	<?php
	if ( function_exists( 'wp_body_open' ) ) {
		wp_body_open();
	} else {
		do_action( 'wp_body_open' );
	}
	do_action( 'wabi_sabi_action_before_body' );
	?>

	<div class="<?php echo esc_attr( apply_filters( 'wabi_sabi_filter_body_wrap_class', 'body_wrap' ) ); ?>" <?php do_action('wabi_sabi_action_body_wrap_attributes'); ?>>

		<?php do_action( 'wabi_sabi_action_before_page_wrap' ); ?>

		<div class="<?php echo esc_attr( apply_filters( 'wabi_sabi_filter_page_wrap_class', 'page_wrap' ) ); ?>" <?php do_action('wabi_sabi_action_page_wrap_attributes'); ?>>

			<?php do_action( 'wabi_sabi_action_page_wrap_start' ); ?>

			<?php
			$wabi_sabi_full_post_loading = ( wabi_sabi_is_singular( 'post' ) || wabi_sabi_is_singular( 'attachment' ) ) && wabi_sabi_get_value_gp( 'action' ) == 'full_post_loading';
			$wabi_sabi_prev_post_loading = ( wabi_sabi_is_singular( 'post' ) || wabi_sabi_is_singular( 'attachment' ) ) && wabi_sabi_get_value_gp( 'action' ) == 'prev_post_loading';

			// Don't display the header elements while actions 'full_post_loading' and 'prev_post_loading'
			if ( ! $wabi_sabi_full_post_loading && ! $wabi_sabi_prev_post_loading ) {

				// Short links to fast access to the content, sidebar and footer from the keyboard
				?>
				<a class="wabi_sabi_skip_link skip_to_content_link" href="#content_skip_link_anchor" tabindex="<?php echo esc_attr( apply_filters( 'wabi_sabi_filter_skip_links_tabindex', 0 ) ); ?>"><?php esc_html_e( "Skip to content", 'wabi-sabi' ); ?></a>
				<?php if ( wabi_sabi_sidebar_present() ) { ?>
				<a class="wabi_sabi_skip_link skip_to_sidebar_link" href="#sidebar_skip_link_anchor" tabindex="<?php echo esc_attr( apply_filters( 'wabi_sabi_filter_skip_links_tabindex', 0 ) ); ?>"><?php esc_html_e( "Skip to sidebar", 'wabi-sabi' ); ?></a>
				<?php } ?>
				<a class="wabi_sabi_skip_link skip_to_footer_link" href="#footer_skip_link_anchor" tabindex="<?php echo esc_attr( apply_filters( 'wabi_sabi_filter_skip_links_tabindex', 0 ) ); ?>"><?php esc_html_e( "Skip to footer", 'wabi-sabi' ); ?></a>

				<?php
				do_action( 'wabi_sabi_action_before_header' );

				// Header
				$wabi_sabi_header_type = wabi_sabi_get_theme_option( 'header_type' );
				if ( 'custom' == $wabi_sabi_header_type && ! wabi_sabi_is_layouts_available() ) {
					$wabi_sabi_header_type = 'default';
				}
				get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', "templates/header-" . sanitize_file_name( $wabi_sabi_header_type ) ) );

				// Side menu
				if ( in_array( wabi_sabi_get_theme_option( 'menu_side', 'none' ), array( 'left', 'right' ) ) ) {
					get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/header-navi-side' ) );
				}

				// Mobile menu
				if ( apply_filters( 'wabi_sabi_filter_use_navi_mobile', wabi_sabi_sc_layouts_showed( 'menu_button' ) || $wabi_sabi_header_type == 'default' ) ) {
					get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/header-navi-mobile' ) );
				}

				do_action( 'wabi_sabi_action_after_header' );

			}
			?>

			<?php do_action( 'wabi_sabi_action_before_page_content_wrap' ); ?>

			<div class="page_content_wrap<?php
				if ( wabi_sabi_is_off( wabi_sabi_get_theme_option( 'remove_margins' ) ) ) {
					if ( empty( $wabi_sabi_header_type ) ) {
						$wabi_sabi_header_type = wabi_sabi_get_theme_option( 'header_type' );
					}
					if ( 'custom' == $wabi_sabi_header_type && wabi_sabi_is_layouts_available() ) {
						$wabi_sabi_header_id = wabi_sabi_get_custom_header_id();
						if ( $wabi_sabi_header_id > 0 ) {
							$wabi_sabi_header_meta = wabi_sabi_get_custom_layout_meta( $wabi_sabi_header_id );
							if ( ! empty( $wabi_sabi_header_meta['margin'] ) ) {
								?> page_content_wrap_custom_header_margin<?php
							}
						}
					}
					$wabi_sabi_footer_type = wabi_sabi_get_theme_option( 'footer_type' );
					if ( 'custom' == $wabi_sabi_footer_type && wabi_sabi_is_layouts_available() ) {
						$wabi_sabi_footer_id = wabi_sabi_get_custom_footer_id();
						if ( $wabi_sabi_footer_id ) {
							$wabi_sabi_footer_meta = wabi_sabi_get_custom_layout_meta( $wabi_sabi_footer_id );
							if ( ! empty( $wabi_sabi_footer_meta['margin'] ) ) {
								?> page_content_wrap_custom_footer_margin<?php
							}
						}
					}
				}
				do_action( 'wabi_sabi_action_page_content_wrap_class', $wabi_sabi_prev_post_loading );
				?>"<?php
				if ( apply_filters( 'wabi_sabi_filter_is_prev_post_loading', $wabi_sabi_prev_post_loading ) ) {
					?> data-single-style="<?php echo esc_attr( wabi_sabi_get_theme_option( 'single_style' ) ); ?>"<?php
				}
				do_action( 'wabi_sabi_action_page_content_wrap_data', $wabi_sabi_prev_post_loading );
			?>>
				<?php
				do_action( 'wabi_sabi_action_page_content_wrap', $wabi_sabi_full_post_loading || $wabi_sabi_prev_post_loading );

				// Single posts banner
				if ( apply_filters( 'wabi_sabi_filter_single_post_header', wabi_sabi_is_singular( 'post' ) || wabi_sabi_is_singular( 'attachment' ) ) ) {
					if ( $wabi_sabi_prev_post_loading ) {
						if ( wabi_sabi_get_theme_option( 'posts_navigation_scroll_which_block', 'article' ) != 'article' ) {
							do_action( 'wabi_sabi_action_between_posts' );
						}
					}
					// Single post thumbnail and title
					$wabi_sabi_path = apply_filters( 'wabi_sabi_filter_get_template_part', 'templates/single-styles/' . wabi_sabi_get_theme_option( 'single_style' ) );
					if ( wabi_sabi_get_file_dir( $wabi_sabi_path . '.php' ) != '' ) {
						get_template_part( $wabi_sabi_path );
					}
				}

				// Widgets area above page
				$wabi_sabi_body_style   = wabi_sabi_get_theme_option( 'body_style' );
				$wabi_sabi_widgets_name = wabi_sabi_get_theme_option( 'widgets_above_page', 'hide' );
				$wabi_sabi_show_widgets = ! wabi_sabi_is_off( $wabi_sabi_widgets_name ) && is_active_sidebar( $wabi_sabi_widgets_name );
				if ( $wabi_sabi_show_widgets ) {
					if ( 'fullscreen' != $wabi_sabi_body_style ) {
						?>
						<div class="content_wrap">
							<?php
					}
					wabi_sabi_create_widgets_area( 'widgets_above_page' );
					if ( 'fullscreen' != $wabi_sabi_body_style ) {
						?>
						</div>
						<?php
					}
				}

				// Content area
				do_action( 'wabi_sabi_action_before_content_wrap' );
				?>
				<div class="content_wrap<?php echo 'fullscreen' == $wabi_sabi_body_style ? '_fullscreen' : ''; ?>">

					<?php do_action( 'wabi_sabi_action_content_wrap_start' ); ?>

					<div class="content">
						<?php
						do_action( 'wabi_sabi_action_page_content_start' );

						// Skip link anchor to fast access to the content from keyboard
						?>
						<span id="content_skip_link_anchor" class="wabi_sabi_skip_link_anchor"></span>
						<?php
						// Single posts banner between prev/next posts
						if ( ( wabi_sabi_is_singular( 'post' ) || wabi_sabi_is_singular( 'attachment' ) )
							&& $wabi_sabi_prev_post_loading 
							&& wabi_sabi_get_theme_option( 'posts_navigation_scroll_which_block', 'article' ) == 'article'
						) {
							do_action( 'wabi_sabi_action_between_posts' );
						}

						// Widgets area above content
						wabi_sabi_create_widgets_area( 'widgets_above_content' );

						do_action( 'wabi_sabi_action_page_content_start_text' );
