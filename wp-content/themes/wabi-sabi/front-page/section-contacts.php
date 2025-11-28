<div class="front_page_section front_page_section_contacts<?php
	$wabi_sabi_scheme = wabi_sabi_get_theme_option( 'front_page_contacts_scheme' );
	if ( ! empty( $wabi_sabi_scheme ) && ! wabi_sabi_is_inherit( $wabi_sabi_scheme ) ) {
		echo ' scheme_' . esc_attr( $wabi_sabi_scheme );
	}
	echo ' front_page_section_paddings_' . esc_attr( wabi_sabi_get_theme_option( 'front_page_contacts_paddings' ) );
	if ( wabi_sabi_get_theme_option( 'front_page_contacts_stack' ) ) {
		echo ' sc_stack_section_on';
	}
?>"
		<?php
		$wabi_sabi_css      = '';
		$wabi_sabi_bg_image = wabi_sabi_get_theme_option( 'front_page_contacts_bg_image' );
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
	$wabi_sabi_anchor_icon = wabi_sabi_get_theme_option( 'front_page_contacts_anchor_icon' );
	$wabi_sabi_anchor_text = wabi_sabi_get_theme_option( 'front_page_contacts_anchor_text' );
if ( ( ! empty( $wabi_sabi_anchor_icon ) || ! empty( $wabi_sabi_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
	echo do_shortcode(
		'[trx_sc_anchor id="front_page_section_contacts"'
									. ( ! empty( $wabi_sabi_anchor_icon ) ? ' icon="' . esc_attr( $wabi_sabi_anchor_icon ) . '"' : '' )
									. ( ! empty( $wabi_sabi_anchor_text ) ? ' title="' . esc_attr( $wabi_sabi_anchor_text ) . '"' : '' )
									. ']'
	);
}
?>
	<div class="front_page_section_inner front_page_section_contacts_inner
	<?php
	if ( wabi_sabi_get_theme_option( 'front_page_contacts_fullheight' ) ) {
		echo ' wabi-sabi-full-height sc_layouts_flex sc_layouts_columns_middle';
	}
	?>
			"
			<?php
			$wabi_sabi_css      = '';
			$wabi_sabi_bg_mask  = wabi_sabi_get_theme_option( 'front_page_contacts_bg_mask' );
			$wabi_sabi_bg_color_type = wabi_sabi_get_theme_option( 'front_page_contacts_bg_color_type' );
			if ( 'custom' == $wabi_sabi_bg_color_type ) {
				$wabi_sabi_bg_color = wabi_sabi_get_theme_option( 'front_page_contacts_bg_color' );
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
		<div class="front_page_section_content_wrap front_page_section_contacts_content_wrap content_wrap">
			<?php

			// Title and description
			$wabi_sabi_caption     = wabi_sabi_get_theme_option( 'front_page_contacts_caption' );
			$wabi_sabi_description = wabi_sabi_get_theme_option( 'front_page_contacts_description' );
			if ( ! empty( $wabi_sabi_caption ) || ! empty( $wabi_sabi_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				// Caption
				if ( ! empty( $wabi_sabi_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					?>
					<h2 class="front_page_section_caption front_page_section_contacts_caption front_page_block_<?php echo ! empty( $wabi_sabi_caption ) ? 'filled' : 'empty'; ?>">
					<?php
						echo wp_kses( $wabi_sabi_caption, 'wabi_sabi_kses_content' );
					?>
					</h2>
					<?php
				}

				// Description
				if ( ! empty( $wabi_sabi_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					?>
					<div class="front_page_section_description front_page_section_contacts_description front_page_block_<?php echo ! empty( $wabi_sabi_description ) ? 'filled' : 'empty'; ?>">
					<?php
						echo wp_kses( wpautop( $wabi_sabi_description ), 'wabi_sabi_kses_content' );
					?>
					</div>
					<?php
				}
			}

			// Content (text)
			$wabi_sabi_content = wabi_sabi_get_theme_option( 'front_page_contacts_content' );
			$wabi_sabi_layout  = wabi_sabi_get_theme_option( 'front_page_contacts_layout' );
			if ( 'columns' == $wabi_sabi_layout && ( ! empty( $wabi_sabi_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) ) {
				?>
				<div class="front_page_section_columns front_page_section_contacts_columns columns_wrap">
					<div class="column-1_3">
				<?php
			}

			if ( ( ! empty( $wabi_sabi_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) ) {
				?>
				<div class="front_page_section_content front_page_section_contacts_content front_page_block_<?php echo ! empty( $wabi_sabi_content ) ? 'filled' : 'empty'; ?>">
					<?php
					echo wp_kses( $wabi_sabi_content, 'wabi_sabi_kses_content' );
					?>
				</div>
				<?php
			}

			if ( 'columns' == $wabi_sabi_layout && ( ! empty( $wabi_sabi_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) ) {
				?>
				</div><div class="column-2_3">
				<?php
			}

			// Shortcode output
			$wabi_sabi_sc = wabi_sabi_get_theme_option( 'front_page_contacts_shortcode' );
			if ( ! empty( $wabi_sabi_sc ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<div class="front_page_section_output front_page_section_contacts_output front_page_block_<?php echo ! empty( $wabi_sabi_sc ) ? 'filled' : 'empty'; ?>">
					<?php
					wabi_sabi_show_layout( do_shortcode( $wabi_sabi_sc ) );
					?>
				</div>
				<?php
			}

			if ( 'columns' == $wabi_sabi_layout && ( ! empty( $wabi_sabi_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) ) {
				?>
				</div></div>
				<?php
			}
			?>

		</div>
	</div>
</div>
