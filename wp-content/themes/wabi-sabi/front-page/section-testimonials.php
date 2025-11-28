<div class="front_page_section front_page_section_testimonials<?php
	$wabi_sabi_scheme = wabi_sabi_get_theme_option( 'front_page_testimonials_scheme' );
	if ( ! empty( $wabi_sabi_scheme ) && ! wabi_sabi_is_inherit( $wabi_sabi_scheme ) ) {
		echo ' scheme_' . esc_attr( $wabi_sabi_scheme );
	}
	echo ' front_page_section_paddings_' . esc_attr( wabi_sabi_get_theme_option( 'front_page_testimonials_paddings' ) );
	if ( wabi_sabi_get_theme_option( 'front_page_testimonials_stack' ) ) {
		echo ' sc_stack_section_on';
	}
?>"
		<?php
		$wabi_sabi_css      = '';
		$wabi_sabi_bg_image = wabi_sabi_get_theme_option( 'front_page_testimonials_bg_image' );
		if ( ! empty( $wabi_sabi_bg_image ) ) {
			$wabi_sabi_css .= 'background-image: url(' . esc_url( wabi_sabi_get_attachment_url( $wabi_sabi_bg_image ) ) . ');';
		}
		if ( ! empty( $wabi_sabi_css ) ) {
			echo ' style="' . esc_attr( $wabi_sabi_css ) . '"';
		}
		?>
>
<?php
	// Add anchor
	$wabi_sabi_anchor_icon = wabi_sabi_get_theme_option( 'front_page_testimonials_anchor_icon' );
	$wabi_sabi_anchor_text = wabi_sabi_get_theme_option( 'front_page_testimonials_anchor_text' );
if ( ( ! empty( $wabi_sabi_anchor_icon ) || ! empty( $wabi_sabi_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
	echo do_shortcode(
		'[trx_sc_anchor id="front_page_section_testimonials"'
									. ( ! empty( $wabi_sabi_anchor_icon ) ? ' icon="' . esc_attr( $wabi_sabi_anchor_icon ) . '"' : '' )
									. ( ! empty( $wabi_sabi_anchor_text ) ? ' title="' . esc_attr( $wabi_sabi_anchor_text ) . '"' : '' )
									. ']'
	);
}
?>
	<div class="front_page_section_inner front_page_section_testimonials_inner
	<?php
	if ( wabi_sabi_get_theme_option( 'front_page_testimonials_fullheight' ) ) {
		echo ' wabi-sabi-full-height sc_layouts_flex sc_layouts_columns_middle';
	}
	?>
			"
			<?php
			$wabi_sabi_css      = '';
			$wabi_sabi_bg_mask  = wabi_sabi_get_theme_option( 'front_page_testimonials_bg_mask' );
			$wabi_sabi_bg_color_type = wabi_sabi_get_theme_option( 'front_page_testimonials_bg_color_type' );
			if ( 'custom' == $wabi_sabi_bg_color_type ) {
				$wabi_sabi_bg_color = wabi_sabi_get_theme_option( 'front_page_testimonials_bg_color' );
			} elseif ( 'scheme_bg_color' == $wabi_sabi_bg_color_type ) {
				$wabi_sabi_bg_color = wabi_sabi_get_scheme_color( 'bg_color', $wabi_sabi_scheme );
			} else {
				$wabi_sabi_bg_color = '';
			}
			if ( ! empty( $wabi_sabi_bg_color ) && $wabi_sabi_bg_mask > 0 ) {
				$wabi_sabi_css .= 'background-color: ' . esc_attr(
					1 == $wabi_sabi_bg_mask ? $wabi_sabi_bg_color : wabi_sabi_hex2rgba( $wabi_sabi_bg_color, $wabi_sabi_bg_mask )
				) . ';';
			}
			if ( ! empty( $wabi_sabi_css ) ) {
				echo ' style="' . esc_attr( $wabi_sabi_css ) . '"';
			}
			?>
	>
		<div class="front_page_section_content_wrap front_page_section_testimonials_content_wrap content_wrap">
			<?php
			// Caption
			$wabi_sabi_caption = wabi_sabi_get_theme_option( 'front_page_testimonials_caption' );
			if ( ! empty( $wabi_sabi_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<h2 class="front_page_section_caption front_page_section_testimonials_caption front_page_block_<?php echo ! empty( $wabi_sabi_caption ) ? 'filled' : 'empty'; ?>"><?php echo wp_kses( $wabi_sabi_caption, 'wabi_sabi_kses_content' ); ?></h2>
				<?php
			}

			// Description (text)
			$wabi_sabi_description = wabi_sabi_get_theme_option( 'front_page_testimonials_description' );
			if ( ! empty( $wabi_sabi_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<div class="front_page_section_description front_page_section_testimonials_description front_page_block_<?php echo ! empty( $wabi_sabi_description ) ? 'filled' : 'empty'; ?>"><?php echo wp_kses( wpautop( $wabi_sabi_description ), 'wabi_sabi_kses_content' ); ?></div>
				<?php
			}

			// Content (widgets)
			?>
			<div class="front_page_section_output front_page_section_testimonials_output">
				<?php
				if ( is_active_sidebar( 'front_page_testimonials_widgets' ) ) {
					dynamic_sidebar( 'front_page_testimonials_widgets' );
				} elseif ( current_user_can( 'edit_theme_options' ) ) {
					if ( ! wabi_sabi_exists_trx_addons() ) {
						wabi_sabi_customizer_need_trx_addons_message();
					} else {
						wabi_sabi_customizer_need_widgets_message( 'front_page_testimonials_caption', 'ThemeREX Addons - Testimonials' );
					}
				}
				?>
			</div>
		</div>
	</div>
</div>
