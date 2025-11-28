<div class="front_page_section front_page_section_about<?php
	$wabi_sabi_scheme = wabi_sabi_get_theme_option( 'front_page_about_scheme' );
	if ( ! empty( $wabi_sabi_scheme ) && ! wabi_sabi_is_inherit( $wabi_sabi_scheme ) ) {
		echo ' scheme_' . esc_attr( $wabi_sabi_scheme );
	}
	echo ' front_page_section_paddings_' . esc_attr( wabi_sabi_get_theme_option( 'front_page_about_paddings' ) );
	if ( wabi_sabi_get_theme_option( 'front_page_about_stack' ) ) {
		echo ' sc_stack_section_on';
	}
?>"
		<?php
		$wabi_sabi_css      = '';
		$wabi_sabi_bg_image = wabi_sabi_get_theme_option( 'front_page_about_bg_image' );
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
	$wabi_sabi_anchor_icon = wabi_sabi_get_theme_option( 'front_page_about_anchor_icon' );
	$wabi_sabi_anchor_text = wabi_sabi_get_theme_option( 'front_page_about_anchor_text' );
if ( ( ! empty( $wabi_sabi_anchor_icon ) || ! empty( $wabi_sabi_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
	echo do_shortcode(
		'[trx_sc_anchor id="front_page_section_about"'
									. ( ! empty( $wabi_sabi_anchor_icon ) ? ' icon="' . esc_attr( $wabi_sabi_anchor_icon ) . '"' : '' )
									. ( ! empty( $wabi_sabi_anchor_text ) ? ' title="' . esc_attr( $wabi_sabi_anchor_text ) . '"' : '' )
									. ']'
	);
}
?>
	<div class="front_page_section_inner front_page_section_about_inner
	<?php
	if ( wabi_sabi_get_theme_option( 'front_page_about_fullheight' ) ) {
		echo ' wabi-sabi-full-height sc_layouts_flex sc_layouts_columns_middle';
	}
	?>
			"
			<?php
			$wabi_sabi_css           = '';
			$wabi_sabi_bg_mask       = wabi_sabi_get_theme_option( 'front_page_about_bg_mask' );
			$wabi_sabi_bg_color_type = wabi_sabi_get_theme_option( 'front_page_about_bg_color_type' );
			if ( 'custom' == $wabi_sabi_bg_color_type ) {
				$wabi_sabi_bg_color = wabi_sabi_get_theme_option( 'front_page_about_bg_color' );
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
		<div class="front_page_section_content_wrap front_page_section_about_content_wrap content_wrap">
			<?php
			// Caption
			$wabi_sabi_caption = wabi_sabi_get_theme_option( 'front_page_about_caption' );
			if ( ! empty( $wabi_sabi_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<h2 class="front_page_section_caption front_page_section_about_caption front_page_block_<?php echo ! empty( $wabi_sabi_caption ) ? 'filled' : 'empty'; ?>"><?php echo wp_kses( $wabi_sabi_caption, 'wabi_sabi_kses_content' ); ?></h2>
				<?php
			}

			// Description (text)
			$wabi_sabi_description = wabi_sabi_get_theme_option( 'front_page_about_description' );
			if ( ! empty( $wabi_sabi_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<div class="front_page_section_description front_page_section_about_description front_page_block_<?php echo ! empty( $wabi_sabi_description ) ? 'filled' : 'empty'; ?>"><?php echo wp_kses( wpautop( $wabi_sabi_description ), 'wabi_sabi_kses_content' ); ?></div>
				<?php
			}

			// Content
			$wabi_sabi_content = wabi_sabi_get_theme_option( 'front_page_about_content' );
			if ( ! empty( $wabi_sabi_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<div class="front_page_section_content front_page_section_about_content front_page_block_<?php echo ! empty( $wabi_sabi_content ) ? 'filled' : 'empty'; ?>">
					<?php
					$wabi_sabi_page_content_mask = '%%CONTENT%%';
					if ( strpos( $wabi_sabi_content, $wabi_sabi_page_content_mask ) !== false ) {
						$wabi_sabi_content = preg_replace(
							'/(\<p\>\s*)?' . $wabi_sabi_page_content_mask . '(\s*\<\/p\>)/i',
							sprintf(
								'<div class="front_page_section_about_source">%s</div>',
								apply_filters( 'the_content', get_the_content() )
							),
							$wabi_sabi_content
						);
					}
					wabi_sabi_show_layout( $wabi_sabi_content );
					?>
				</div>
				<?php
			}
			?>
		</div>
	</div>
</div>
