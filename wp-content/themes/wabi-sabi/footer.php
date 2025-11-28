<?php
/**
 * The Footer: widgets area, logo, footer menu and socials
 *
 * @package WABI SABI
 * @since WABI SABI 1.0
 */

							do_action( 'wabi_sabi_action_page_content_end_text' );
							
							// Widgets area below the content
							wabi_sabi_create_widgets_area( 'widgets_below_content' );
						
							do_action( 'wabi_sabi_action_page_content_end' );
							?>
						</div>
						<?php
						
						do_action( 'wabi_sabi_action_after_page_content' );

						// Show main sidebar
						get_sidebar();

						do_action( 'wabi_sabi_action_content_wrap_end' );
						?>
					</div>
					<?php

					do_action( 'wabi_sabi_action_after_content_wrap' );

					// Widgets area below the page and related posts below the page
					$wabi_sabi_body_style = wabi_sabi_get_theme_option( 'body_style' );
					$wabi_sabi_widgets_name = wabi_sabi_get_theme_option( 'widgets_below_page', 'hide' );
					$wabi_sabi_show_widgets = ! wabi_sabi_is_off( $wabi_sabi_widgets_name ) && is_active_sidebar( $wabi_sabi_widgets_name );
					$wabi_sabi_show_related = wabi_sabi_is_single() && wabi_sabi_get_theme_option( 'related_position', 'below_content' ) == 'below_page';
					if ( $wabi_sabi_show_widgets || $wabi_sabi_show_related ) {
						if ( 'fullscreen' != $wabi_sabi_body_style ) {
							?>
							<div class="content_wrap">
							<?php
						}
						// Show related posts before footer
						if ( $wabi_sabi_show_related ) {
							do_action( 'wabi_sabi_action_related_posts' );
						}

						// Widgets area below page content
						if ( $wabi_sabi_show_widgets ) {
							wabi_sabi_create_widgets_area( 'widgets_below_page' );
						}
						if ( 'fullscreen' != $wabi_sabi_body_style ) {
							?>
							</div>
							<?php
						}
					}
					do_action( 'wabi_sabi_action_page_content_wrap_end' );
					?>
			</div>
			<?php
			do_action( 'wabi_sabi_action_after_page_content_wrap' );

			// Don't display the footer elements while actions 'full_post_loading' and 'prev_post_loading'
			if ( ( ! wabi_sabi_is_singular( 'post' ) && ! wabi_sabi_is_singular( 'attachment' ) ) || ! in_array ( wabi_sabi_get_value_gp( 'action' ), array( 'full_post_loading', 'prev_post_loading' ) ) ) {
				
				// Skip link anchor to fast access to the footer from keyboard
				?>
				<span id="footer_skip_link_anchor" class="wabi_sabi_skip_link_anchor"></span>
				<?php

				do_action( 'wabi_sabi_action_before_footer' );

				// Footer
				$wabi_sabi_footer_type = wabi_sabi_get_theme_option( 'footer_type' );
				if ( 'custom' == $wabi_sabi_footer_type && ! wabi_sabi_is_layouts_available() ) {
					$wabi_sabi_footer_type = 'default';
				}
				get_template_part( apply_filters( 'wabi_sabi_filter_get_template_part', "templates/footer-" . sanitize_file_name( $wabi_sabi_footer_type ) ) );

				do_action( 'wabi_sabi_action_after_footer' );

			}
			?>

			<?php do_action( 'wabi_sabi_action_page_wrap_end' ); ?>

		</div>

		<?php do_action( 'wabi_sabi_action_after_page_wrap' ); ?>

	</div>

	<?php do_action( 'wabi_sabi_action_after_body' ); ?>

	<?php wp_footer(); ?>

</body>
</html>