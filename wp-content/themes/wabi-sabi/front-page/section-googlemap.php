<div class="front_page_section front_page_section_googlemap<?php
	$wabi_sabi_scheme = wabi_sabi_get_theme_option( 'front_page_googlemap_scheme' );
	if ( ! empty( $wabi_sabi_scheme ) && ! wabi_sabi_is_inherit( $wabi_sabi_scheme ) ) {
		echo ' scheme_' . esc_attr( $wabi_sabi_scheme );
	}
	echo ' front_page_section_paddings_' . esc_attr( wabi_sabi_get_theme_option( 'front_page_googlemap_paddings' ) );
	if ( wabi_sabi_get_theme_option( 'front_page_googlemap_stack' ) ) {
		echo ' sc_stack_section_on';
	}
?>"
		<?php
		$wabi_sabi_css      = '';
		$wabi_sabi_bg_image = wabi_sabi_get_theme_option( 'front_page_googlemap_bg_image' );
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
	$wabi_sabi_anchor_icon = wabi_sabi_get_theme_option( 'front_page_googlemap_anchor_icon' );
	$wabi_sabi_anchor_text = wabi_sabi_get_theme_option( 'front_page_googlemap_anchor_text' );
if ( ( ! empty( $wabi_sabi_anchor_icon ) || ! empty( $wabi_sabi_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
	echo do_shortcode(
		'[trx_sc_anchor id="front_page_section_googlemap"'
									. ( ! empty( $wabi_sabi_anchor_icon ) ? ' icon="' . esc_attr( $wabi_sabi_anchor_icon ) . '"' : '' )
									. ( ! empty( $wabi_sabi_anchor_text ) ? ' title="' . esc_attr( $wabi_sabi_anchor_text ) . '"' : '' )
									. ']'
	);
}
?>
	<div class="front_page_section_inner front_page_section_googlemap_inner
		<?php
		$wabi_sabi_layout = wabi_sabi_get_theme_option( 'front_page_googlemap_layout' );
		echo ' front_page_section_layout_' . esc_attr( $wabi_sabi_layout );
		if ( wabi_sabi_get_theme_option( 'front_page_googlemap_fullheight' ) ) {
			echo ' wabi-sabi-full-height sc_layouts_flex sc_layouts_columns_middle';
		}
		?>
		"
			<?php
			$wabi_sabi_css      = '';
			$wabi_sabi_bg_mask  = wabi_sabi_get_theme_option( 'front_page_googlemap_bg_mask' );
			$wabi_sabi_bg_color_type = wabi_sabi_get_theme_option( 'front_page_googlemap_bg_color_type' );
			if ( 'custom' == $wabi_sabi_bg_color_type ) {
				$wabi_sabi_bg_color = wabi_sabi_get_theme_option( 'front_page_googlemap_bg_color' );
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
		<div class="front_page_section_content_wrap front_page_section_googlemap_content_wrap
		<?php
		if ( 'fullwidth' != $wabi_sabi_layout ) {
			echo ' content_wrap';
		}
		?>
		">
			<?php
			// Content wrap with title and description
			$wabi_sabi_caption     = wabi_sabi_get_theme_option( 'front_page_googlemap_caption' );
			$wabi_sabi_description = wabi_sabi_get_theme_option( 'front_page_googlemap_description' );
			if ( ! empty( $wabi_sabi_caption ) || ! empty( $wabi_sabi_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				if ( 'fullwidth' == $wabi_sabi_layout ) {
					?>
					<div class="content_wrap">
					<?php
				}
					// Caption
				if ( ! empty( $wabi_sabi_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					?>
					<h2 class="front_page_section_caption front_page_section_googlemap_caption front_page_block_<?php echo ! empty( $wabi_sabi_caption ) ? 'filled' : 'empty'; ?>">
					<?php
					echo wp_kses( $wabi_sabi_caption, 'wabi_sabi_kses_content' );
					?>
					</h2>
					<?php
				}

					// Description (text)
				if ( ! empty( $wabi_sabi_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					?>
					<div class="front_page_section_description front_page_section_googlemap_description front_page_block_<?php echo ! empty( $wabi_sabi_description ) ? 'filled' : 'empty'; ?>">
					<?php
					echo wp_kses( wpautop( $wabi_sabi_description ), 'wabi_sabi_kses_content' );
					?>
					</div>
					<?php
				}
				if ( 'fullwidth' == $wabi_sabi_layout ) {
					?>
					</div>
					<?php
				}
			}

			// Content (text)
			$wabi_sabi_content = wabi_sabi_get_theme_option( 'front_page_googlemap_content' );
			if ( ! empty( $wabi_sabi_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				if ( 'columns' == $wabi_sabi_layout ) {
					?>
					<div class="front_page_section_columns front_page_section_googlemap_columns columns_wrap">
						<div class="column-1_3">
					<?php
				} elseif ( 'fullwidth' == $wabi_sabi_layout ) {
					?>
					<div class="content_wrap">
					<?php
				}

				?>
				<div class="front_page_section_content front_page_section_googlemap_content front_page_block_<?php echo ! empty( $wabi_sabi_content ) ? 'filled' : 'empty'; ?>">
				<?php
					echo wp_kses( $wabi_sabi_content, 'wabi_sabi_kses_content' );
				?>
				</div>
				<?php

				if ( 'columns' == $wabi_sabi_layout ) {
					?>
					</div><div class="column-2_3">
					<?php
				} elseif ( 'fullwidth' == $wabi_sabi_layout ) {
					?>
					</div>
					<?php
				}
			}

			// Widgets output
			?>
			<div class="front_page_section_output front_page_section_googlemap_output">
				<?php
				if ( is_active_sidebar( 'front_page_googlemap_widgets' ) ) {
					dynamic_sidebar( 'front_page_googlemap_widgets' );
				} elseif ( current_user_can( 'edit_theme_options' ) ) {
					if ( ! wabi_sabi_exists_trx_addons() ) {
						wabi_sabi_customizer_need_trx_addons_message();
					} else {
						wabi_sabi_customizer_need_widgets_message( 'front_page_googlemap_caption', 'ThemeREX Addons - Google map' );
					}
				}
				?>
			</div>
			<?php

			if ( 'columns' == $wabi_sabi_layout && ( ! empty( $wabi_sabi_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) ) {
				?>
				</div></div>
				<?php
			}
			?>
		</div>
	</div>
</div>
