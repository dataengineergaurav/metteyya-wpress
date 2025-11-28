<?php
$wabi_sabi_woocommerce_sc = wabi_sabi_get_theme_option( 'front_page_woocommerce_products' );
if ( ! empty( $wabi_sabi_woocommerce_sc ) ) {
	?><div class="front_page_section front_page_section_woocommerce<?php
		$wabi_sabi_scheme = wabi_sabi_get_theme_option( 'front_page_woocommerce_scheme' );
		if ( ! empty( $wabi_sabi_scheme ) && ! wabi_sabi_is_inherit( $wabi_sabi_scheme ) ) {
			echo ' scheme_' . esc_attr( $wabi_sabi_scheme );
		}
		echo ' front_page_section_paddings_' . esc_attr( wabi_sabi_get_theme_option( 'front_page_woocommerce_paddings' ) );
		if ( wabi_sabi_get_theme_option( 'front_page_woocommerce_stack' ) ) {
			echo ' sc_stack_section_on';
		}
	?>"
			<?php
			$wabi_sabi_css      = '';
			$wabi_sabi_bg_image = wabi_sabi_get_theme_option( 'front_page_woocommerce_bg_image' );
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
		$wabi_sabi_anchor_icon = wabi_sabi_get_theme_option( 'front_page_woocommerce_anchor_icon' );
		$wabi_sabi_anchor_text = wabi_sabi_get_theme_option( 'front_page_woocommerce_anchor_text' );
		if ( ( ! empty( $wabi_sabi_anchor_icon ) || ! empty( $wabi_sabi_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
			echo do_shortcode(
				'[trx_sc_anchor id="front_page_section_woocommerce"'
											. ( ! empty( $wabi_sabi_anchor_icon ) ? ' icon="' . esc_attr( $wabi_sabi_anchor_icon ) . '"' : '' )
											. ( ! empty( $wabi_sabi_anchor_text ) ? ' title="' . esc_attr( $wabi_sabi_anchor_text ) . '"' : '' )
											. ']'
			);
		}
	?>
		<div class="front_page_section_inner front_page_section_woocommerce_inner
			<?php
			if ( wabi_sabi_get_theme_option( 'front_page_woocommerce_fullheight' ) ) {
				echo ' wabi-sabi-full-height sc_layouts_flex sc_layouts_columns_middle';
			}
			?>
				"
				<?php
				$wabi_sabi_css      = '';
				$wabi_sabi_bg_mask  = wabi_sabi_get_theme_option( 'front_page_woocommerce_bg_mask' );
				$wabi_sabi_bg_color_type = wabi_sabi_get_theme_option( 'front_page_woocommerce_bg_color_type' );
				if ( 'custom' == $wabi_sabi_bg_color_type ) {
					$wabi_sabi_bg_color = wabi_sabi_get_theme_option( 'front_page_woocommerce_bg_color' );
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
			<div class="front_page_section_content_wrap front_page_section_woocommerce_content_wrap content_wrap woocommerce">
				<?php
				// Content wrap with title and description
				$wabi_sabi_caption     = wabi_sabi_get_theme_option( 'front_page_woocommerce_caption' );
				$wabi_sabi_description = wabi_sabi_get_theme_option( 'front_page_woocommerce_description' );
				if ( ! empty( $wabi_sabi_caption ) || ! empty( $wabi_sabi_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					// Caption
					if ( ! empty( $wabi_sabi_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
						?>
						<h2 class="front_page_section_caption front_page_section_woocommerce_caption front_page_block_<?php echo ! empty( $wabi_sabi_caption ) ? 'filled' : 'empty'; ?>">
						<?php
							echo wp_kses( $wabi_sabi_caption, 'wabi_sabi_kses_content' );
						?>
						</h2>
						<?php
					}

					// Description (text)
					if ( ! empty( $wabi_sabi_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
						?>
						<div class="front_page_section_description front_page_section_woocommerce_description front_page_block_<?php echo ! empty( $wabi_sabi_description ) ? 'filled' : 'empty'; ?>">
						<?php
							echo wp_kses( wpautop( $wabi_sabi_description ), 'wabi_sabi_kses_content' );
						?>
						</div>
						<?php
					}
				}

				// Content (widgets)
				?>
				<div class="front_page_section_output front_page_section_woocommerce_output list_products shop_mode_thumbs">
					<?php
					if ( 'products' == $wabi_sabi_woocommerce_sc ) {
						$wabi_sabi_woocommerce_sc_ids      = wabi_sabi_get_theme_option( 'front_page_woocommerce_products_per_page' );
						$wabi_sabi_woocommerce_sc_per_page = count( explode( ',', $wabi_sabi_woocommerce_sc_ids ) );
					} else {
						$wabi_sabi_woocommerce_sc_per_page = max( 1, (int) wabi_sabi_get_theme_option( 'front_page_woocommerce_products_per_page' ) );
					}
					$wabi_sabi_woocommerce_sc_columns = max( 1, min( $wabi_sabi_woocommerce_sc_per_page, (int) wabi_sabi_get_theme_option( 'front_page_woocommerce_products_columns' ) ) );
					echo do_shortcode(
						"[{$wabi_sabi_woocommerce_sc}"
										. ( 'products' == $wabi_sabi_woocommerce_sc
												? ' ids="' . esc_attr( $wabi_sabi_woocommerce_sc_ids ) . '"'
												: '' )
										. ( 'product_category' == $wabi_sabi_woocommerce_sc
												? ' category="' . esc_attr( wabi_sabi_get_theme_option( 'front_page_woocommerce_products_categories' ) ) . '"'
												: '' )
										. ( 'best_selling_products' != $wabi_sabi_woocommerce_sc
												? ' orderby="' . esc_attr( wabi_sabi_get_theme_option( 'front_page_woocommerce_products_orderby' ) ) . '"'
													. ' order="' . esc_attr( wabi_sabi_get_theme_option( 'front_page_woocommerce_products_order' ) ) . '"'
												: '' )
										. ' per_page="' . esc_attr( $wabi_sabi_woocommerce_sc_per_page ) . '"'
										. ' columns="' . esc_attr( $wabi_sabi_woocommerce_sc_columns ) . '"'
						. ']'
					);
					?>
				</div>
			</div>
		</div>
	</div>
	<?php
}
